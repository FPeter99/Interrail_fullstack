import { describe, it, expect } from 'vitest'
import {
  formatValidityTitle,
  formatShortDuration,
  formatPrice,
  formatPerDayPrice,
} from '../src/utils/passFormatters.js'

describe('passFormatters', () => {
  it('formats flex pass validity titles in Hungarian', () => {
    expect(
      formatValidityTitle({ validity_type: 'flex', travel_days: 4, validity_months: 1 })
    ).toBe('4 nap 1 hónapon belül')
    expect(
      formatValidityTitle({ validity_type: 'flex', travel_days: 10, validity_months: 2 })
    ).toBe('10 nap 2 hónapon belül')
  })

  it('formats continuous pass validity titles including month labels', () => {
    expect(
      formatValidityTitle({ validity_type: 'continuous', travel_days: 15, validity_months: null })
    ).toBe('15 nap megszakítás nélkül')
    expect(
      formatValidityTitle({ validity_type: 'continuous', travel_days: 30, validity_months: null })
    ).toBe('1 hónap megszakítás nélkül')
    expect(
      formatValidityTitle({ validity_type: 'continuous', travel_days: 60, validity_months: null })
    ).toBe('2 hónap megszakítás nélkül')
    expect(
      formatValidityTitle({ validity_type: 'continuous', travel_days: 90, validity_months: null })
    ).toBe('3 hónap megszakítás nélkül')
  })

  it('formats short duration labels for frontend day icons', () => {
    expect(formatShortDuration({ validity_type: 'flex', travel_days: 5 })).toBe('5 nap')
    expect(formatShortDuration({ validity_type: 'continuous', travel_days: 30 })).toBe('1 hó')
    expect(formatShortDuration({ validity_type: 'continuous', travel_days: 90 })).toBe('3 hó')
  })

  it('formats EUR prices and per-day estimates', () => {
    expect(formatPrice(283)).toContain('283')
    expect(formatPrice(283)).toContain('€')
    expect(formatPerDayPrice({ price: 280, travel_days: 4 })).toBe('kb. 70 € / nap')
  })
})
