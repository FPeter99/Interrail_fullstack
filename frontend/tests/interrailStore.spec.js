import { createPinia, setActivePinia } from 'pinia'
import { beforeEach, describe, expect, it } from 'vitest'
import { useInterrailStore } from '@stores/interrailStore.js'
import { useUiStore } from '@stores/uiStore.js'

describe('useInterrailStore', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
  })

  it('filters passes by age group, travel class, and splits flex vs continuous', () => {
    const store = useInterrailStore()
    store.currentDestination = {
      slug: 'global',
      area_type: 'global',
      available_age_groups: ['adult', 'youth', 'senior'],
      available_validity_types: ['flex', 'continuous'],
      passes: [
        { id: 1, validity_type: 'flex', travel_days: 4, validity_months: 1, travel_class: 2, age_group: 'adult', price: 283 },
        { id: 2, validity_type: 'flex', travel_days: 4, validity_months: 1, travel_class: 1, age_group: 'adult', price: 367 },
        { id: 3, validity_type: 'continuous', travel_days: 15, validity_months: null, travel_class: 2, age_group: 'adult', price: 476 },
        { id: 4, validity_type: 'flex', travel_days: 4, validity_months: 1, travel_class: 2, age_group: 'youth', price: 212 },
      ],
    }

    // Default filter: adult, all classes, all validity types
    expect(store.filteredPasses).toHaveLength(3)
    expect(store.flexPasses).toHaveLength(2)
    expect(store.continuousPasses).toHaveLength(1)

    // Filter to youth
    store.selectedAgeGroup = 'youth'
    expect(store.filteredPasses).toHaveLength(1)
    expect(store.filteredPasses[0].price).toBe(212)

    // Filter to 1st class adult
    store.selectedAgeGroup = 'adult'
    store.selectedTravelClass = 1
    expect(store.filteredPasses).toHaveLength(1)
    expect(store.filteredPasses[0].price).toBe(367)

    // Reset filters
    store.resetFilters()
    expect(store.selectedAgeGroup).toBe('adult')
    expect(store.selectedTravelClass).toBe('all')
    expect(store.selectedValidityType).toBe('all')
  })
})

describe('useUiStore', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
  })

  it('switches viewMode between card and list', () => {
    const ui = useUiStore()
    expect(ui.viewMode).toBe('card')
    ui.setViewMode('list')
    expect(ui.viewMode).toBe('list')
    ui.setViewMode('card')
    expect(ui.viewMode).toBe('card')
  })
})
