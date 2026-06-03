import axios from 'axios'
import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'
import AuthenticatedLayout from './Layouts/AuthenticatedLayout.vue'
import '../css/app.css'

const baseUrl = document.querySelector('meta[name="base-url"]')?.getAttribute('content') || ''
if (baseUrl) {
    axios.defaults.baseURL = baseUrl
    axios.defaults.withCredentials = true
    axios.defaults.withXSRFToken = true
}

createInertiaApp({
    resolve: (name) => {
        const page = resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue'))
        page.then(module => {
            module.default.layout = module.default.layout || AuthenticatedLayout
        })
        return page
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el)
    },
    progress: {
        color: '#3b82f6',
    },
})
