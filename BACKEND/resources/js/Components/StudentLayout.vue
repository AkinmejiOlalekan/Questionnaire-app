<template>
  <div class="min-h-screen bg-slate-50 flex flex-col font-sans antialiased text-slate-800">
    <!-- Top Navbar Header -->
    <header class="bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-800 text-white sticky top-0 z-30 shadow-md border-b border-blue-600/30">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          
          <!-- Logo & Brand Title -->
          <div class="flex items-center gap-3.5">
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-blue-100 hover:text-white transition focus:outline-none">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
              </svg>
            </button>
            
            <div class="h-9 w-9 rounded-xl bg-white text-blue-700 flex items-center justify-center font-extrabold shadow-md font-display text-lg">Q</div>
            <div>
              <p class="text-sm font-bold text-white tracking-wide uppercase font-display leading-tight">Questionnaire</p>
              <p class="text-[9px] text-blue-200 font-bold uppercase tracking-widest leading-none">Student Portal</p>
            </div>
          </div>

          <!-- Desktop Navigation Links -->
          <nav class="hidden lg:flex items-center space-x-2">
            <Link 
              :href="route('student.dashboard')" 
              :class="isRouteActive('student.dashboard') ? 'bg-white/15 text-white shadow-inner border border-white/10' : 'text-blue-100 hover:bg-white/5 hover:text-white border border-transparent'"
              class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs uppercase tracking-wider font-bold transition duration-200"
            >
              Dashboard
            </Link>
            <Link 
              :href="route('student.questionnaires')" 
              :class="isRouteActive('student.questionnaires') ? 'bg-white/15 text-white shadow-inner border border-white/10' : 'text-blue-100 hover:bg-white/5 hover:text-white border border-transparent'"
              class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs uppercase tracking-wider font-bold transition duration-200"
            >
              Questionnaires
            </Link>
            <Link 
              :href="route('student.results')" 
              :class="isRouteActive('student.results') ? 'bg-white/15 text-white shadow-inner border border-white/10' : 'text-blue-100 hover:bg-white/5 hover:text-white border border-transparent'"
              class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs uppercase tracking-wider font-bold transition duration-200"
            >
              Results
            </Link>
            <Link 
              :href="route('student.profile')" 
              :class="isRouteActive('student.profile') ? 'bg-white/15 text-white shadow-inner border border-white/10' : 'text-blue-100 hover:bg-white/5 hover:text-white border border-transparent'"
              class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs uppercase tracking-wider font-bold transition duration-200"
            >
              Profile
            </Link>
          </nav>

          <!-- User controls & Logout -->
          <div class="flex items-center gap-4">
            <div class="text-right hidden sm:block col-span-1">
              <p class="text-xs font-bold text-white font-display">{{ user.first_name }} {{ user.last_name }}</p>
              <p class="text-[9px] font-bold text-blue-200 uppercase tracking-widest mt-0.5">Candidate</p>
            </div>
            
            <div class="relative">
              <button @click="showProfileMenu = !showProfileMenu" class="flex items-center space-x-2.5 py-1 px-1 rounded-full hover:bg-white/5 transition focus:outline-none">
                <div class="w-8 h-8 bg-white/20 border border-white/30 text-white rounded-xl flex items-center justify-center text-xs font-bold font-display uppercase shadow-inner">
                  {{ user.first_name.charAt(0) }}{{ user.last_name.charAt(0) }}
                </div>
                <svg class="w-4 h-4 text-blue-200 transition-transform duration-200" :class="{ 'rotate-180': showProfileMenu }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </button>
              
              <transition name="fade">
                <div v-if="showProfileMenu" class="absolute right-0 mt-2 w-48 bg-white border border-slate-200/80 rounded-2xl shadow-xl py-1.5 z-50 text-slate-800">
                  <Link :href="route('student.profile')" class="block px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-slate-600 hover:bg-slate-50 hover:text-blue-700 transition" @click="showProfileMenu = false">
                    Profile Settings
                  </Link>
                  <div class="border-t border-slate-100 my-1"></div>
                  <button @click="logout" class="block w-full text-left px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-rose-600 hover:bg-rose-50/50 transition">
                    Logout
                  </button>
                </div>
              </transition>
            </div>
          </div>

        </div>
      </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <transition name="fade">
      <div v-if="mobileMenuOpen" class="fixed inset-0 z-40 lg:hidden bg-slate-950/60 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
    </transition>
    <transition name="slide">
      <aside v-if="mobileMenuOpen" class="fixed inset-y-0 left-0 w-64 bg-blue-800 border-r border-blue-700 z-50 flex flex-col text-blue-100">
        <div class="h-16 flex items-center justify-between px-6 border-b border-blue-700">
          <div class="flex items-center gap-3">
            <div class="h-8 w-8 rounded-xl bg-white text-blue-700 flex items-center justify-center font-extrabold shadow-lg font-display">Q</div>
            <p class="text-sm font-bold text-white uppercase tracking-wide font-display">Questionnaire</p>
          </div>
          <button @click="mobileMenuOpen = false" class="text-blue-200 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>

        <nav class="flex-1 px-3 py-6 space-y-1">
          <Link 
            :href="route('student.dashboard')" 
            :class="isRouteActive('student.dashboard') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            Dashboard
          </Link>
          <Link 
            :href="route('student.questionnaires')" 
            :class="isRouteActive('student.questionnaires') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            Questionnaires
          </Link>
          <Link 
            :href="route('student.results')" 
            :class="isRouteActive('student.results') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            Exam Results
          </Link>
          <Link 
            :href="route('student.profile')" 
            :class="isRouteActive('student.profile') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white'"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-xs uppercase tracking-wider font-semibold transition duration-200"
            @click="mobileMenuOpen = false"
          >
            My Profile
          </Link>
        </nav>
      </aside>
    </transition>

    <!-- Main Content Area -->
    <main class="flex-1 overflow-y-auto">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <slot></slot>
      </div>
    </main>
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
  if (path.includes('/questionnaires')) return 'Assigned Questionnaires'
  if (path.includes('/results')) return 'Exam Results'
  if (path.includes('/profile')) return 'My Profile'
  return 'Student Portal'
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
