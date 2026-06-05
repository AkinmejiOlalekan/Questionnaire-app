<template>
  <StudentLayout :user="user">
    <!-- Header Hero Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 p-8 text-white shadow-lg shadow-blue-900/15 mb-8 border border-blue-600/35">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-400/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative max-w-xl">
        <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">My Profile</h2>
        <p class="text-blue-100/80 text-xs md:text-sm font-medium leading-relaxed">
          Manage your portal profile, personal contact details, and account credentials.
        </p>
      </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid gap-8 lg:grid-cols-[1.5fr_1fr] items-start">
      <!-- Profile settings form -->
      <div class="bg-white border border-slate-200/80 rounded-3xl shadow-sm p-8 space-y-6">
        <div>
          <h3 class="text-base font-bold text-slate-900 font-display uppercase tracking-wider">Profile Details</h3>
          <p class="text-slate-500 text-xs mt-0.5">Keep your account details up to date.</p>
        </div>

        <div v-if="successMessage" class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800">
          {{ successMessage }}
        </div>

        <form @submit.prevent="saveProfile" class="space-y-5">
          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">First Name</label>
              <input type="text" v-model="profileForm.first_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
              <p v-if="profileForm.errors.first_name" class="mt-1 text-xs font-bold text-rose-600">{{ profileForm.errors.first_name }}</p>
            </div>

            <div>
              <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Last Name</label>
              <input type="text" v-model="profileForm.last_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
              <p v-if="profileForm.errors.last_name" class="mt-1 text-xs font-bold text-rose-600">{{ profileForm.errors.last_name }}</p>
            </div>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Username</label>
            <input type="text" v-model="profileForm.username" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="profileForm.errors.username" class="mt-1 text-xs font-bold text-rose-600">{{ profileForm.errors.username }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Email Address</label>
            <input type="email" v-model="profileForm.email" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="profileForm.errors.email" class="mt-1 text-xs font-bold text-rose-600">{{ profileForm.errors.email }}</p>
          </div>

          <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-t border-slate-100 pt-5 mt-8">
            <p class="text-xs text-slate-400 leading-relaxed max-w-xs font-medium">Changes to your profile will reflect immediately across your dashboard.</p>
            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 text-xs shadow-sm shadow-blue-500/10 transition disabled:opacity-50 tracking-wider uppercase" :disabled="profileForm.processing">
              {{ profileForm.processing ? 'Saving...' : 'Save Profile' }}
            </button>
          </div>
        </form>
      </div>

      <!-- Account Metadata & Security -->
      <div class="space-y-6">
        <!-- Metadata cards -->
        <div class="bg-white border border-slate-200/80 rounded-3xl shadow-sm p-6 space-y-4">
          <div class="flex items-center gap-4 border-b border-slate-100 pb-4">
            <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center text-base font-bold font-display uppercase shadow-inner">
              {{ user.first_name?.charAt(0) || 'S' }}{{ user.last_name?.charAt(0) || '' }}
            </div>
            <div>
              <h4 class="text-sm font-bold text-slate-950 font-display">{{ user.first_name }} {{ user.last_name }}</h4>
              <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Student Profile</p>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="rounded-2xl border border-slate-200/60 bg-slate-50/50 p-4">
              <p class="text-[9px] uppercase font-bold tracking-wider text-slate-400">Account status</p>
              <p :class="user?.is_active ? 'text-emerald-600' : 'text-rose-600'" class="mt-2 text-xs font-bold font-display uppercase">{{ user?.is_active ? 'Active' : 'Inactive' }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200/60 bg-slate-50/50 p-4">
              <p class="text-[9px] uppercase font-bold tracking-wider text-slate-400">Member since</p>
              <p class="mt-2 text-xs font-bold text-slate-800 font-display">{{ formatDate(user?.created_at) }}</p>
            </div>
          </div>
        </div>

        <!-- Security change password card -->
        <div class="bg-white border border-slate-200/80 rounded-3xl shadow-sm p-6 space-y-4">
          <div>
            <h4 class="text-sm font-bold text-slate-900 font-display uppercase tracking-wider">Account Security</h4>
            <p class="text-slate-500 text-xs mt-1 leading-relaxed">Update your login credentials regularly to keep your portal secure.</p>
          </div>
          <button @click="openPasswordModal" class="w-full inline-flex items-center justify-center rounded-2xl bg-blue-700 hover:bg-blue-800 px-5 py-3 text-xs font-bold text-white transition shadow-sm uppercase tracking-wider">
            Change Password
          </button>
        </div>
      </div>
    </div>

    <!-- Password update modal -->
    <transition name="fade">
      <div v-if="isPasswordModalOpen" class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4" @click.self="closePasswordModal">
        <div class="w-full max-w-md overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-2xl">
          <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
            <div>
              <p class="text-[9px] uppercase font-bold tracking-wider text-slate-400 font-display">Update Password</p>
              <h2 class="text-base font-bold text-slate-900 font-display uppercase tracking-wide">Security Credentials</h2>
            </div>
            <button type="button" @click="closePasswordModal" class="text-xs font-bold text-slate-400 hover:text-slate-600 uppercase tracking-wider">Close</button>
          </div>

          <div class="p-6">
            <form @submit.prevent="updatePassword" class="space-y-4">
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Current Password</label>
                <input type="password" v-model="passwordForm.current_password" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition" autocomplete="current-password" />
                <p v-if="passwordForm.errors.current_password" class="mt-1 text-xs font-bold text-rose-600">{{ passwordForm.errors.current_password }}</p>
              </div>

              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">New Password</label>
                <input type="password" v-model="passwordForm.new_password" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition" autocomplete="new-password" />
                <p v-if="passwordForm.errors.new_password" class="mt-1 text-xs font-bold text-rose-600">{{ passwordForm.errors.new_password }}</p>
              </div>

              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Confirm New Password</label>
                <input type="password" v-model="passwordForm.new_password_confirmation" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition" autocomplete="new-password" />
                <p v-if="passwordForm.errors.new_password_confirmation" class="mt-1 text-xs font-bold text-rose-600">{{ passwordForm.errors.new_password_confirmation }}</p>
              </div>

              <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-t border-slate-100 pt-5 mt-6">
                <p class="text-[10px] text-slate-400 font-semibold leading-relaxed max-w-[200px]">Min. 8 characters with letters & numbers.</p>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-700 hover:bg-blue-800 px-6 py-2.5 text-xs font-bold text-white shadow-sm disabled:opacity-50 transition uppercase tracking-wider" :disabled="passwordForm.processing">
                  {{ passwordForm.processing ? 'Updating...' : 'Update Password' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </transition>
  </StudentLayout>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import StudentLayout from '@/Components/StudentLayout.vue'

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
  return new Date(date).toLocaleDateString(undefined, {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>