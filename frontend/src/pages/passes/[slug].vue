<script setup>
import { ref, computed, watch } from 'vue'
import { useRoute } from 'vue-router'
import {
  ArrowLeft,
  Info,
  AlertCircle,
  CalendarClock,
  Infinity as InfinityIcon,
  Globe,
  MapPin,
} from '@lucide/vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import PassFilterBar from '@components/interrail/PassFilterBar.vue'
import PassCard from '@components/interrail/PassCard.vue'
import PassListRow from '@components/interrail/PassListRow.vue'
import PassDetailModal from '@components/interrail/PassDetailModal.vue'
import { useInterrailStore } from '@stores/interrailStore.js'
import { useUiStore } from '@stores/uiStore.js'
import { formatPrice } from '@utils/passFormatters.js'

const route = useRoute()
const store = useInterrailStore()
const uiStore = useUiStore()

const selectedPass = ref(null)

const slug = computed(() => String(route.params.slug || 'global'))
const destination = computed(() => store.currentDestination)
const isGlobal = computed(() => destination.value?.area_type === 'global')

watch(
  slug,
  async (newSlug) => {
    selectedPass.value = null
    await store.fetchDestinationDetail(newSlug)
    if (store.currentDestination?.name) {
      const appName = import.meta.env.VITE_APP_NAME || 'Interrail'
      document.title = `${store.currentDestination.name} | ${appName}`
    }
  },
  { immediate: true }
)
</script>

