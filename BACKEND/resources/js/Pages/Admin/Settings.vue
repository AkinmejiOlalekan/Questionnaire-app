<template>
  <div class="min-h-screen bg-slate-50 font-sans antialiased text-slate-800">
    <!-- Navigation -->
    <nav class="bg-white border-b border-slate-200/80 sticky top-0 z-30 h-16 flex items-center">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex justify-between items-center">
        <div class="flex items-center gap-10">
          <h1 class="text-lg font-bold text-slate-900 font-display uppercase tracking-wider flex items-center gap-2">
            <span class="h-8 w-8 rounded-xl bg-gradient-to-br from-red-500 to-pink-500 flex items-center justify-center text-white text-sm font-extrabold shadow-md">A</span>
            Admin Panel
          </h1>
          <div class="hidden md:flex items-center space-x-2">
            <Link :href="route('admin.dashboard')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-bold text-slate-600 hover:text-red-600 hover:bg-red-50/40 transition duration-150">Dashboard</Link>
            <Link :href="route('admin.users')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-bold text-slate-600 hover:text-red-600 hover:bg-red-50/40 transition duration-150">User Management</Link>
            <Link :href="route('admin.assignments')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-bold text-slate-600 hover:text-red-600 hover:bg-red-50/40 transition duration-150">Assignments</Link>
            <Link :href="route('admin.settings')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-extrabold bg-red-50 text-red-600 border border-red-100/30 transition duration-150">Settings</Link>
          </div>
        </div>
        <div class="flex items-center gap-4">
          <div class="text-right hidden sm:block">
            <p class="text-xs font-bold text-slate-800 font-display">{{ user.first_name }} {{ user.last_name }}</p>
            <p class="text-[9px] font-bold text-red-500 uppercase tracking-widest mt-0.5">Administrator</p>
          </div>
          <button @click="logout" class="px-3.5 py-2 rounded-xl border border-red-200/60 bg-red-50 text-red-600 hover:bg-red-100/60 text-xs font-bold uppercase tracking-wider transition duration-150">Logout</button>
        </div>
      </div>
    </nav>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Hero Banner -->
      <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-red-600 to-pink-600 p-8 text-white shadow-xl shadow-red-900/10 mb-8 border border-red-500/20">
        <!-- Glow spots -->
        <div class="absolute right-0 top-0 -translate-x-12 -translate-y-12 w-[35rem] h-[35rem] rounded-full bg-gradient-to-br from-white/10 to-transparent blur-3xl pointer-events-none"></div>
        
        <div class="relative max-w-2xl">
          <span class="inline-flex rounded-full bg-white/20 border border-white/30 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-red-100 mb-4 backdrop-blur-sm font-display">
            System Operations
          </span>
          <h2 class="text-3xl font-extrabold tracking-tight font-display mb-3">
            System Settings ⚙️
          </h2>
          <p class="text-red-100 text-xs md:text-sm max-w-lg leading-relaxed font-medium">
            Configure application runtime behavior, monitor environment parameters, clear system caches, and review user role metrics.
          </p>
        </div>
      </div>

      <!-- Settings Cards Grid -->
      <div class="grid gap-6 lg:grid-cols-3 mb-8">
        <!-- Application Meta Spec Card -->
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-6 flex flex-col justify-between">
          <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-4">Application Environment</h3>
            <div class="space-y-3.5">
              <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50/50 border border-slate-100">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">App Title</span>
                <span class="text-xs font-bold text-slate-800 font-display">{{ appName }}</span>
              </div>
              <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50/50 border border-slate-100">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Run Env</span>
                <span class="text-xs font-bold text-slate-800 uppercase tracking-wide font-display">{{ appEnv }}</span>
              </div>
              <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50/50 border border-slate-100">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Laravel Release</span>
                <span class="text-xs font-bold text-slate-800 font-display">v{{ laravelVersion }}</span>
              </div>
              <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50/50 border border-slate-100">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">PHP Version</span>
                <span class="text-xs font-bold text-slate-800 font-display">v{{ phpVersion }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- System Health Stats Card -->
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-6">
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display">System Statistics</h3>
          <div class="space-y-3">
            <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50/80 border border-slate-100">
              <div>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Active Users</p>
                <p class="text-lg font-extrabold text-slate-850 font-display mt-0.5">{{ stats.total_users }}</p>
              </div>
              <div class="h-8 w-8 bg-blue-50 text-blue-600 rounded-xl border border-blue-100/50 flex items-center justify-center shadow-inner">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
              </div>
            </div>
            
            <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50/80 border border-slate-100">
              <div>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Total Dispatches</p>
                <p class="text-lg font-extrabold text-slate-850 font-display mt-0.5">{{ stats.active_assignments }}</p>
              </div>
              <div class="h-8 w-8 bg-emerald-50 text-emerald-600 rounded-xl border border-emerald-100/50 flex items-center justify-center shadow-inner">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
              </div>
            </div>

            <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50/80 border border-slate-100">
              <div>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Quizzes Created</p>
                <p class="text-lg font-extrabold text-slate-850 font-display mt-0.5">{{ stats.total_questionnaires }}</p>
              </div>
              <div class="h-8 w-8 bg-amber-50 text-amber-600 rounded-xl border border-amber-100/50 flex items-center justify-center shadow-inner">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- Role Overview Card -->
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-6">
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display">System Access Roles</h3>
          <div class="space-y-3 overflow-y-auto max-h-[14.5rem] pr-1">
            <div v-for="role in roles" :key="role.id" class="p-3.5 rounded-2xl bg-slate-50/50 border border-slate-100 hover:bg-slate-50 transition flex items-center justify-between">
              <div>
                <h4 class="text-xs font-bold text-slate-800 font-display capitalize">{{ role.name }}</h4>
                <p class="text-[9px] font-semibold text-slate-400 uppercase tracking-wider mt-0.5">Permissions count: {{ role.permission_count }}</p>
              </div>
              <span class="h-2 w-2 rounded-full" :class="role.slug === 'administrator' ? 'bg-red-500' : role.slug === 'examiner' ? 'bg-purple-500' : 'bg-blue-500'"></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Operations Grid -->
      <div class="grid gap-6 lg:grid-cols-2">
        <!-- Quick Cache actions -->
        <section class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
          <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Administrative Utilities</h3>
            <p class="text-slate-500 text-xs font-semibold">Perform system maintenance tasks and application diagnostic commands.</p>
          </div>

          <div class="space-y-4">
            <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50 hover:bg-slate-50 transition duration-150 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <h4 class="text-xs font-bold text-slate-800 font-display">Flush System Caches</h4>
                <p class="text-[10px] font-semibold text-slate-400 leading-relaxed mt-0.5 max-w-xs">Clears cached configuration files, application routes, and view files.</p>
              </div>
              <button @click="clearCache" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-red-600 to-pink-650 hover:from-red-700 hover:to-pink-700 text-white font-bold px-5 py-3 text-xs shadow-md shadow-red-500/10 transition disabled:opacity-50 uppercase tracking-wider flex-shrink-0" :disabled="settingsForm.processing">
                {{ settingsForm.processing ? 'Clearing...' : 'Clear cache' }}
              </button>
            </div>
            
            <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50 hover:bg-slate-50 transition duration-150 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <h4 class="text-xs font-bold text-slate-800 font-display">Refresh Dashboard Metrics</h4>
                <p class="text-[10px] font-semibold text-slate-400 leading-relaxed mt-0.5 max-w-xs font-sans">Forcibly reloads administrative logs, database counts, and specs.</p>
              </div>
              <button @click="refreshPage" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 hover:bg-slate-850 text-white font-bold px-5 py-3 text-xs shadow-md transition uppercase tracking-wider flex-shrink-0">
                Refresh Metrics
              </button>
            </div>
          </div>
        </section>

        <!-- Platform Guidance card -->
        <section class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
          <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Administrative Guidelines</h3>
            <p class="text-slate-500 text-xs font-semibold">Standard operating procedures for managing the assessment system.</p>
          </div>
          
          <div class="grid gap-4 text-xs">
            <div class="p-4 rounded-2xl bg-slate-50/50 border border-slate-100">
              <h4 class="font-bold text-slate-800 font-display">Standard Account Actions</h4>
              <p class="text-slate-500 text-[10px] font-medium leading-relaxed mt-1">Use the User Management tab to suspend accounts, re-verify registration parameters, or alter system permissions.</p>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50/50 border border-slate-100">
              <h4 class="font-bold text-slate-800 font-display">Dispatch Control Policies</h4>
              <p class="text-slate-500 text-[10px] font-medium leading-relaxed mt-1">Mandate student assessments by checking the required attempt box. Optional surveys can remain open-ended.</p>
            </div>
          </div>
        </section>
      </div>
    </main>
  </div>
</template>

<script setup>
import { useForm, router } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
  stats: Object,
  appName: String,
  appEnv: String,
  phpVersion: String,
  laravelVersion: String,
  roles: Array,
})

const settingsForm = useForm({})

const clearCache = () => {
  settingsForm.post(route('admin.settings.cache_clear'), {
    preserveScroll: true,
    onSuccess: () => {
      router.reload()
    },
  })
}

const refreshPage = () => {
  router.reload()
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => {
      router.visit('/')
    },
  })
}
</script>
