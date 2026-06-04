<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <div class="flex items-center gap-10">
            <h1 class="text-xl font-bold text-gray-800">Admin Panel</h1>
            <div class="hidden md:flex items-center space-x-3">
              <Link :href="route('admin.dashboard')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Dashboard</Link>
              <Link :href="route('admin.users')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">User Management</Link>
              <Link :href="route('admin.assignments')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Assignments</Link>
              <Link :href="route('admin.settings')" class="px-3 py-2 rounded-md text-sm font-medium bg-purple-100 text-purple-700">Settings</Link>
            </div>
          </div>
          <div class="flex items-center gap-4">
            <div class="text-right">
              <p class="text-sm font-medium text-gray-900">{{ user.first_name }} {{ user.last_name }}</p>
              <p class="text-xs text-gray-500">Administrator</p>
            </div>
            <button @click="logout" class="px-4 py-2 rounded-md bg-red-600 text-white text-sm font-semibold hover:bg-red-700">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <div class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8 mb-8">
          <h2 class="text-2xl font-semibold text-slate-900">System settings</h2>
          <p class="mt-2 text-slate-600">Configure application behavior, view system health, and keep the questionnaire platform running reliably.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3 mb-8">
          <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6">
            <h3 class="text-sm uppercase tracking-[0.2em] text-slate-400">Application</h3>
            <p class="mt-4 text-lg font-semibold text-slate-900">{{ appName }}</p>
            <p class="mt-1 text-sm text-slate-500">Environment: {{ appEnv }}</p>
            <p class="mt-1 text-sm text-slate-500">Laravel {{ laravelVersion }}</p>
            <p class="mt-1 text-sm text-slate-500">PHP {{ phpVersion }}</p>
          </div>

          <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6">
            <h3 class="text-sm uppercase tracking-[0.2em] text-slate-400">System health</h3>
            <div class="mt-5 space-y-4">
              <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Users</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ stats.total_users }}</p>
              </div>
              <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Assignments</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ stats.active_assignments }}</p>
              </div>
              <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Questionnaires</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ stats.total_questionnaires }}</p>
              </div>
            </div>
          </div>

          <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6">
            <div class="flex items-center justify-between gap-4">
              <div>
                <h3 class="text-sm uppercase tracking-[0.2em] text-slate-400">Role overview</h3>
                <p class="mt-4 text-slate-600">{{ roles.length }} roles defined in the system.</p>
              </div>
            </div>
            <div class="mt-5 space-y-3">
              <div v-for="role in roles" :key="role.id" class="rounded-2xl bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-900">{{ role.name }}</p>
                <p class="mt-1 text-xs text-slate-500">Permissions: {{ role.permission_count }}</p>
              </div>
            </div>
          </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
          <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8">
            <div class="flex items-center justify-between gap-4">
              <div>
                <h3 class="text-lg font-semibold text-slate-900">Quick actions</h3>
                <p class="mt-2 text-sm text-slate-500">Useful system operations for administrators.</p>
              </div>
            </div>
            <div class="mt-6 space-y-4">
              <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-sm font-medium text-slate-700">Clear caches</p>
                <p class="mt-2 text-sm text-slate-500">Refresh configuration, route, and view caches after updates.</p>
                <button @click="clearCache" class="mt-4 inline-flex items-center justify-center rounded-2xl bg-purple-600 px-5 py-3 text-sm font-semibold text-white hover:bg-purple-700 disabled:opacity-50" :disabled="settingsForm.processing">
                  {{ settingsForm.processing ? 'Clearing...' : 'Clear cache' }}
                </button>
              </div>
              <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-sm font-medium text-slate-700">Refresh dashboard</p>
                <p class="mt-2 text-sm text-slate-500">Reload administration data to make sure values are current.</p>
                <button @click="refreshPage" class="mt-4 inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">
                  Refresh data
                </button>
              </div>
            </div>
          </div>

          <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8">
            <h3 class="text-lg font-semibold text-slate-900">Platform guidance</h3>
            <p class="mt-4 text-slate-600">This page helps keep your questionnaire platform reliable and standardized. Use the navigation links to manage users, assignments, and system configuration seamlessly.</p>
            <div class="mt-6 grid gap-4">
              <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-900">Standard admin workflow</p>
                <p class="mt-2 text-sm text-slate-600">Create accounts, assign questionnaires, and verify system health from one place.</p>
              </div>
              <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-900">Assignment controls</p>
                <p class="mt-2 text-sm text-slate-600">Use the Assignments section to control mandatory and scheduled assessments.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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
