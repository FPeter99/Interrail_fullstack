<script setup>
import { ArrowRight, Info } from '@lucide/vue'
import { formatPrice } from '@utils/passFormatters.js'

defineProps({
  destination: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <RouterLink
    :to="`/passes/${destination.slug}`"
    class="group flex flex-col bg-white rounded-2xl border border-[#dcdce9] overflow-hidden shadow-sm hover:shadow-lg hover:border-[#140a33]/40 motion-safe:transition-all motion-safe:hover:-translate-y-0.5"
  >
    <!-- Promo image with category & price overlay -->
    <div class="relative aspect-[16/10] bg-[#140a33] overflow-hidden">
      <img
        :src="destination.image"
        :alt="`${destination.name} vasúti úti cél`"
        loading="lazy"
        class="w-full h-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105"
      />
      <div
        class="absolute inset-0 bg-gradient-to-t from-[#140a33]/85 via-[#140a33]/20 to-transparent"
        aria-hidden="true"
      />

      <!-- Top-left price category badge -->
      <span
        v-if="destination.category?.code"
        class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-[#140a33]/90 text-[#febc22] border border-[#febc22]/40"
      >
        {{ destination.category.code }} kategória
      </span>

      <!-- Bottom overlay: flag + country name -->
      <div class="absolute bottom-3 left-3 right-3 flex items-center gap-2.5">
        <img
          :src="destination.flag"
          :alt="`${destination.name} zászlaja`"
          width="32"
          height="24"
          loading="lazy"
          class="w-8 h-6 rounded object-cover shadow-md border border-white/60 shrink-0 bg-white"
        />
        <h3 class="text-lg font-extrabold text-white tracking-tight truncate drop-shadow-sm">
          {{ destination.name }}
        </h3>
      </div>
    </div>

    <!-- Card body -->
    <div class="flex flex-col flex-1 p-4 gap-3">
      <p class="text-sm text-[#4b4a67] line-clamp-2 leading-relaxed">
        {{ destination.description }}
      </p>

      <p
        v-if="destination.notes"
        class="inline-flex items-start gap-1.5 text-xs font-medium text-[#140a33] bg-[#febc22]/20 border border-[#febc22]/50 rounded-lg px-2.5 py-1.5"
      >
        <Info class="w-3.5 h-3.5 shrink-0 mt-0.5 text-[#140a33]" aria-hidden="true" />
        <span class="line-clamp-2">{{ destination.notes }}</span>
      </p>

      <div class="mt-auto pt-3 border-t border-[#ececf5] flex items-center justify-between gap-2">
        <div>
          <span class="block text-[11px] font-semibold uppercase tracking-wide text-[#4b4a67]">
            Felnőtt 2. oszt.
          </span>
          <span class="text-lg font-extrabold text-[#140a33]">
            {{ formatPrice(destination.min_adult_price ?? destination.min_price) }}-tól
          </span>
        </div>

        <span
          class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold bg-[#140a33] text-white group-hover:bg-[#febc22] group-hover:text-[#140a33] motion-safe:transition-colors"
        >
          <span>Bérletek</span>
          <ArrowRight class="w-3.5 h-3.5" aria-hidden="true" />
        </span>
      </div>
    </div>
  </RouterLink>
</template>
