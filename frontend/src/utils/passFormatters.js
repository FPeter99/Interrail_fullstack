export const AGE_GROUP_LABELS = {
  adult: 'Felnőtt',
  youth: 'Ifjúsági (28 év alatt)',
  senior: 'Senior (60 év felett)',
  twin: 'Kétszemélyes (Twin)',
}

export const AGE_GROUP_SHORT_LABELS = {
  adult: 'Felnőtt',
  youth: 'Ifjúsági',
  senior: 'Senior',
  twin: 'Kétszemélyes',
}

export const AGE_GROUP_NOTES = {
  adult: '28–59 év közötti utasok számára',
  youth: '20–25% kedvezmény 28 év alatti utasoknak',
  senior: '10% kedvezmény 60 év feletti utasoknak',
  twin: 'Kedvezményes bérlet 2 együtt utazó felnőtt részére (Németország)',
}

export const TRAVEL_CLASS_LABELS = {
  1: '1. osztály',
  2: '2. osztály',
}

export const VALIDITY_TYPE_LABELS = {
  flex: 'Flexi bérlet',
  continuous: 'Folyamatos bérlet',
}

export function formatValidityTitle(pass) {
  if (pass.validity_type === 'flex') {
    const months = pass.validity_months || 1
    return `${pass.travel_days} nap ${months} hónapon belül`
  }

  if (pass.travel_days === 30) {
    return '1 hónap megszakítás nélkül'
  }
  if (pass.travel_days === 60) {
    return '2 hónap megszakítás nélkül'
  }
  if (pass.travel_days === 90) {
    return '3 hónap megszakítás nélkül'
  }

  return `${pass.travel_days} nap megszakítás nélkül`
}

export function formatShortDuration(pass) {
  if (pass.validity_type === 'continuous') {
    if (pass.travel_days === 30) return '1 hó'
    if (pass.travel_days === 60) return '2 hó'
    if (pass.travel_days === 90) return '3 hó'
  }
  return `${pass.travel_days} nap`
}

export function formatPrice(price) {
  if (price === null || price === undefined) return '–'
  return `${new Intl.NumberFormat('hu-HU').format(price)} €`
}

export function formatPerDayPrice(pass) {
  if (!pass.travel_days || !pass.price) return ''
  const perDay = Math.round(pass.price / pass.travel_days)
  return `kb. ${perDay} € / nap`
}
