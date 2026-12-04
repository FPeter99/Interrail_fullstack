<script setup>
import { Globe, MapPin, TrainFront } from '@lucide/vue'

const popularCountries = [
  { name: 'Ausztria', slug: 'ausztria' },
  { name: 'Olaszország', slug: 'olaszorszag' },
  { name: 'Németország', slug: 'nemetorszag' },
  { name: 'Franciaország', slug: 'franciaorszag' },
  { name: 'Svájc', slug: 'svajc' },
  { name: 'Spanyolország', slug: 'spanyolorszag' },
]
</script>

<template>
  <footer class="bg-[#140a33] text-white border-t-4 border-[#febc22] mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Brand summary -->
        <div class="space-y-4">
          <RouterLink to="/" class="inline-flex items-center gap-2.5 rounded-lg">
            <span
              class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#febc22] text-[#140a33] font-extrabold text-sm"
              aria-hidden="true"
            >
              IR
            </span>
            <span class="text-xl font-extrabold tracking-tight text-white">
              Inter<span class="text-[#febc22]">rail</span>
            </span>
          </RouterLink>
          <p class="text-sm text-white/80 leading-relaxed">
            Rugalmas vasúti bérletek Európa 33 országába. Fedezd fel a kontinenst fenntarthatóan,
            saját ritmusodban – flexi vagy folyamatos bérlettel.
          </p>
        </div>

        <!-- Bérlettípusok -->
        <div>
          <h2 class="text-sm font-bold uppercase tracking-wider text-[#febc22] mb-4">
            Bérlettípusok
          </h2>
          <ul class="space-y-2.5 text-sm">
            <li>
              <RouterLink
                to="/passes/global"
                class="inline-flex items-center gap-2 text-white/85 hover:text-[#febc22] motion-safe:transition-colors"
              >
                <Globe class="w-4 h-4 shrink-0" aria-hidden="true" />
                Globális bérlet (33 ország)
              </RouterLink>
            </li>
            <li>
              <RouterLink
                to="/countries"
                class="inline-flex items-center gap-2 text-white/85 hover:text-[#febc22] motion-safe:transition-colors"
              >
                <MapPin class="w-4 h-4 shrink-0" aria-hidden="true" />
                Összes egyországos bérlet
              </RouterLink>
            </li>
            <li>
              <RouterLink
                to="/"
                class="inline-flex items-center gap-2 text-white/85 hover:text-[#febc22] motion-safe:transition-colors"
              >
                <TrainFront class="w-4 h-4 shrink-0" aria-hidden="true" />
                Hogyan működik az Interrail?
              </RouterLink>
            </li>
          </ul>
        </div>

        <!-- Népszerű országok -->
        <div>
          <h2 class="text-sm font-bold uppercase tracking-wider text-[#febc22] mb-4">
            Népszerű országok
          </h2>
          <ul class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
            <li v-for="country in popularCountries" :key="country.slug">
              <RouterLink
                :to="`/passes/${country.slug}`"
                class="text-white/85 hover:text-[#febc22] motion-safe:transition-colors"
              >
                {{ country.name }}
              </RouterLink>
            </li>
          </ul>
        </div>

        <!-- Hasznos infók -->
        <div class="space-y-4">
          <h2 class="text-sm font-bold uppercase tracking-wider text-[#febc22]">
            Kedvezmények
          </h2>
          <ul class="space-y-1.5 text-sm text-white/80">
            <li>• Ifjúsági (28 év alatt): 20–25% kedvezmény</li>
            <li>• Senior (60 év felett): 10% kedvezmény</li>
            <li>• Németország: kedvezményes Twin bérlet</li>
          </ul>
        </div>
      </div>

      <div
        class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/70"
      >
        <p>&copy; {{ new Date().getFullYear() }} Interrail Fullstack Projekt. Minden jog fenntartva.</p>
        <p>Az árak euróban (€) értendők.</p>
      </div>
    </div>
  </footer>
</template>
