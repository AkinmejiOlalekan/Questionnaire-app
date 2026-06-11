import '../css/app.css'
import { createApp, h } from 'vue'
import { createInertiaApp, router } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'
import { ZiggyVue } from 'ziggy-js'
import axios from 'axios'

// Helper to generate a new tab ID
const generateTabId = () => 't_' + Math.random().toString(36).substring(2, 8)

// Helper to get CSRF token
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

// Start the Inertia app
const startApp = (tabId) => {
    // Set global axios headers dynamically on every request
    window.axios = axios
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
    axios.interceptors.request.use((config) => {
        config.headers['X-Tab-Id'] = tabId
        const csrfToken = getCsrfToken()
        if (csrfToken) {
            config.headers['X-CSRF-TOKEN'] = csrfToken
        }
        return config
    })

    // Global hook: add tabId and CSRF token to all Inertia request headers and URL parameters
    router.on('before', (event) => {
        event.detail.visit.headers['X-Tab-Id'] = tabId
        const csrfToken = getCsrfToken()
        if (csrfToken) {
            event.detail.visit.headers['X-CSRF-TOKEN'] = csrfToken
        }
        
        let url = event.detail.visit.url
        if (url instanceof URL) {
            if (!url.searchParams.has('tab')) {
                url.searchParams.set('tab', tabId)
            }
        } else {
            const parsedUrl = new URL(url, window.location.origin)
            if (!parsedUrl.searchParams.has('tab')) {
                parsedUrl.searchParams.set('tab', tabId)
                event.detail.visit.url = parsedUrl
            }
        }
    })

    // After successful navigation, ensure browser address bar is updated with the tab ID
    router.on('navigate', (event) => {
        const url = new URL(window.location.href)
        if (!url.searchParams.has('tab')) {
            url.searchParams.set('tab', tabId)
            window.history.replaceState(window.history.state, '', url.pathname + url.search + url.hash)
        }
    })

    // Listen to pings from other tabs and reply with pong if tab ID matches
    if (typeof BroadcastChannel !== 'undefined') {
        const channel = new BroadcastChannel('tab_session_channel')
        channel.onmessage = (event) => {
            if (event.data && event.data.type === 'PING' && event.data.tabId === tabId) {
                channel.postMessage({ type: 'PONG', tabId: tabId })
            }
        }
    }

    createInertiaApp({
        title: (title) => `${title} - Questionnaire App`,
        resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
        setup({ el, App, props, plugin }) {
            createApp({ render: () => h(App, props) })
                .use(plugin)
                .use(ZiggyVue)
                .mount(el)
        },
    })
}

// Check collision using BroadcastChannel
const checkTabCollision = (candidateId, callback) => {
    if (typeof BroadcastChannel === 'undefined') {
        callback(candidateId)
        return
    }

    const channel = new BroadcastChannel('tab_session_channel')
    let hasPonged = false

    channel.onmessage = (event) => {
        if (event.data && event.data.type === 'PONG' && event.data.tabId === candidateId) {
            hasPonged = true
        }
    }

    channel.postMessage({ type: 'PING', tabId: candidateId })

    setTimeout(() => {
        channel.close()
        if (hasPonged) {
            // Collision! Generate a brand new tab ID
            const newId = generateTabId()
            sessionStorage.setItem('tab_id', newId)
            
            const url = new URL(window.location.href)
            url.searchParams.set('tab', newId)
            window.location.replace(url.pathname + url.search + url.hash)
        } else {
            // No collision!
            callback(candidateId)
        }
    }, 50)
}

// Main Tab Session Initialization Logic
const initializeTabSession = () => {
    const urlParams = new URLSearchParams(window.location.search)
    const urlTab = urlParams.get('tab')
    const savedTab = sessionStorage.getItem('tab_id')

    // Validate regex for security
    const isValidTabId = (id) => id && /^[a-zA-Z0-9_\-]+$/.test(id)

    const urlTabValid = isValidTabId(urlTab)
    const savedTabValid = isValidTabId(savedTab)

    if (urlTabValid) {
        if (savedTabValid && savedTab !== urlTab) {
            // Reused tab or clicked external link with tab ID. Restore savedTab.
            checkTabCollision(savedTab, (finalId) => {
                const url = new URL(window.location.href)
                url.searchParams.set('tab', finalId)
                window.location.replace(url.pathname + url.search + url.hash)
            })
        } else {
            // Normal load or duplicated tab. Check collision on urlTab.
            checkTabCollision(urlTab, (finalId) => {
                sessionStorage.setItem('tab_id', finalId)
                startApp(finalId)
            })
        }
    } else {
        if (savedTabValid) {
            // No tab in URL, but we have a saved one. Check collision, then redirect to include it.
            checkTabCollision(savedTab, (finalId) => {
                const url = new URL(window.location.href)
                url.searchParams.set('tab', finalId)
                window.location.replace(url.pathname + url.search + url.hash)
            })
        } else {
            // Brand new tab
            const newId = generateTabId()
            sessionStorage.setItem('tab_id', newId)
            
            const url = new URL(window.location.href)
            url.searchParams.set('tab', newId)
            window.history.replaceState(window.history.state, '', url.pathname + url.search + url.hash)
            
            startApp(newId)
        }
    }
}

// Run the initialization
initializeTabSession()