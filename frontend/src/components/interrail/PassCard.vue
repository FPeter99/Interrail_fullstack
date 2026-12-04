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
    class="group flex flex-col bg-white rounded-2xl border border-[#dcdce9] p-5 shadow-sm hover:shadow-md hover:border-[#140a33]/40 motion-safe:transition-all"
  >
    <div class="flex items-start gap-4">
      <PassDaysIcon :travel-days="pass.travel_days" :validity-type="pass.validity_type" />

      <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center gap-1.5 mb-1.5">
          <span
            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold"
            :class="
              pass.validity_type === 'continuous'
                ? 'bg-[#140a33] text-[#febc22]'
                : 'bg-[#febc22]/25 text-[#140a33]'
            "
          >
            {{ VALIDITY_TYPE_LABELS[pass.validity_type] }}
          </span>
        </div>

        <h3 class="text-base sm:text-lg font-extrabold text-[#140a33] leading-snug">
          {{ formatValidityTitle(pass) }}
        </h3>
      </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-2 text-xs font-semibold">
      <span
        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#f7f7fb] text-[#140a33] border border-[#dcdce9]"
      >
        <User class="w-3.5 h-3.5 text-[#4b4a67]" aria-hidden="true" />
        {{ AGE_GROUP_LABELS[pass.age_group] || pass.age_group }}
      </span>
      <span
        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border"
        :class="
          pass.travel_class === 1
            ? 'bg-[#febc22]/20 text-[#140a33] border-[#febc22]'
            : 'bg-[#f7f7fb] text-[#140a33] border-[#dcdce9]'
        "
      >
        <Armchair class="w-3.5 h-3.5 text-[#4b4a67]" aria-hidden="true" />
        {{ TRAVEL_CLASS_LABELS[pass.travel_class] }}
      </span>
    </div>

    <div class="mt-5 pt-4 border-t border-[#ececf5] flex items-end justify-between gap-3">
      <div>
        <span class="text-2xl font-extrabold text-[#140a33] tracking-tight">
          {{ formatPrice(pass.price) }}
        </span>
        <span class="block text-xs font-medium text-[#4b4a67]">
          {{ formatPerDayPrice(pass) }}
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
