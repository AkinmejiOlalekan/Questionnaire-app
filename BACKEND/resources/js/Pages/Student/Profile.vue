<template>
  <div class="min-h-screen bg-slate-50">
    <nav class="bg-white border-b border-slate-200 shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <div class="flex items-center gap-8">
            <div>
              <h1 class="text-xl font-semibold text-slate-900">Questionnaire App</h1>
              <p class="text-sm text-slate-500">Student profile management</p>
            </div>
            <div class="hidden md:flex items-center space-x-3">
              <a href="/student/dashboard" class="px-3 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-md">Dashboard</a>
              <a href="/student/questionnaires" class="px-3 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-md">Questionnaires</a>
              <a href="/student/results" class="px-3 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-md">Results</a>
            </div>
          </div>
          <div class="flex items-center gap-4">
            <div class="text-right">
              <p class="text-sm font-medium text-slate-900">{{ user.first_name }} {{ user.last_name }}</p>
              <p class="text-xs text-slate-500">{{ user.role }}</p>
            </div>
            <button @click="logout" class="px-4 py-2 rounded-md bg-red-600 text-white text-sm font-semibold hover:bg-red-700">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <div class="grid gap-8">
        <section class="space-y-6">
          <div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-600 to-slate-900 px-8 py-10 text-white">
              <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-3xl font-bold">
                  {{ user.first_name?.charAt(0) || user.username?.charAt(0) || 'S' }}{{ user.last_name?.charAt(0) || '' }}
                </div>
                <div>
                  <p class="text-sm uppercase tracking-[0.2em] text-indigo-200">Student profile</p>
                  <h2 class="mt-2 text-3xl font-semibold">{{ user.first_name || 'Student' }} {{ user.last_name || '' }}</h2>
                  <p class="mt-1 text-slate-200">Changes saved here persist to the database automatically.</p>
                </div>
              </div>
            </div>

            <div class="p-8 space-y-6">
              <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                  <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Account status</p>
                  <p :class="user?.is_active ? 'text-emerald-600' : 'text-rose-600'" class="mt-3 text-lg font-semibold">{{ user?.is_active ? 'Active' : 'Inactive' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                  <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Member since</p>
                  <p class="mt-3 text-lg font-semibold">{{ formatDate(user?.created_at) }}</p>
                </div>
              </div>

              <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Security</p>
                <button @click="openPasswordModal" class="mt-4 inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                  Change Password
                </button>
              </div>
            </div>
          </div>

          <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8">
            <div class="mb-6">
              <h3 class="text-2xl font-semibold text-slate-900">Profile management</h3>
            </div>

            <div v-if="successMessage" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900 mb-6">
              {{ successMessage }}
            </div>

            <form @submit.prevent="saveProfile" class="space-y-6">
              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label class="block text-sm font-medium text-slate-700">First name</label>
                  <input type="text" v-model="profileForm.first_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                  <p v-if="profileForm.errors.first_name" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.first_name }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700">Last name</label>
                  <input type="text" v-model="profileForm.last_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                  <p v-if="profileForm.errors.last_name" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.last_name }}</p>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700">Username</label>
                <input type="text" v-model="profileForm.username" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                <p v-if="profileForm.errors.username" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.username }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700">Email address</label>
                <input type="email" v-model="profileForm.email" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                <p v-if="profileForm.errors.email" class="mt-1 text-sm text-rose-600">{{ profileForm.errors.email }}</p>
              </div>

              <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">Update your student profile and save directly to the backend.</p>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 disabled:opacity-50" :disabled="profileForm.processing">
                  {{ profileForm.processing ? 'Saving...' : 'Save Profile' }}
                </button>
              </div>
            </form>
          </div>
        </section>

      </div>

      <div v-if="isPasswordModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 px-4 py-8" @click.self="closePasswordModal">
        <div class="w-full max-w-2xl overflow-hidden rounded-3xl bg-white shadow-2xl">
          <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
              <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Security</p>
              <h2 class="text-2xl font-semibold text-slate-900">Change password</h2>
            </div>
            <button type="button" @click="closePasswordModal" class="text-sm font-semibold text-slate-500 hover:text-slate-900">Close</button>
          </div>

          <div class="p-6">
            <form @submit.prevent="updatePassword" class="space-y-5">
              <div>
                <label class="block text-sm font-medium text-slate-700">Current password</label>
                <input type="password" v-model="passwordForm.current_password" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" autocomplete="current-password" />
                <p v-if="passwordForm.errors.current_password" class="mt-1 text-sm text-rose-600">{{ passwordForm.errors.current_password }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700">New password</label>
                <input type="password" v-model="passwordForm.new_password" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" autocomplete="new-password" />
                <p v-if="passwordForm.errors.new_password" class="mt-1 text-sm text-rose-600">{{ passwordForm.errors.new_password }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700">Confirm new password</label>
                <input type="password" v-model="passwordForm.new_password_confirmation" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" autocomplete="new-password" />
                <p v-if="passwordForm.errors.new_password_confirmation" class="mt-1 text-sm text-rose-600">{{ passwordForm.errors.new_password_confirmation }}</p>
              </div>

              <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">Use a strong password with 8+ characters for best security.</p>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 disabled:opacity-50" :disabled="passwordForm.processing">
                  {{ passwordForm.processing ? 'Updating...' : 'Update Password' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  user: {
    type: Object,
    required: true,
  },
})

const user = props.user || {}
const page = usePage()
const successMessage = computed(() => page.props.value?.flash?.success || null)

const profileForm = useForm({
  first_name: user.first_name || '',
  last_name: user.last_name || '',
  username: user.username || '',
  email: user.email || '',
})

const passwordForm = useForm({
  current_password: '',
  new_password: '',
  new_password_confirmation: '',
})

const isPasswordModalOpen = ref(false)

const openPasswordModal = () => {
  passwordForm.reset('current_password', 'new_password', 'new_password_confirmation')
  isPasswordModalOpen.value = true
}

const closePasswordModal = () => {
  isPasswordModalOpen.value = false
}

const saveProfile = () => {
  profileForm.post('/student/profile', {
    preserveScroll: true,
    onSuccess: () => {
      // persisted on server
    },
  })
}

const updatePassword = () => {
  passwordForm.post('/student/profile/password', {
    preserveScroll: true,
    onSuccess: () => {
      passwordForm.reset('current_password', 'new_password', 'new_password_confirmation')
      closePasswordModal()
    },
  })
}

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => {
      window.location.href = '/'
    },
  })
}
</script>