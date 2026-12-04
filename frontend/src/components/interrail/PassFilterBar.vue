<script setup>
import { computed } from 'vue'
import { LayoutGrid, List, Filter, RotateCcw } from '@lucide/vue'
import {
  AGE_GROUP_SHORT_LABELS,
  TRAVEL_CLASS_LABELS,
  VALIDITY_TYPE_LABELS,
} from '@utils/passFormatters.js'
import { useUiStore } from '@stores/uiStore.js'

const props = defineProps({
  availableAgeGroups: {
    type: Array,
    default: () => ['adult', 'youth', 'senior'],
  },
  availableValidityTypes: {
    type: Array,
    default: () => ['flex'],
  },
  selectedAgeGroup: {
    type: String,
    required: true,
  },
  selectedTravelClass: {
    type: [String, Number],
    required: true,
  },
  selectedValidityType: {
    type: String,
    required: true,
  },
  totalCount: {
    type: Number,
    default: 0,
  },
})

const emit = defineEmits([
  'update:selectedAgeGroup',
  'update:selectedTravelClass',
  'update:selectedValidityType',
  'reset',
])

const uiStore = useUiStore()

const ageOptions = computed(() => [
  { value: 'all', label: 'Összes' },
  ...props.availableAgeGroups.map((group) => ({
    value: group,
    label: AGE_GROUP_SHORT_LABELS[group] || group,
  })),
])

const classOptions = [
  { value: 'all', label: 'Mindkettő' },
  { value: 2, label: TRAVEL_CLASS_LABELS[2] },
  { value: 1, label: TRAVEL_CLASS_LABELS[1] },
]

const validityOptions = computed(() => [
  { value: 'all', label: 'Összes típus' },
  ...props.availableValidityTypes.map((type) => ({
    value: type,
    label: VALIDITY_TYPE_LABELS[type] || type,
  })),
])

const hasActiveCustomFilter = computed(
  () =>
    props.selectedAgeGroup !== 'adult' ||
    props.selectedTravelClass !== 'all' ||
    props.selectedValidityType !== 'all'
)
</script>

<template>
  <section
    aria-label="Bérlet szűrők és megjelenítés"
    class="bg-white rounded-2xl border border-[#dcdce9] shadow-sm p-4 sm:p-5 space-y-4"
  >
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2">
        <span
          class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#140a33] text-[#febc22]"
          aria-hidden="true"
        >
          <Filter class="w-4 h-4" />
        </span>
        <div>
          <h2 class="text-base font-bold text-[#140a33]">Szűrés és nézet</h2>
          <p class="text-xs text-[#4b4a67]">
            {{ totalCount }} találat a jelenlegi feltételekkel
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <button
          v-if="hasActiveCustomFilter"
          type="button"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-[#140a33] bg-[#ececf5] hover:bg-[#dcdce9] cursor-pointer"
          @click="emit('reset')"
        >
          <RotateCcw class="w-3.5 h-3.5" aria-hidden="true" />
          Alaphelyzet
        </button>

        <!-- View mode switch (Card / List) -->
        <div
          role="group"
          aria-label="Megjelenítési nézet választása"
          class="inline-flex items-center rounded-xl bg-[#ececf5] p-1 border border-[#dcdce9]"
        >
          <button
            type="button"
            :aria-pressed="uiStore.viewMode === 'card'"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold motion-safe:transition-colors cursor-pointer"
            :class="
              uiStore.viewMode === 'card'
                ? 'bg-[#140a33] text-[#febc22] shadow-sm'
                : 'text-[#140a33] hover:bg-white/60'
            "
            @click="uiStore.setViewMode('card')"
          >
            <LayoutGrid class="w-3.5 h-3.5" aria-hidden="true" />
            <span>Kártyás</span>
          </button>
          <button
            type="button"
            :aria-pressed="uiStore.viewMode === 'list'"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold motion-safe:transition-colors cursor-pointer"
            :class="
              uiStore.viewMode === 'list'
                ? 'bg-[#140a33] text-[#febc22] shadow-sm'
                : 'text-[#140a33] hover:bg-white/60'
            "
            @click="uiStore.setViewMode('list')"
          >
            <List class="w-3.5 h-3.5" aria-hidden="true" />
            <span>Listás</span>
          </button>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-3 border-t border-[#ececf5]">
      <!-- Age group filter -->
      <fieldset>
        <legend class="text-xs font-bold uppercase tracking-wider text-[#4b4a67] mb-2">
          Korosztály / utastípus
        </legend>
        <div class="flex flex-wrap gap-1.5">
          <button
            v-for="opt in ageOptions"
            :key="opt.value"
            type="button"
            :aria-pressed="selectedAgeGroup === opt.value"
            class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold border motion-safe:transition-colors cursor-pointer"
            :class="
              selectedAgeGroup === opt.value
                ? 'bg-[#140a33] text-[#febc22] border-[#140a33]'
                : 'bg-white text-[#140a33] border-[#dcdce9] hover:border-[#140a33]/50 hover:bg-[#f7f7fb]'
            "
            @click="emit('update:selectedAgeGroup', opt.value)"
          >
            {{ opt.label }}
          </button>
        </div>
      </fieldset>

      <!-- Travel class filter -->
      <fieldset>
        <legend class="text-xs font-bold uppercase tracking-wider text-[#4b4a67] mb-2">
          Kocsiosztály
        </legend>
        <div class="flex flex-wrap gap-1.5">
          <button
            v-for="opt in classOptions"
            :key="String(opt.value)"
            type="button"
            :aria-pressed="String(selectedTravelClass) === String(opt.value)"
            class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold border motion-safe:transition-colors cursor-pointer"
            :class="
              String(selectedTravelClass) === String(opt.value)
                ? 'bg-[#140a33] text-[#febc22] border-[#140a33]'
                : 'bg-white text-[#140a33] border-[#dcdce9] hover:border-[#140a33]/50 hover:bg-[#f7f7fb]'
            "
            @click="emit('update:selectedTravelClass', opt.value)"
          >
            {{ opt.label }}
          </button>
        </div>
      </fieldset>

      <!-- Validity type filter (shown when multiple types exist, e.g. Global) -->
      <fieldset v-if="availableValidityTypes.length > 1">
        <legend class="text-xs font-bold uppercase tracking-wider text-[#4b4a67] mb-2">
          Érvényesség típusa
        </legend>
        <div class="flex flex-wrap gap-1.5">
          <button
            v-for="opt in validityOptions"
            :key="opt.value"
            type="button"
            :aria-pressed="selectedValidityType === opt.value"
            class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold border motion-safe:transition-colors cursor-pointer"
            :class="
              selectedValidityType === opt.value
                ? 'bg-[#febc22] text-[#140a33] border-[#d99700]'
                : 'bg-white text-[#140a33] border-[#dcdce9] hover:border-[#140a33]/50 hover:bg-[#f7f7fb]'
            "
            @click="emit('update:selectedValidityType', opt.value)"
          >
            {{ opt.label }}
          </button>
        </div>
      </fieldset>
    </div>
  </section>
</template>
