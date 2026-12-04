<script setup>
import { onMounted, onUnmounted } from 'vue'
import { X, CheckCircle2, Moon, Info } from '@lucide/vue'
import PassDaysIcon from '@components/interrail/PassDaysIcon.vue'
import {
  AGE_GROUP_LABELS,
  AGE_GROUP_NOTES,
  TRAVEL_CLASS_LABELS,
  VALIDITY_TYPE_LABELS,
  formatValidityTitle,
  formatPrice,
  formatPerDayPrice,
} from '@utils/passFormatters.js'

const props = defineProps({
  pass: {
    type: Object,
    default: null,
  },
  destination: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['close'])

function handleKeydown(e) {
  if (e.key === 'Escape' && props.pass) {
    emit('close')
  }
}

onMounted(() => window.addEventListener('keydown', handleKeydown))
onUnmounted(() => window.removeEventListener('keydown', handleKeydown))
</script>

<template>
  <Teleport to="body">
    <div
      v-if="pass && destination"
      role="dialog"
      aria-modal="true"
      aria-labelledby="pass-modal-title"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#140a33]/75 backdrop-blur-xs"
      @click.self="emit('close')"
    >
      <div
        class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-[#dcdce9] overflow-hidden"
      >
        <!-- Header -->
        <div class="bg-[#140a33] text-white p-5 flex items-start justify-between gap-4">
          <div class="flex items-center gap-3.5">
            <img
              :src="destination.flag"
              :alt="`${destination.name} zászlaja`"
              class="w-10 h-7 rounded object-cover border border-white/40 bg-white shrink-0"
            />
            <div>
              <p class="text-xs font-bold uppercase tracking-wider text-[#febc22]">
                {{ destination.area_type === 'global' ? 'Globális bérlet' : 'Egyországos bérlet' }}
                · {{ destination.name }}
              </p>
              <h2 id="pass-modal-title" class="text-xl font-extrabold text-white mt-0.5">
                {{ formatValidityTitle(pass) }}
              </h2>
            </div>
          </div>

          <button
            type="button"
            aria-label="Ablak bezárása"
            class="p-1.5 rounded-lg text-white/80 hover:text-white hover:bg-white/15 cursor-pointer"
            @click="emit('close')"
          >
            <X class="w-5 h-5" aria-hidden="true" />
          </button>
        </div>

        <!-- Body -->
        <div class="p-5 space-y-5">
          <div class="flex items-center justify-between gap-4 bg-[#f7f7fb] rounded-xl p-4 border border-[#dcdce9]">
            <div class="flex items-center gap-3.5">
              <PassDaysIcon :travel-days="pass.travel_days" :validity-type="pass.validity_type" />
              <div>
                <span class="block text-xs font-bold uppercase tracking-wide text-[#4b4a67]">
                  {{ VALIDITY_TYPE_LABELS[pass.validity_type] }}
                </span>
                <span class="block text-sm font-bold text-[#140a33] mt-0.5">
                  {{ AGE_GROUP_LABELS[pass.age_group] }} · {{ TRAVEL_CLASS_LABELS[pass.travel_class] }}
                </span>
                <span class="block text-xs text-[#4b4a67] mt-0.5">
                  {{ AGE_GROUP_NOTES[pass.age_group] }}
                </span>
              </div>
            </div>

            <div class="text-right shrink-0">
              <span class="text-3xl font-extrabold text-[#140a33]">
                {{ formatPrice(pass.price) }}
              </span>
              <span class="block text-xs font-medium text-[#4b4a67]">
                {{ formatPerDayPrice(pass) }}
              </span>
            </div>
          </div>

          <ul class="space-y-2.5 text-sm text-[#140a33]">
            <li class="flex items-start gap-2.5">
              <CheckCircle2 class="w-4 h-4 text-[#140a33] shrink-0 mt-0.5" aria-hidden="true" />
              <span v-if="pass.validity_type === 'flex'">
                <strong>Flexi érvényesség:</strong> {{ pass.validity_months }} hónapon belül bármely
                {{ pass.travel_days }} napon korlátlanul utazhatsz, kimaradó napokkal is.
              </span>
              <span v-else>
                <strong>Folyamatos érvényesség:</strong> {{ formatValidityTitle(pass) }} korlátlan
                vonatozás minden egyes napon, kimaradó napok nélkül.
              </span>
            </li>
            <li class="flex items-start gap-2.5">
              <CheckCircle2 class="w-4 h-4 text-[#140a33] shrink-0 mt-0.5" aria-hidden="true" />
              <span v-if="pass.travel_class === 1">
                <strong>1. osztály:</strong> Érvényes 1. és 2. osztályú kocsikban is, extra
                kényelemmel.
              </span>
              <span v-else>
                <strong>2. osztály:</strong> Kedvező árú utazás 2. osztályú kocsikban.
              </span>
            </li>
            <li class="flex items-start gap-2.5">
              <Moon class="w-4 h-4 text-[#140a33] shrink-0 mt-0.5" aria-hidden="true" />
              <span>
                <strong>Éjszakai vonat szabály:</strong> Éjszakai vonatok esetén csak a felszállás
                napja számít utazási napnak, ha érkezéskor nem szállsz át másik vonatra.
              </span>
            </li>
          </ul>

          <div
            v-if="destination.notes"
            class="flex items-start gap-2.5 text-xs font-medium text-[#140a33] bg-[#febc22]/20 border border-[#febc22] rounded-xl p-3"
          >
            <Info class="w-4 h-4 shrink-0 mt-0.5" aria-hidden="true" />
            <span>{{ destination.notes }}</span>
          </div>

          <div class="flex justify-end pt-2">
            <button
              type="button"
              class="px-5 py-2.5 rounded-xl text-sm font-bold bg-[#140a33] text-white hover:bg-[#241459] cursor-pointer"
              @click="emit('close')"
            >
              Bezárás
            </button>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>
