<script setup>
import { ref, computed, onMounted } from 'vue'
import { Search, MapPin, Globe, X, AlertCircle } from '@lucide/vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import CountryCard from '@components/interrail/CountryCard.vue'
import { useInterrailStore } from '@stores/interrailStore.js'

const store = useInterrailStore()

const searchQuery = ref('')
const selectedCategory = ref('all')

const filteredCountries = computed(() => {
  const q = searchQuery.value.trim().toLowerCase()
  return store.oneCountryDestinations.filter((dest) => {
    if (selectedCategory.value !== 'all' && dest.category?.code !== selectedCategory.value) {
      return false
    }
    if (!q) return true
    return (
      dest.name.toLowerCase().includes(q) ||
      dest.description.toLowerCase().includes(q) ||
      (dest.notes && dest.notes.toLowerCase().includes(q))
    )
  })
})

function clearFilters() {
  searchQuery.value = ''
  selectedCategory.value = 'all'
}

onMounted(() => {
  store.fetchDestinations()
})
</script>

<template>
  <BaseLayout>
    <!-- Header Banner -->
    <section class="bg-[#140a33] text-white border-b-4 border-[#febc22]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <nav aria-label="Morzsamorzsák" class="text-xs sm:text-sm text-white/75 mb-4">
          <ol class="flex items-center gap-2">
            <li>
              <RouterLink to="/" class="hover:text-[#febc22] underline-offset-2 hover:underline">
                Főoldal
              </RouterLink>
            </li>
            <li aria-hidden="true">/</li>
            <li class="font-semibold text-[#febc22]" aria-current="page">
              Egyországos bérletek
            </li>
          </ol>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
          <div class="max-w-2xl space-y-3">
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-[#febc22] text-[#140a33]"
            >
              <MapPin class="w-3.5 h-3.5" aria-hidden="true" />
              {{ store.oneCountryDestinations.length || 30 }} választható úti cél
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white">
              Egyországos Interrail bérletek
            </h1>
            <p class="text-sm sm:text-base text-white/85 leading-relaxed">
              Válassz országot az alábbi listából a részletes flexi bérletárak, korosztály
              kedvezmények és kocsiosztályok megtekintéséhez!
            </p>
          </div>

          <RouterLink
            to="/passes/global"
            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold bg-white/10 hover:bg-white/20 text-white border border-white/25 shrink-0 motion-safe:transition-colors self-start lg:self-auto"
          >
            <Globe class="w-4 h-4 text-[#febc22]" aria-hidden="true" />
            <span>Inkább több országot járnál be? Globális bérlet</span>
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- Search & Category Filter -->
    <section
      aria-label="Országok szűrése"
      class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-4"
    >
      <div
        class="bg-white rounded-2xl border border-[#dcdce9] shadow-sm p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4"
      >
        <!-- Search input -->
        <div class="relative flex-1 max-w-md">
          <label for="country-search" class="sr-only">Ország keresése név vagy leírás alapján</label>
          <Search
            class="w-4 h-4 text-[#4b4a67] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
            aria-hidden="true"
          />
          <input
            id="country-search"
            v-model="searchQuery"
            type="search"
            placeholder="Ország keresése (pl. Ausztria, Olaszország)..."
            class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-[#dcdce9] bg-[#f7f7fb] text-sm text-[#140a33] placeholder:text-[#4b4a67] focus:bg-white focus:border-[#140a33]"
          />
          <button
            v-if="searchQuery"
            type="button"
            aria-label="Keresés törlése"
            class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 rounded text-[#4b4a67] hover:text-[#140a33] cursor-pointer"
            @click="searchQuery = ''"
          >
            <X class="w-4 h-4" aria-hidden="true" />
          </button>
        </div>

        <!-- Category pills -->
        <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Árkategória szűrő">
          <span class="text-xs font-bold uppercase tracking-wider text-[#4b4a67] mr-1">
            Árkategória:
          </span>
          <button
            type="button"
            :aria-pressed="selectedCategory === 'all'"
            class="px-3 py-1.5 rounded-lg text-xs font-bold border motion-safe:transition-colors cursor-pointer"
            :class="
              selectedCategory === 'all'
                ? 'bg-[#140a33] text-[#febc22] border-[#140a33]'
                : 'bg-white text-[#140a33] border-[#dcdce9] hover:border-[#140a33]/50'
            "
            @click="selectedCategory = 'all'"
          >
            Összes
          </button>
          <button
            v-for="cat in store.availableCategories"
            :key="cat"
            type="button"
            :aria-pressed="selectedCategory === cat"
            class="px-3 py-1.5 rounded-lg text-xs font-bold border motion-safe:transition-colors cursor-pointer"
            :class="
              selectedCategory === cat
                ? 'bg-[#140a33] text-[#febc22] border-[#140a33]'
                : 'bg-white text-[#140a33] border-[#dcdce9] hover:border-[#140a33]/50'
            "
            @click="selectedCategory = cat"
          >
            {{ cat }}
          </button>
        </div>
      </div>

      <p class="mt-3 text-xs sm:text-sm font-medium text-[#4b4a67]" aria-live="polite">
        Megjelenítve: <strong class="text-[#140a33]">{{ filteredCountries.length }}</strong> /
        {{ store.oneCountryDestinations.length }} ország
      </p>
    </section>

    <!-- Countries Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 pt-2">
      <!-- Error state -->
      <div
        v-if="store.destinationsError"
        role="alert"
        class="rounded-2xl bg-red-50 border border-red-200 p-6 flex items-center gap-3 text-red-900"
      >
        <AlertCircle class="w-5 h-5 shrink-0" aria-hidden="true" />
        <p class="text-sm font-semibold">{{ store.destinationsError }}</p>
      </div>

      <!-- Loading skeleton -->
      <div
        v-else-if="store.loadingDestinations && !store.destinationsLoaded"
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5"
        aria-busy="true"
        aria-label="Országok betöltése"
      >
        <div
          v-for="n in 8"
          :key="n"
          class="bg-white rounded-2xl border border-[#dcdce9] overflow-hidden h-80 motion-safe:animate-pulse"
        >
          <div class="h-44 bg-[#ececf5]" />
          <div class="p-4 space-y-3">
            <div class="h-4 bg-[#ececf5] rounded w-3/4" />
            <div class="h-3 bg-[#ececf5] rounded w-full" />
            <div class="h-3 bg-[#ececf5] rounded w-2/3" />
          </div>
        </div>
      </div>

      <!-- Empty search state -->
      <div
        v-else-if="filteredCountries.length === 0"
        class="bg-white rounded-2xl border border-[#dcdce9] p-10 text-center space-y-3"
      >
        <p class="text-lg font-bold text-[#140a33]">
          Nem található ország a megadott szűrőfeltételekkel.
        </p>
        <p class="text-sm text-[#4b4a67]">
          Próbálj más keresőkifejezést, vagy állítsd alaphelyzetbe a szűrőt!
        </p>
        <button
          type="button"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold bg-[#febc22] text-[#140a33] hover:bg-[#e5a40f] cursor-pointer"
          @click="clearFilters"
        >
          Szűrők törlése
        </button>
      </div>

      <!-- Country cards grid -->
      <div
        v-else
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5"
      >
        <CountryCard
          v-for="destination in filteredCountries"
          :key="destination.slug"
          :destination="destination"
        />
      </div>
    </section>
  </BaseLayout>
</template>

<route lang="yaml">
name: countries
meta:
  title: Egyországos bérletek
</route>
