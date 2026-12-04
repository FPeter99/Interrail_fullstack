# Interrail – Dokumentáció

Az alkalmazás az Interrail vasúti bérletek (globális és egyországos bérletek) böngészését, szűrését és kezelését valósítja meg Laravel 13 REST API és Vue 3 + Tailwind CSS + Pinia frontend segítségével.

## Adatbázis-terv (3NF)

Az adatbázis 3. normálformában (3NF) készült, redundanciamentesen választja szét az árkategóriákat, az érvényességi területeket (országokat / globális bérletet) és az egyes bérletváltozatokat:

1. **`price_categories`** – A bérletek árkategóriái (`global`, `A`–`G`) és területi típusa (`global` vagy `one_country`). Mivel egy árkategóriába több ország tartozik azonos árlistával, az árak nem ismétlődnek országonként.
2. **`destinations`** – Az érvényességi területek: a Globális bérlet és a 30 egyországos terület neve, egyedi URL-azonosítója (`slug`), ISO/régiókódja, rövid magyar leírása, különleges megjegyzései, zászló- és borítókép-elérési útja, valamint hivatkozása a hozzá tartozó árkategóriára.
3. **`passes`** – Az egyes bérletváltozatok: érvényesség típusa (`flex` / `continuous`), utazási napok száma (`travel_days`), felhasználási időtartam hónapban (`validity_months`, folyamatos bérlet esetén `NULL`), kocsiosztály (`1` vagy `2`), korosztály / típus (`adult`, `youth`, `senior`, `twin`) és ár euróban (`price`).

### Egyed-kapcsolat diagram (ERD)

![Interrail Adatbázis Egyed-kapcsolat diagram](/erd.svg)

```mermaid
erDiagram
    price_categories {
        bigint id PK
        varchar code UK "global, A..G"
        varchar name "Árkategória neve"
        enum area_type "global | one_country"
        timestamp created_at
        timestamp updated_at
    }

    destinations {
        bigint id PK
        bigint price_category_id FK
        varchar name UK "Ország vagy Globális"
        varchar slug UK "URL azonosító"
        varchar iso_code "Ország-/régiókód"
        text description "Rövid leírás"
        varchar notes "Különleges feltételek (nullable)"
        varchar flag "Zászló elérési útja"
        varchar image "Borítókép elérési útja"
        timestamp created_at
        timestamp updated_at
    }

    passes {
        bigint id PK
        bigint price_category_id FK
        enum validity_type "flex | continuous"
        smallint travel_days "Utazási napok száma"
        tinyint validity_months "Felhasználási időtartam hónapban (nullable)"
        tinyint travel_class "1 | 2"
        enum age_group "adult | youth | senior | twin"
        int price "Ár euróban (EUR)"
        timestamp created_at
        timestamp updated_at
    }

    price_categories ||--o{ destinations : "tartalmazza (1:N)"
    price_categories ||--o{ passes : "árazza (1:N)"
```

### Normalizáltság ellenőrzése

- **1NF:** Minden attribútum atomi értéket tárol, minden táblának van elsődleges kulcsa (`id`).
- **2NF:** Minden nem-kulcs attribútum teljes mértékben az elsődleges kulcstól függ. A `passes` táblán összetett egyediségi megszorítás (`price_category_id`, `validity_type`, `travel_days`, `validity_months`, `travel_class`, `age_group`) akadályozza meg a duplikációkat.
- **3NF:** Nincs tranzitív függőség: az `area_type` a `price_categories` táblában van tárolva, az országok a `price_category_id` külső kulcson keresztül kapcsolódnak az árakhoz, így az azonos árkategóriába tartozó országok bérletárai egyetlen helyen szerepelnek.

## REST API végpontok

A részletes OpenAPI dokumentáció elérhető a Swagger UI felületen (`http://swagger.vm1.test`).

| Metódus | Végpont | Leírás |
| --- | --- | --- |
| `GET` | `/api/destinations` | Összes érvényességi terület listázása (`area_type`, `category`, `search` szűréssel) |
| `GET` | `/api/destinations/{slug}` | Egy adott ország vagy a `global` bérlet részletei és bérletei (`age_group`, `travel_class`, `validity_type` szűréssel) |
| `GET` | `/api/passes` | Bérletek listázása opcionális szűréssel (`destination`, `area_type`, `category`, `validity_type`, `age_group`, `travel_class`) |
| `GET` | `/api/passes/{pass}` | Egyetlen bérlet részletes adatai |
| `GET` | `/api/categories` | Árkategóriák listázása a hozzájuk tartozó országokkal |
