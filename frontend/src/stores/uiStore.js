import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useUiStore = defineStore(
  'ui',
  () => {
    const viewMode = ref('card') // 'card' | 'list'

    function setViewMode(mode) {
      if (mode === 'card' || mode === 'list') {
        viewMode.value = mode
      }
    }

    return {
      viewMode,
      setViewMode,
    }
  },
  {
    persist: true,
  }
)
