<script setup>
import BaseHeader from '@components/layout/BaseHeader.vue'
import BaseFooter from '@components/layout/BaseFooter.vue'
</script>

<template>
  <div class="min-h-screen flex flex-col bg-[#f7f7fb] text-[#140a33]">
    <a
      href="#main-content"
      class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-lg focus:bg-[#febc22] focus:text-[#140a33] focus:font-bold focus:shadow-lg"
    >
      Ugrás a fő tartalomra
    </a>

    <BaseHeader />

    <main id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
      <slot />
    </main>

    <BaseFooter />
  </div>
</template>
