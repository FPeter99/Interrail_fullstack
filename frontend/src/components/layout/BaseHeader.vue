<script setup>
import { ref } from 'vue'
import { useRoute } from 'vue-router'
import { Menu, X, Globe, MapPin, Home } from '@lucide/vue'

const route = useRoute()
const mobileMenuOpen = ref(false)

const navLinks = [
  { label: 'Főoldal', to: '/', icon: Home },
  { label: 'Globális bérlet', to: '/passes/global', icon: Globe },
  { label: 'Egyországos bérletek', to: '/countries', icon: MapPin },
]

function isLinkActive(to) {
  if (to === '/') return route.path === '/'
  if (to === '/countries') {
    return route.path === '/countries' || (route.path.startsWith('/passes/') && route.path !== '/passes/global')
  }
  return route.path === to
}

function closeMobileMenu() {
  mobileMenuOpen.value = false
}
</script>

<template>
  <header class="sticky top-0 z-40 bg-[#140a33] text-white border-b border-white/10 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 md:h-18 gap-4">
        <!-- Brand -->
        <RouterLink
          to="/"
          class="flex items-center gap-3 rounded-lg py-1 pr-2 group"
          aria-label="Interrail főoldal"
          @click="closeMobileMenu"
        >
          <span
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#febc22] text-[#140a33] font-extrabold text-sm tracking-tight shadow-sm motion-safe:transition-transform motion-safe:group-hover:scale-105"
            aria-hidden="true"
          >
            IR
          </span>
          <div class="flex flex-col leading-none">
            <span class="text-xl font-extrabold tracking-tight text-white">
              Inter<span class="text-[#febc22]">rail</span>
            </span>
            <span class="text-[11px] font-medium text-white/75 tracking-wide hidden sm:block">
              Európai vasúti bérletek
            </span>
          </div>
        </RouterLink>

        <!-- Desktop navigation -->
        <nav aria-label="Fő navigáció" class="hidden md:flex items-center gap-1">
          <RouterLink
            v-for="link in navLinks"
            :key="link.to"
            :to="link.to"
            :aria-current="isLinkActive(link.to) ? 'page' : undefined"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold motion-safe:transition-colors"
            :class="
              isLinkActive(link.to)
                ? 'bg-[#febc22] text-[#140a33]'
                : 'text-white/90 hover:bg-white/10 hover:text-white'
            "
          >
            <component :is="link.icon" class="w-4 h-4 shrink-0" aria-hidden="true" />
            <span>{{ link.label }}</span>
          </RouterLink>
        </nav>

        <!-- Mobile menu button -->
        <button
          type="button"
          class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-white hover:bg-white/10 cursor-pointer"
          :aria-expanded="mobileMenuOpen"
          aria-controls="mobile-nav-menu"
          aria-label="Navigációs menü megnyitása vagy bezárása"
          @click="mobileMenuOpen = !mobileMenuOpen"
        >
          <X v-if="mobileMenuOpen" class="w-6 h-6" aria-hidden="true" />
          <Menu v-else class="w-6 h-6" aria-hidden="true" />
        </button>
      </div>
    </div>

    <!-- Mobile navigation drawer -->
    <nav
      v-show="mobileMenuOpen"
      id="mobile-nav-menu"
      aria-label="Mobil navigáció"
      class="md:hidden bg-[#1c1045] border-t border-white/10 px-4 py-3 space-y-1.5"
    >
      <RouterLink
        v-for="link in navLinks"
        :key="link.to"
        :to="link.to"
        :aria-current="isLinkActive(link.to) ? 'page' : undefined"
        class="flex items-center gap-3 px-4 py-3 rounded-lg text-base font-semibold motion-safe:transition-colors"
        :class="
          isLinkActive(link.to)
            ? 'bg-[#febc22] text-[#140a33]'
            : 'text-white hover:bg-white/10'
        "
        @click="closeMobileMenu"
      >
        <component :is="link.icon" class="w-5 h-5 shrink-0" aria-hidden="true" />
        <span>{{ link.label }}</span>
      </RouterLink>
    </nav>
  </header>
</template>
