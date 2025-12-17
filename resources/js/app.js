import Alpine from 'alpinejs'
import focus from '@alpinejs/focus'

console.log('Vite OK')
Alpine.plugin(focus)
window.Alpine = Alpine
Alpine.start()