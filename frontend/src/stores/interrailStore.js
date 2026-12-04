import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { api } from '@utils/http.mjs'

export const useInterrailStore = defineStore('interrail', () => {
  const destinations = ref([])
  const destinationsLoaded = ref(false)
  const loadingDestinations = ref(false)
  const destinationsError = ref(null)

  const currentDestination = ref(null)
  const loadingDetail = ref(false)
  const detailError = ref(null)

  // Filters on pass listing page
  const selectedAgeGroup = ref('adult')
  const selectedTravelClass = ref('all') // 'all' | 1 | 2
  const selectedValidityType = ref('all') // 'all' | 'flex' | 'continuous'

  const globalDestination = computed(() =>
    destinations.value.find((d) => d.area_type === 'global') || null
  )

  const oneCountryDestinations = computed(() =>
    destinations.value.filter((d) => d.area_type === 'one_country')
  )

  const availableCategories = computed(() => {
    const codes = new Set(
      oneCountryDestinations.value.map((d) => d.category?.code).filter(Boolean)
    )
    return ['A', 'B', 'C', 'D', 'E', 'F', 'G'].filter((c) => codes.has(c))
  })

  async function fetchDestinations(force = false) {
    if (destinationsLoaded.value && !force) return
    loadingDestinations.value = true
    destinationsError.value = null
    try {
      const response = await api.get('/api/destinations')
      destinations.value = response.data.data || []
      destinationsLoaded.value = true
    } catch (err) {
      destinationsError.value =
        'Nem sikerült betölteni az úti célokat. Kérjük, próbáld meg később újra.'
      console.error(err)
    } finally {
      loadingDestinations.value = false
    }
  }

  async function fetchDestinationDetail(slug) {
    loadingDetail.value = true
    detailError.value = null
    try {
      const response = await api.get(`/api/destinations/${encodeURIComponent(slug)}`)
      const data = response.data.data
      currentDestination.value = data

      // Keep active age group valid for the selected destination (e.g. Germany has no 'senior')
      const available = data.available_age_groups || []
      if (
        selectedAgeGroup.value !== 'all' &&
        available.length > 0 &&
        !available.includes(selectedAgeGroup.value)
      ) {
        selectedAgeGroup.value = available.includes('adult') ? 'adult' : 'all'
      }

      const validTypes = data.available_validity_types || []
      if (
        selectedValidityType.value !== 'all' &&
        validTypes.length > 0 &&
        !validTypes.includes(selectedValidityType.value)
      ) {
        selectedValidityType.value = 'all'
      }
    } catch (err) {
      currentDestination.value = null
      detailError.value =
        err?.response?.status === 404
          ? 'A keresett ország vagy bérlet nem található.'
          : 'Hiba történt a bérletek betöltése során.'
      console.error(err)
    } finally {
      loadingDetail.value = false
    }
  }

  const filteredPasses = computed(() => {
    const passes = currentDestination.value?.passes || []
    return passes.filter((pass) => {
      if (selectedAgeGroup.value !== 'all' && pass.age_group !== selectedAgeGroup.value) {
        return false
      }
      if (
        selectedTravelClass.value !== 'all' &&
        pass.travel_class !== Number(selectedTravelClass.value)
      ) {
        return false
      }
      if (
        selectedValidityType.value !== 'all' &&
        pass.validity_type !== selectedValidityType.value
      ) {
        return false
      }
      return true
    })
  })

  const flexPasses = computed(() =>
    filteredPasses.value.filter((p) => p.validity_type === 'flex')
  )

  const continuousPasses = computed(() =>
    filteredPasses.value.filter((p) => p.validity_type === 'continuous')
  )

  function resetFilters() {
    selectedAgeGroup.value = 'adult'
    selectedTravelClass.value = 'all'
    selectedValidityType.value = 'all'
  }

  return {
    destinations,
    destinationsLoaded,
    loadingDestinations,
    destinationsError,
    currentDestination,
    loadingDetail,
    detailError,
    selectedAgeGroup,
    selectedTravelClass,
    selectedValidityType,
    globalDestination,
    oneCountryDestinations,
    availableCategories,
    filteredPasses,
    flexPasses,
    continuousPasses,
    fetchDestinations,
    fetchDestinationDetail,
    resetFilters,
  }
})
