<script setup>
import { onMounted, computed } from 'vue'
import {
  ArrowRight,
  Globe,
  MapPin,
  CalendarClock,
  Armchair,
  Percent,
  Moon,
  CheckCircle2,
  TrainFront,
} from '@lucide/vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import CountryCard from '@components/interrail/CountryCard.vue'
import { useInterrailStore } from '@stores/interrailStore.js'
import { formatPrice } from '@utils/passFormatters.js'

const store = useInterrailStore()

const backendUrl = import.meta.env.VITE_BACKEND_URL || 'http://backend.vm1.test'
const heroImage = `${backendUrl}/images/promo/global_europe_train.jpg`
const oneCountryHero = `${backendUrl}/images/promo/austria_hallstatt.jpg`

const featuredSlugs = ['ausztria', 'olaszorszag', 'franciaorszag', 'nemetorszag']

const featuredDestinations = computed(() =>
  featuredSlugs
    .map((slug) => store.oneCountryDestinations.find((d) => d.slug === slug))
    .filter(Boolean)
)

const lowestOneCountryPrice = computed(() => {
  const prices = store.oneCountryDestinations
    .map((d) => d.min_adult_price ?? d.min_price)
    .filter((p) => typeof p === 'number')
  return prices.length ? Math.min(...prices) : 67
})

const globalStartingPrice = computed(
  () => store.globalDestination?.min_adult_price ?? store.globalDestination?.min_price ?? 283
)

onMounted(() => {
  store.fetchDestinations()
})
</script>

