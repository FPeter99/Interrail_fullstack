<script setup>
import { ArrowUpRight, User, Armchair } from '@lucide/vue'
import PassDaysIcon from '@components/interrail/PassDaysIcon.vue'
import {
  AGE_GROUP_LABELS,
  TRAVEL_CLASS_LABELS,
  VALIDITY_TYPE_LABELS,
  formatValidityTitle,
  formatPrice,
  formatPerDayPrice,
} from '@utils/passFormatters.js'

defineProps({
  pass: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(['select'])
</script>

<template>
  <article
    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-xl border border-[#dcdce9] p-4 shadow-sm hover:border-[#140a33]/40 hover:shadow-md motion-safe:transition-all"
  >
    <div class="flex items-center gap-3.5 min-w-0">
      <PassDaysIcon
        :travel-days="pass.travel_days"
        :validity-type="pass.validity_type"
        compact
      />

      <div class="min-w-0">
        <div class="flex flex-wrap items-center gap-2">
          <h3 class="text-base font-extrabold text-[#140a33]">
            {{ formatValidityTitle(pass) }}
          </h3>
          <span
            class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold"
            :class="
              pass.validity_type === 'continuous'
                ? 'bg-[#140a33] text-[#febc22]'
                : 'bg-[#febc22]/25 text-[#140a33]'
            "
          >
            {{ VALIDITY_TYPE_LABELS[pass.validity_type] }}
          </span>
        </div>

        <div class="mt-1.5 flex flex-wrap items-center gap-3 text-xs font-semibold text-[#4b4a67]">
          <span class="inline-flex items-center gap-1">
            <User class="w-3.5 h-3.5" aria-hidden="true" />
            {{ AGE_GROUP_LABELS[pass.age_group] || pass.age_group }}
          </span>
          <span class="inline-flex items-center gap-1">
            <Armchair class="w-3.5 h-3.5" aria-hidden="true" />
            {{ TRAVEL_CLASS_LABELS[pass.travel_class] }}
          </span>
          <span>• {{ formatPerDayPrice(pass) }}</span>
        </div>
      </div>
    </div>

    <div
      class="flex items-center justify-between sm:justify-end gap-4 pt-3 sm:pt-0 border-t sm:border-t-0 border-[#ececf5] shrink-0"
    >
      <div class="sm:text-right">
        <span class="text-xl font-extrabold text-[#140a33]">
          {{ formatPrice(pass.price) }}
        </span>
      </div>

      <button
        type="button"
        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-bold bg-[#febc22] text-[#140a33] hover:bg-[#e5a40f] motion-safe:transition-colors cursor-pointer"
        @click="emit('select', pass)"
      >
        <span>Részletek</span>
        <ArrowUpRight class="w-4 h-4" aria-hidden="true" />
      </button>
    </div>
  </article>
</template>
