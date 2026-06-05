<template>
  <div class="min-h-screen bg-slate-50 flex font-sans antialiased text-slate-800">
    <!-- Desktop Sidebar -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 bg-blue-950 border-r border-blue-900 flex-shrink-0 z-20 text-blue-200">
      <div class="h-16 flex items-center px-6 border-b border-blue-900 gap-3">
        <div class="h-9 w-9 rounded-xl bg-blue-600 flex items-center justify-center text-white font-extrabold shadow-lg shadow-blue-500/30 font-display text-lg">Q</div>
        <div>
          <p class="text-sm font-bold text-white tracking-wide uppercase font-display">Questionnaire</p>
          <p class="text-[10px] text-blue-400 font-bold uppercase tracking-widest">Examiner Portal</p>
        </div>
      </div>

      <nav class="flex-1 px-3 py-6 space-y-1">
        <Link 
          :href="route('examiner.dashboard')" 
          :class="isRouteActive('examiner.dashboard') ? 'bg-blue-900 text-white border-l-2 border-blue-500 shadow-sm shadow-blue-500/5' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
          class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
        >
          <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
          </svg>
          Dashboard
        </Link>

        <Link 
          :href="route('examiner.questionnaires')" 
          :class="isRouteActive('examiner.questionnaires') ? 'bg-blue-900 text-white border-l-2 border-blue-500 shadow-sm shadow-blue-500/5' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
          class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
        >
          <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
          Questionnaires
        </Link>

        <Link 
          :href="route('examiner.questions')" 
          :class="isRouteActive('examiner.questions') ? 'bg-blue-900 text-white border-l-2 border-blue-500 shadow-sm shadow-blue-500/5' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
          class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
        >
          <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"></path>
          </svg>
          Question Bank
        </Link>

        <Link 
          :href="route('examiner.grading')" 
          :class="isRouteActive('examiner.grading') ? 'bg-blue-900 text-white border-l-2 border-blue-500 shadow-sm shadow-blue-500/5' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
          class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
        >
          <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
          </svg>
          Grading Queue
        </Link>

        <Link 
          :href="route('examiner.reports')" 
          :class="isRouteActive('examiner.reports') ? 'bg-blue-900 text-white border-l-2 border-blue-500 shadow-sm shadow-blue-500/5' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
          class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
        >
          <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
          </svg>
          Reports
        </Link>

        <Link 
          :href="route('examiner.questions.import')" 
          :class="isRouteActive('examiner.questions.import') ? 'bg-blue-900 text-white border-l-2 border-blue-500 shadow-sm shadow-blue-500/5' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
          class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
        >
          <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"></path>
          </svg>
          Import Questions
        </Link>
      </nav>

      <div class="p-4 border-t border-blue-900">
        <div class="flex items-center gap-3 p-2.5 rounded-2xl bg-blue-900/40 border border-blue-800/30">
          <div class="h-9 w-9 rounded-xl bg-blue-600 flex items-center justify-center text-white text-xs font-bold font-display uppercase shadow-inner">
            {{ user.first_name.charAt(0) }}{{ user.last_name.charAt(0) }}
          </div>
          <div class="overflow-hidden">
            <p class="text-xs font-bold text-white truncate font-display">{{ user.first_name }} {{ user.last_name }}</p>
            <p class="text-[9px] font-bold text-blue-300/60 uppercase tracking-wider mt-0.5">Examiner</p>
          </div>
        </div>
      </div>
    </aside>

    <!-- Mobile Drawer Sidebar -->
    <transition name="fade">
      <div v-if="mobileMenuOpen" class="fixed inset-0 z-40 lg:hidden bg-slate-950/60 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
    </transition>
    <transition name="slide">
      <aside v-if="mobileMenuOpen" class="fixed inset-y-0 left-0 w-64 bg-blue-950 border-r border-blue-900 z-50 flex flex-col text-slate-300">
        <div class="h-16 flex items-center justify-between px-6 border-b border-blue-900">
          <div class="flex items-center gap-3">
            <div class="h-8 w-8 rounded-xl bg-blue-600 flex items-center justify-center text-white font-extrabold shadow-lg shadow-blue-500/20 font-display">Q</div>
            <p class="text-sm font-bold text-white uppercase tracking-wide font-display">Questionnaire</p>
          </div>
          <button @click="mobileMenuOpen = false" class="text-slate-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>

        <nav class="flex-1 px-3 py-6 space-y-1">
          <Link 
            :href="route('examiner.dashboard')" 
            :class="isRouteActive('examiner.dashboard') ? 'bg-blue-900 text-white border-l-2 border-blue-500' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            Dashboard
          </Link>
          <Link 
            :href="route('examiner.questionnaires')" 
            :class="isRouteActive('examiner.questionnaires') ? 'bg-blue-900 text-white border-l-2 border-blue-500' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            Questionnaires
          </Link>
          <Link 
            :href="route('examiner.questions')" 
            :class="isRouteActive('examiner.questions') ? 'bg-blue-900 text-white border-l-2 border-blue-500' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            Question Bank
          </Link>
          <Link 
            :href="route('examiner.grading')" 
            :class="isRouteActive('examiner.grading') ? 'bg-blue-900 text-white border-l-2 border-blue-500' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            Grading Queue
          </Link>
          <Link 
            :href="route('examiner.reports')" 
            :class="isRouteActive('examiner.reports') ? 'bg-blue-900 text-white border-l-2 border-blue-500' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            Reports
          </Link>
          <Link 
            :href="route('examiner.questions.import')" 
            :class="isRouteActive('examiner.questions.import') ? 'bg-blue-900 text-white border-l-2 border-blue-500' : 'border-l-2 border-transparent text-blue-200/80 hover:bg-blue-900/40 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            Import Questions
          </Link>
        </nav>
      </aside>
    </transition>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Navbar / Top Header -->
      <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 h-16 flex items-center justify-between px-6">
        <div class="flex items-center gap-4">
          <button @click="mobileMenuOpen = true" class="lg:hidden text-slate-600 hover:text-slate-950 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
          <h2 class="text-base font-bold text-slate-900 font-display uppercase tracking-wider">{{ pageTitle }}</h2>
        </div>

        <!-- User profile controls -->
        <div class="flex items-center gap-4">
          <div class="relative">
            <button @click="showProfileMenu = !showProfileMenu" class="flex items-center space-x-2.5 py-1 px-2.5 rounded-full hover:bg-slate-100/80 transition focus:outline-none">
              <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center text-white text-xs font-bold font-display uppercase shadow-inner">
                {{ user.first_name.charAt(0) }}{{ user.last_name.charAt(0) }}
              </div>
              <span class="text-xs font-bold text-slate-700 hidden sm:inline font-display">{{ user.first_name }} {{ user.last_name }}</span>
              <svg class="w-4 h-4 text-slate-400 hidden sm:inline transition-transform duration-200" :class="{ 'rotate-180': showProfileMenu }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            
            <transition name="fade">
              <div v-if="showProfileMenu" class="absolute right-0 mt-2 w-48 bg-white border border-slate-200/80 rounded-2xl shadow-xl py-1.5 z-50">
                <button @click="logout" class="block w-full text-left px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-rose-600 hover:bg-rose-50/50 transition">
                  Logout
                </button>
              </div>
            </transition>
          </div>
        </div>
      </header>

      <!-- Page Wrapper -->
      <main class="flex-1 overflow-y-auto px-6 py-8">
        <div class="max-w-7xl mx-auto">
          <slot></slot>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'

const props = defineProps({
  user: {
    type: Object,
    required: true
  }
})

const showProfileMenu = ref(false)
const mobileMenuOpen = ref(false)

const page = usePage()

const pageTitle = computed(() => {
  const path = page.url.split('?')[0]
  if (path.includes('/dashboard')) return 'Dashboard'
  if (path.includes('/questionnaires/create')) return 'Create Questionnaire'
  if (path.includes('/questionnaires') && path.includes('/edit')) return 'Edit Questionnaire'
  if (path.includes('/questionnaires')) return 'Questionnaires'
  if (path.includes('/questions/import')) return 'Import Questions'
  if (path.includes('/questions')) return 'Question Bank'
  if (path.includes('/grading')) return 'Grading Queue'
  if (path.includes('/reports')) return 'Reports'
  return 'Examiner Portal'
})

const isRouteActive = (routeName) => {
  return route().current(routeName)
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => {
      window.location.href = '/'
    }
  })
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.15s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
.slide-enter-active, .slide-leave-active {
  transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.slide-enter-from, .slide-leave-to {
  transform: translateX(-100%);
}
</style>