<template>
  <BaseLayout>
    <!-- Loading state -->
    <div
      v-if="store.loadingDetail && (!destination || destination.slug !== slug)"
      class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-6"
      aria-busy="true"
      aria-label="Bérletek betöltése"
    >
      <div class="h-64 rounded-3xl bg-[#ececf5] motion-safe:animate-pulse" />
      <div class="h-28 rounded-2xl bg-[#ececf5] motion-safe:animate-pulse" />
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div
          v-for="n in 6"
          :key="n"
          class="h-48 rounded-2xl bg-[#ececf5] motion-safe:animate-pulse"
        />
      </div>
    </div>

    <!-- Error / Not Found state -->
    <section
      v-else-if="store.detailError || !destination"
      class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center space-y-5"
    >
      <div
        class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-red-100 text-red-800 mx-auto"
      >
        <AlertCircle class="w-7 h-7" aria-hidden="true" />
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-[#140a33]">
        {{ store.detailError || 'Az oldal nem található' }}
      </h1>
      <p class="text-sm sm:text-base text-[#4b4a67]">
        Válassz a Globális bérlet vagy a 30 elérhető egyországos bérlet közül!
      </p>
      <div class="flex flex-wrap justify-center gap-3 pt-2">
        <RouterLink
          to="/passes/global"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold bg-[#febc22] text-[#140a33] hover:bg-[#e5a40f]"
        >
          <Globe class="w-4 h-4" aria-hidden="true" />
          Globális bérlet
        </RouterLink>
        <RouterLink
          to="/countries"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold bg-[#140a33] text-white hover:bg-[#241459]"
        >
          <MapPin class="w-4 h-4 text-[#febc22]" aria-hidden="true" />
          Összes ország
        </RouterLink>
      </div>
    </section>

    <!-- Destination Detail Content -->
    <template v-else>
      <!-- Destination Hero Header with Image, Flag & Description -->
      <section class="relative bg-[#140a33] text-white border-b-4 border-[#febc22] overflow-hidden">
        <img
          :src="destination.image"
          :alt="`${destination.name} panoráma`"
          class="absolute inset-0 w-full h-full object-cover opacity-35"
        />
        <div
          class="absolute inset-0 bg-gradient-to-r from-[#140a33] via-[#140a33]/90 to-[#140a33]/60"
          aria-hidden="true"
        />

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
          <!-- Breadcrumb -->
          <nav aria-label="Morzsamorzsák" class="text-xs sm:text-sm text-white/80 mb-5">
            <ol class="flex flex-wrap items-center gap-2">
              <li>
                <RouterLink to="/" class="hover:text-[#febc22] underline-offset-2 hover:underline">
                  Főoldal
                </RouterLink>
              </li>
              <li aria-hidden="true">/</li>
              <li v-if="!isGlobal">
                <RouterLink
                  to="/countries"
                  class="hover:text-[#febc22] underline-offset-2 hover:underline"
                >
                  Egyországos bérletek
                </RouterLink>
              </li>
              <li v-if="!isGlobal" aria-hidden="true">/</li>
              <li class="font-semibold text-[#febc22]" aria-current="page">
                {{ destination.name }}
              </li>
            </ol>
          </nav>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Left text block -->
            <div class="lg:col-span-7 space-y-4">
              <div class="flex flex-wrap items-center gap-2.5">
                <span
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-[#febc22] text-[#140a33]"
                >
                  <Globe v-if="isGlobal" class="w-3.5 h-3.5" aria-hidden="true" />
                  <MapPin v-else class="w-3.5 h-3.5" aria-hidden="true" />
                  {{
                    isGlobal
                      ? 'Globális bérlet · 33 ország'
                      : `Egyországos bérlet · ${destination.category?.code} kategória`
                  }}
                </span>
                <span
                  v-if="destination.min_adult_price"
                  class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-white/15 text-white border border-white/25"
                >
                  Felnőtt 2. oszt. {{ formatPrice(destination.min_adult_price) }}-tól
                </span>
              </div>

              <div class="flex items-center gap-4">
                <img
                  :src="destination.flag"
                  :alt="`${destination.name} zászlaja`"
                  width="56"
                  height="42"
                  class="w-12 h-9 sm:w-14 sm:h-10 rounded-lg object-cover shadow-md border-2 border-white/70 bg-white shrink-0"
                />
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white">
                  {{ destination.name }}
                </h1>
              </div>

              <p class="text-sm sm:text-base text-white/90 leading-relaxed max-w-2xl">
                {{ destination.description }}
              </p>

              <!-- Important country/pass note -->
              <div
                v-if="destination.notes"
                role="note"
                class="flex items-start gap-2.5 rounded-xl bg-[#febc22]/15 border border-[#febc22]/70 px-4 py-3 text-sm text-white"
              >
                <Info class="w-4 h-4 text-[#febc22] shrink-0 mt-0.5" aria-hidden="true" />
                <span>{{ destination.notes }}</span>
              </div>

              <div class="pt-1">
                <RouterLink
                  :to="isGlobal ? '/countries' : '/countries'"
                  class="inline-flex items-center gap-2 text-sm font-bold text-[#febc22] hover:underline underline-offset-4"
                >
                  <ArrowLeft v-if="!isGlobal" class="w-4 h-4" aria-hidden="true" />
                  <MapPin v-else class="w-4 h-4" aria-hidden="true" />
                  <span>
                    {{
                      isGlobal
                        ? 'Inkább egyetlen országot keresel? Nézd meg az egyországos bérleteket'
                        : 'Vissza az összes országhoz'
                    }}
                  </span>
                </RouterLink>
              </div>
            </div>

            <!-- Right featured photo card -->
            <div class="lg:col-span-5">
              <figure
                class="rounded-2xl overflow-hidden border-2 border-white/20 shadow-2xl bg-[#140a33]"
              >
                <img
                  :src="destination.image"
                  :alt="`${destination.name} – Interrail utazás`"
                  class="w-full aspect-[16/10] object-cover"
                />
              </figure>
            </div>
          </div>
        </div>
      </section>

      <!-- Main Passes Section -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
        <!-- Filter Bar -->
        <PassFilterBar
          :available-age-groups="destination.available_age_groups || []"
          :available-validity-types="destination.available_validity_types || []"
          :selected-age-group="store.selectedAgeGroup"
          :selected-travel-class="store.selectedTravelClass"
          :selected-validity-type="store.selectedValidityType"
          :total-count="store.filteredPasses.length"
          @update:selected-age-group="store.selectedAgeGroup = $event"
          @update:selected-travel-class="store.selectedTravelClass = $event"
          @update:selected-validity-type="store.selectedValidityType = $event"
          @reset="store.resetFilters()"
        />

        <!-- No results -->
        <div
          v-if="store.filteredPasses.length === 0"
          class="bg-white rounded-2xl border border-[#dcdce9] p-10 text-center space-y-3"
        >
          <p class="text-lg font-bold text-[#140a33]">
            Nincs a szűrésnek megfelelő bérlet.
          </p>
          <button
            type="button"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold bg-[#febc22] text-[#140a33] hover:bg-[#e5a40f] cursor-pointer"
            @click="store.resetFilters()"
          >
            Szűrők visszaállítása
          </button>
        </div>

        <!-- Categorized Pass Lists: Flexi Passes -->
        <section
          v-if="store.flexPasses.length > 0"
          aria-labelledby="flex-passes-heading"
          class="space-y-4"
        >
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b-2 border-[#140a33]/15">
            <div class="flex items-center gap-3">
              <span
                class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#febc22] text-[#140a33] shadow-sm"
                aria-hidden="true"
              >
                <CalendarClock class="w-5 h-5" />
              </span>
              <div>
                <h2 id="flex-passes-heading" class="text-xl sm:text-2xl font-extrabold text-[#140a33]">
                  Flexi bérletek
                </h2>
                <p class="text-xs sm:text-sm text-[#4b4a67]">
                  1 vagy 2 hónapon belül bármikor felhasználható utazási napok, kimaradó napokkal is.
                </p>
              </div>
            </div>
            <span
              class="self-start sm:self-auto px-3 py-1 rounded-full text-xs font-bold bg-[#140a33] text-[#febc22]"
            >
              {{ store.flexPasses.length }} bérlet
            </span>
          </div>

          <div
            v-if="uiStore.viewMode === 'card'"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5"
          >
            <PassCard
              v-for="pass in store.flexPasses"
              :key="pass.id"
              :pass="pass"
              @select="selectedPass = $event"
            />
          </div>

          <div v-else class="space-y-3">
            <PassListRow
              v-for="pass in store.flexPasses"
              :key="pass.id"
              :pass="pass"
              @select="selectedPass = $event"
            />
          </div>
        </section>

        <!-- Categorized Pass Lists: Continuous Passes -->
        <section
          v-if="store.continuousPasses.length > 0"
          aria-labelledby="continuous-passes-heading"
          class="space-y-4 pt-4"
        >
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b-2 border-[#140a33]/15">
            <div class="flex items-center gap-3">
              <span
                class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#140a33] text-[#febc22] shadow-sm"
                aria-hidden="true"
              >
                <InfinityIcon class="w-5 h-5" />
              </span>
              <div>
                <h2
                  id="continuous-passes-heading"
                  class="text-xl sm:text-2xl font-extrabold text-[#140a33]"
                >
                  Folyamatos bérletek
                </h2>
                <p class="text-xs sm:text-sm text-[#4b4a67]">
                  Összefüggő utazási napok megszakítás nélkül – korlátlan vonatozás minden egyes
                  napon!
                </p>
              </div>
            </div>
            <span
              class="self-start sm:self-auto px-3 py-1 rounded-full text-xs font-bold bg-[#140a33] text-[#febc22]"
            >
              {{ store.continuousPasses.length }} bérlet
            </span>
          </div>

          <div
            v-if="uiStore.viewMode === 'card'"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5"
          >
            <PassCard
              v-for="pass in store.continuousPasses"
              :key="pass.id"
              :pass="pass"
              @select="selectedPass = $event"
            />
          </div>

          <div v-else class="space-y-3">
            <PassListRow
              v-for="pass in store.continuousPasses"
              :key="pass.id"
              :pass="pass"
              @select="selectedPass = $event"
            />
          </div>
        </section>
      </div>

      <!-- Pass Detail Modal -->
      <PassDetailModal
        :pass="selectedPass"
        :destination="destination"
        @close="selectedPass = null"
      />
    </template>
  </BaseLayout>
</template>

<route lang="yaml">
name: pass-detail
meta:
  title: Bérletek
</route>
