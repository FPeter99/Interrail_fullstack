export function setTitle(to) {
  const appName = import.meta.env.VITE_APP_NAME || 'Interrail'
  if (to.meta?.title) {
    document.title = `${to.meta.title} | ${appName}`
  } else {
    document.title = `${appName} – Európai vasúti bérletek`
  }
  return true
}