<template>
  <BaseLayout>
    <!-- Hero Section -->
    <section
      aria-labelledby="hero-heading"
      class="relative overflow-hidden bg-[#140a33] text-white"
    >
      <img
        :src="heroImage"
        alt=""
        aria-hidden="true"
        class="absolute inset-0 w-full h-full object-cover object-center opacity-40"
      />
      <div
        class="absolute inset-0 bg-gradient-to-r from-[#140a33] via-[#140a33]/88 to-[#140a33]/55"
        aria-hidden="true"
      />

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28">
        <div class="max-w-2xl space-y-6">
          <span
            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-bold bg-[#febc22] text-[#140a33] shadow-sm"
          >
            <TrainFront class="w-4 h-4" aria-hidden="true" />
            Európa 33 országa · Egyetlen rugalmas bérlet
          </span>

          <h1
            id="hero-heading"
            class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.1] text-white"
          >
            Fedezd fel Európát
            <span class="text-[#febc22]">szabadon, vonattal!</span>
          </h1>

          <p class="text-base sm:text-lg text-white/90 leading-relaxed max-w-xl">
            Válassz Globális vagy Egyországos Interrail bérletet, és utazz korlátlanul nagysebességű,
            panoráma- és éjszakai vonatokon – saját tempódban, rugalmas utazási napokkal.
          </p>

          <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <a
              href="#berlet-valaszto"
              class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-base font-extrabold bg-[#febc22] text-[#140a33] hover:bg-[#e5a40f] shadow-lg motion-safe:transition-colors"
            >
              <span>Válassz bérletet most</span>
              <ArrowRight class="w-5 h-5" aria-hidden="true" />
            </a>
            <RouterLink
              to="/passes/global"
              class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-base font-bold bg-white/10 text-white border border-white/30 hover:bg-white/20 motion-safe:transition-colors"
            >
              <Globe class="w-5 h-5 text-[#febc22]" aria-hidden="true" />
              <span>Globális bérlet megtekintése</span>
            </RouterLink>
          </div>

          <!-- Quick trust highlights -->
          <dl class="grid grid-cols-3 gap-4 pt-6 border-t border-white/20 max-w-lg">
            <div>
              <dt class="text-xs font-medium text-white/75">Elérhető ország</dt>
              <dd class="text-2xl sm:text-3xl font-extrabold text-[#febc22]">33</dd>
            </div>
            <div>
              <dt class="text-xs font-medium text-white/75">Egyországos terület</dt>
              <dd class="text-2xl sm:text-3xl font-extrabold text-white">30</dd>
            </div>
            <div>
              <dt class="text-xs font-medium text-white/75">Ifjúsági kedvezmény</dt>
              <dd class="text-2xl sm:text-3xl font-extrabold text-[#febc22]">-25%</dd>
            </div>
          </dl>
        </div>
      </div>
    </section>

    <!-- Pass Options: Global vs One-Country -->
    <section
      id="berlet-valaszto"
      aria-labelledby="pass-options-heading"
      class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20"
    >
      <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
        <span
          class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#140a33] text-[#febc22] mb-3"
        >
          Kétféle bérlettípus
        </span>
        <h2
          id="pass-options-heading"
          class="text-2xl sm:text-4xl font-extrabold text-[#140a33] tracking-tight"
        >
          Melyik Interrail bérlet illik az utazásodhoz?
        </h2>
        <p class="mt-3 text-base text-[#4b4a67]">
          Több országot járnál be egyetlen nagy körúton, vagy egy kedvenc országod rejtett kincseit
          fedeznéd fel alaposan?
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
        <!-- Global Pass Option Card -->
        <RouterLink
          to="/passes/global"
          class="group flex flex-col bg-white rounded-3xl border-2 border-[#140a33] overflow-hidden shadow-md hover:shadow-xl motion-safe:transition-all motion-safe:hover:-translate-y-1"
        >
          <div class="relative aspect-[16/9] bg-[#140a33] overflow-hidden">
            <img
              :src="store.globalDestination?.image || heroImage"
              alt="Interrail Globális bérlet európai vonatozás"
              class="w-full h-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-[#140a33]/90 via-[#140a33]/35 to-transparent"
              aria-hidden="true"
            />
            <span
              class="absolute top-4 left-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-[#febc22] text-[#140a33]"
            >
              <Globe class="w-3.5 h-3.5" aria-hidden="true" />
              Legnépszerűbb választás
            </span>
            <div class="absolute bottom-4 left-5 right-5 flex items-end justify-between gap-4">
              <div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-white">Globális bérlet</h3>
                <p class="text-sm text-white/90 font-medium">Európa 33 országában érvényes</p>
              </div>
              <div class="text-right bg-[#140a33]/90 px-3 py-1.5 rounded-xl border border-[#febc22]/50 shrink-0">
                <span class="block text-[11px] font-semibold text-white/80">Felnőtt 2. oszt.</span>
                <span class="text-lg font-extrabold text-[#febc22]">
                  {{ formatPrice(globalStartingPrice) }}-tól
                </span>
              </div>
            </div>
          </div>

          <div class="flex flex-col flex-1 p-6 gap-5">
            <p class="text-sm sm:text-base text-[#4b4a67] leading-relaxed">
              Egyetlen bérlet az egész kontinensre! Elérhető rugalmas
              <strong class="text-[#140a33]">flexi</strong> (4–15 utazási nap 1–2 hónapon belül) és
              <strong class="text-[#140a33]">folyamatos</strong> (15 naptól egészen 3 hónapig
              megszakítás nélkül) változatban is.
            </p>

            <ul class="space-y-2 text-sm font-medium text-[#140a33]">
              <li class="flex items-center gap-2">
                <CheckCircle2 class="w-4 h-4 text-[#140a33] shrink-0" aria-hidden="true" />
                <span>33 európai ország vasúthálózata egyetlen bérlettel</span>
              </li>
              <li class="flex items-center gap-2">
                <CheckCircle2 class="w-4 h-4 text-[#140a33] shrink-0" aria-hidden="true" />
                <span>Flexi és folyamatos időtartamok 1. és 2. osztályon</span>
              </li>
              <li class="flex items-center gap-2">
                <CheckCircle2 class="w-4 h-4 text-[#140a33] shrink-0" aria-hidden="true" />
                <span>Felnőtt, Ifjúsági (&lt;28) és Senior (60+) árak</span>
              </li>
            </ul>

            <div class="mt-auto pt-3">
              <span
                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm sm:text-base font-extrabold bg-[#febc22] text-[#140a33] group-hover:bg-[#e5a40f] motion-safe:transition-colors"
              >
                <span>Globális bérletek böngészése</span>
                <ArrowRight class="w-4 h-4" aria-hidden="true" />
              </span>
            </div>
          </div>
        </RouterLink>

        <!-- One Country Pass Option Card -->
        <RouterLink
          to="/countries"
          class="group flex flex-col bg-white rounded-3xl border-2 border-[#dcdce9] hover:border-[#140a33] overflow-hidden shadow-md hover:shadow-xl motion-safe:transition-all motion-safe:hover:-translate-y-1"
        >
          <div class="relative aspect-[16/9] bg-[#140a33] overflow-hidden">
            <img
              :src="oneCountryHero"
              alt="Interrail Egyországos bérlet Ausztria Hallstatt"
              class="w-full h-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-[#140a33]/90 via-[#140a33]/35 to-transparent"
              aria-hidden="true"
            />
            <span
              class="absolute top-4 left-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-white text-[#140a33]"
            >
              <MapPin class="w-3.5 h-3.5" aria-hidden="true" />
              30 ország és régió
            </span>
            <div class="absolute bottom-4 left-5 right-5 flex items-end justify-between gap-4">
              <div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-white">Egyországos bérlet</h3>
                <p class="text-sm text-white/90 font-medium">Merülj el egyetlen országban</p>
              </div>
              <div class="text-right bg-[#140a33]/90 px-3 py-1.5 rounded-xl border border-[#febc22]/50 shrink-0">
                <span class="block text-[11px] font-semibold text-white/80">Felnőtt 2. oszt.</span>
                <span class="text-lg font-extrabold text-[#febc22]">
                  {{ formatPrice(lowestOneCountryPrice) }}-tól
                </span>
              </div>
            </div>
          </div>

          <div class="flex flex-col flex-1 p-6 gap-5">
            <p class="text-sm sm:text-base text-[#4b4a67] leading-relaxed">
              Ideális, ha egy kiválasztott országot vagy régiót (pl. Olaszország, Ausztria,
              Skandinávia vagy Benelux) szeretnél részletesen felfedezni kedvező áron,
              <strong class="text-[#140a33]">flexi</strong> utazási napokkal.
            </p>

            <ul class="space-y-2 text-sm font-medium text-[#140a33]">
              <li class="flex items-center gap-2">
                <CheckCircle2 class="w-4 h-4 text-[#140a33] shrink-0" aria-hidden="true" />
                <span>30 egyországos és regionális bérlet (A–G árkategóriák)</span>
              </li>
              <li class="flex items-center gap-2">
                <CheckCircle2 class="w-4 h-4 text-[#140a33] shrink-0" aria-hidden="true" />
                <span>Rugalmasan választható utazási napok 1 hónapon belül</span>
              </li>
              <li class="flex items-center gap-2">
                <CheckCircle2 class="w-4 h-4 text-[#140a33] shrink-0" aria-hidden="true" />
                <span>Németországba kedvezményes kétszemélyes (Twin) bérlet is</span>
              </li>
            </ul>

            <div class="mt-auto pt-3">
              <span
                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm sm:text-base font-extrabold bg-[#140a33] text-white group-hover:bg-[#febc22] group-hover:text-[#140a33] motion-safe:transition-colors"
              >
                <span>Országok felsorolásának megtekintése</span>
                <ArrowRight class="w-4 h-4" aria-hidden="true" />
              </span>
            </div>
          </div>
        </RouterLink>
      </div>
    </section>

    <!-- How Interrail Works -->
    <section
      aria-labelledby="how-it-works-heading"
      class="bg-white border-y border-[#dcdce9] py-14 sm:py-20"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
          <h2
            id="how-it-works-heading"
            class="text-2xl sm:text-3xl font-extrabold text-[#140a33] tracking-tight"
          >
            Hogyan működnek az Interrail bérletek?
          </h2>
          <p class="mt-2 text-sm sm:text-base text-[#4b4a67]">
            Minden fontos tudnivaló az utazási napokról, kocsiosztályokról és kedvezményekről.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <article class="rounded-2xl bg-[#f7f7fb] border border-[#dcdce9] p-5 space-y-3">
            <span
              class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#140a33] text-[#febc22]"
              aria-hidden="true"
            >
              <CalendarClock class="w-5 h-5" />
            </span>
            <h3 class="text-base font-extrabold text-[#140a33]">Flexi vagy folyamatos</h3>
            <p class="text-sm text-[#4b4a67] leading-relaxed">
              A <strong>flexi</strong> bérlet 1–2 hónapon belül bármely N napon használható; a
              <strong>folyamatos</strong> bérlet összefüggő időszakra érvényes kimaradó napok
              nélkül.
            </p>
          </article>

          <article class="rounded-2xl bg-[#f7f7fb] border border-[#dcdce9] p-5 space-y-3">
            <span
              class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#140a33] text-[#febc22]"
              aria-hidden="true"
            >
              <Moon class="w-5 h-5" />
            </span>
            <h3 class="text-base font-extrabold text-[#140a33]">Éjszakai vonat szabály</h3>
            <p class="text-sm text-[#4b4a67] leading-relaxed">
              Utazási nap minden olyan nap, amikor menetrend szerint felszállsz egy vonatra.
              Éjszakai járatnál csak a kiinduló nap számít, ha nem szállsz át.
            </p>
          </article>

          <article class="rounded-2xl bg-[#f7f7fb] border border-[#dcdce9] p-5 space-y-3">
            <span
              class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#140a33] text-[#febc22]"
              aria-hidden="true"
            >
              <Armchair class="w-5 h-5" />
            </span>
            <h3 class="text-base font-extrabold text-[#140a33]">1. és 2. osztály</h3>
            <p class="text-sm text-[#4b4a67] leading-relaxed">
              A 2. osztályú bérlet a 2. osztályra érvényes, míg az 1. osztályú bérlettel mindkét
              kocsiosztályon utazhatsz tágasabb kényelemmel.
            </p>
          </article>

          <article class="rounded-2xl bg-[#f7f7fb] border border-[#dcdce9] p-5 space-y-3">
            <span
              class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#140a33] text-[#febc22]"
              aria-hidden="true"
            >
              <Percent class="w-5 h-5" />
            </span>
            <h3 class="text-base font-extrabold text-[#140a33]">Korosztály kedvezmények</h3>
            <p class="text-sm text-[#4b4a67] leading-relaxed">
              28 év alatt 20–25% ifjúsági kedvezmény, 60 év felett 10% Senior kedvezmény jár.
              Németországba kedvezményes Twin bérlet is kapható.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- Featured Countries Preview -->
    <section
      v-if="featuredDestinations.length"
      aria-labelledby="featured-countries-heading"
      class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20"
    >
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
          <h2
            id="featured-countries-heading"
            class="text-2xl sm:text-3xl font-extrabold text-[#140a33] tracking-tight"
          >
            Népszerű egyországos úti célok
          </h2>
          <p class="mt-1.5 text-sm sm:text-base text-[#4b4a67]">
            Ízelítő a 30 választható egyországos bérlet közül – kattints bármelyikre a részletes
            árakért!
          </p>
        </div>

        <RouterLink
          to="/countries"
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#140a33] text-white hover:bg-[#241459] shrink-0 motion-safe:transition-colors"
        >
          <span>Mind a 30 ország megtekintése</span>
          <ArrowRight class="w-4 h-4 text-[#febc22]" aria-hidden="true" />
        </RouterLink>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <CountryCard
          v-for="dest in featuredDestinations"
          :key="dest.slug"
          :destination="dest"
        />
      </div>
    </section>
  </BaseLayout>
</template>

<route lang="yaml">
name: index
meta:
  title: Főoldal
</route>
