<script setup>
import { computed } from 'vue'
import {
  Zap,
  Compass,
  TrainFront,
  Map,
  Route,
  Mountain,
  CalendarRange,
  Globe,
  Award,
  Crown,
} from '@lucide/vue'
import { formatShortDuration } from '@utils/passFormatters.js'

const props = defineProps({
  travelDays: {
    type: Number,
    required: true,
  },
  validityType: {
    type: String,
    default: 'flex',
  },
  compact: {
    type: Boolean,
    default: false,
  },
})

/**
 * Frontend-computed icon & tier metadata purely from travel_days (never fetched from backend).
 */
const tier = computed(() => {
  const days = props.travelDays
  if (days <= 2) {
    return {
      icon: Zap,
      label: 'Villámút',
      bgClass: 'bg-[#fef3c7] text-[#140a33] border-[#febc22]',
      badgeClass: 'bg-[#140a33] text-[#febc22]',
    }
  }
  if (days <= 4) {
    return {
      icon: Compass,
      label: 'Rövid kaland',
      bgClass: 'bg-[#ede9fe] text-[#140a33] border-[#c4b5fd]',
      badgeClass: 'bg-[#140a33] text-white',
    }
  }
  if (days <= 6) {
    return {
      icon: TrainFront,
      label: 'Klasszikus',
      bgClass: 'bg-[#e0e7ff] text-[#140a33] border-[#a5b4fc]',
      badgeClass: 'bg-[#140a33] text-white',
    }
  }
  if (days <= 8) {
    return {
      icon: Map,
      label: 'Heti körút',
      bgClass: 'bg-[#dbeafe] text-[#140a33] border-[#93c5fd]',
      badgeClass: 'bg-[#140a33] text-white',
    }
  }
  if (days <= 10) {
    return {
      icon: Route,
      label: 'Nagy utazás',
      bgClass: 'bg-[#fef3c7] text-[#140a33] border-[#f59e0b]',
      badgeClass: 'bg-[#140a33] text-[#febc22]',
    }
  }
  if (days <= 15) {
    return {
      icon: Mountain,
      label: 'Kéthetes túra',
      bgClass: 'bg-[#140a33]/10 text-[#140a33] border-[#140a33]/30',
      badgeClass: 'bg-[#140a33] text-[#febc22]',
    }
  }
  if (days <= 22) {
    return {
      icon: CalendarRange,
      label: 'Hosszú túra',
      bgClass: 'bg-[#140a33] text-[#febc22] border-[#140a33]',
      badgeClass: 'bg-[#febc22] text-[#140a33]',
    }
  }
  if (days <= 30) {
    return {
      icon: Globe,
      label: '1 hónapos körút',
      bgClass: 'bg-[#140a33] text-[#febc22] border-[#140a33]',
      badgeClass: 'bg-[#febc22] text-[#140a33]',
    }
  }
  if (days <= 60) {
    return {
      icon: Award,
      label: '2 hónapos túra',
      bgClass: 'bg-[#140a33] text-[#febc22] border-[#febc22]',
      badgeClass: 'bg-[#febc22] text-[#140a33]',
    }
  }
  return {
    icon: Crown,
    label: '3 hónapos grand tour',
    bgClass: 'bg-[#140a33] text-[#febc22] border-[#febc22]',
    badgeClass: 'bg-[#febc22] text-[#140a33]',
  }
})

const shortLabel = computed(() =>
  formatShortDuration({
    travel_days: props.travelDays,
    validity_type: props.validityType,
  })
)
</script>

<template>
  <div
    class="inline-flex flex-col items-center justify-center rounded-xl border shrink-0 select-none"
    :class="[tier.bgClass, compact ? 'w-14 h-14 p-1' : 'w-16 h-16 p-1.5']"
    :title="`${shortLabel} – ${tier.label}`"
    aria-hidden="true"
  >
    <component :is="tier.icon" :class="compact ? 'w-5 h-5' : 'w-6 h-6'" />
    <span
      class="mt-1 px-1.5 py-0.5 rounded text-[10px] font-extrabold leading-none tracking-tight"
      :class="tier.badgeClass"
    >
      {{ shortLabel }}
    </span>
  </div>
</template>
