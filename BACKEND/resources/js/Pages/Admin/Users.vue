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
            <Link :href="route('admin.users')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-extrabold bg-red-50 text-red-600 border border-red-100/30 transition duration-150">User Management</Link>
            <Link :href="route('admin.assignments')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-bold text-slate-600 hover:text-red-600 hover:bg-red-50/40 transition duration-150">Assignments</Link>
            <Link :href="route('admin.settings')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-bold text-slate-600 hover:text-red-600 hover:bg-red-50/40 transition duration-150">Settings</Link>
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

    <!-- Success Toast Alert -->
    <div v-if="successMessage" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
      <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3.5 text-xs font-bold text-emerald-800 shadow-sm flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        {{ successMessage }}
      </div>
    </div>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Hero Banner -->
      <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-red-600 to-pink-600 p-8 text-white shadow-xl shadow-red-900/10 mb-8 border border-red-500/20">
        <!-- Glow spots -->
        <div class="absolute right-0 top-0 -translate-x-12 -translate-y-12 w-[35rem] h-[35rem] rounded-full bg-gradient-to-br from-white/10 to-transparent blur-3xl pointer-events-none"></div>
        
        <div class="relative max-w-2xl">
          <span class="inline-flex rounded-full bg-white/20 border border-white/30 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-red-100 mb-4 backdrop-blur-sm font-display">
            System Accounts
          </span>
          <h2 class="text-3xl font-extrabold tracking-tight font-display mb-3">
            User Management 👥
          </h2>
          <p class="text-red-100 text-xs md:text-sm max-w-lg leading-relaxed font-medium">
            Create, update, and manage accounts and access authorization for administrators, examiners, and students.
          </p>
        </div>
      </div>

      <div class="grid gap-8 lg:grid-cols-[1.1fr_1.4fr] items-start">
        <!-- Create User Card -->
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-6">
          <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Onboard New Account</h3>
            <p class="text-slate-500 text-xs font-semibold">Add users with designated roles and initial onboarding credentials.</p>
          </div>

          <form @submit.prevent="createUser" class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">First name</label>
                <input type="text" v-model="newUserForm.first_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150" />
                <p v-if="newUserForm.errors.first_name" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ newUserForm.errors.first_name }}</p>
              </div>
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Last name</label>
                <input type="text" v-model="newUserForm.last_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150" />
                <p v-if="newUserForm.errors.last_name" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ newUserForm.errors.last_name }}</p>
              </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Username</label>
                <input type="text" v-model="newUserForm.username" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150" />
                <p v-if="newUserForm.errors.username" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ newUserForm.errors.username }}</p>
              </div>
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Email address</label>
                <input type="email" v-model="newUserForm.email" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150" />
                <p v-if="newUserForm.errors.email" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ newUserForm.errors.email }}</p>
              </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Role Assignment</label>
                <select v-model="newUserForm.role_id" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:outline-none transition duration-150 font-display font-semibold uppercase tracking-wider">
                  <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
                </select>
                <p v-if="newUserForm.errors.role_id" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ newUserForm.errors.role_id }}</p>
              </div>
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Initial Password</label>
                <input type="text" v-model="newUserForm.password" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150" />
                <p class="mt-1.5 text-[10px] font-semibold text-slate-400 leading-relaxed">Default onboarding credential. Users will update it later.</p>
              </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100 mt-2">
              <label class="inline-flex items-center gap-2.5 text-xs font-bold text-slate-700 cursor-pointer select-none">
                <input type="checkbox" v-model="newUserForm.is_active" class="h-4.5 w-4.5 rounded border-slate-300 text-red-600 focus:ring-red-100 focus:ring-4 transition duration-150 cursor-pointer" />
                Active Account Status
              </label>
              
              <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-red-600 to-pink-650 hover:from-red-700 hover:to-pink-700 text-white font-bold px-6 py-3.5 text-xs shadow-md shadow-red-500/10 transition disabled:opacity-50 uppercase tracking-wider" :disabled="newUserForm.processing">
                {{ newUserForm.processing ? 'Creating...' : 'Create Account' }}
              </button>
            </div>
          </form>
        </div>

        <!-- All Users Table -->
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-6">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">User Directory</h3>
              <p class="text-slate-500 text-xs font-semibold">Review every registered user status, role, and authentication logs.</p>
            </div>
            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-600 border border-slate-200">{{ users.length }} accounts</span>
          </div>

          <div class="overflow-hidden border border-slate-200/85 rounded-2xl shadow-inner bg-slate-50/30">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                  <tr>
                    <th class="px-5 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">User Name</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Role</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Status</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Email</th>
                    <th class="px-5 py-3 text-right text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-150 bg-white">
                  <tr v-for="item in users" :key="item.id" class="hover:bg-slate-50/50 transition">
                    <td class="px-5 py-4 text-xs font-bold text-slate-800 font-display whitespace-nowrap">{{ item.first_name }} {{ item.last_name }}</td>
                    <td class="px-5 py-4 text-xs font-bold whitespace-nowrap">
                      <span :class="getRoleBadgeClass(item.role)" class="px-2.5 py-0.5 rounded-full border uppercase text-[8px] font-extrabold tracking-wider">
                        {{ item.role }}
                      </span>
                    </td>
                    <td class="px-5 py-4 text-xs font-bold whitespace-nowrap">
                      <span :class="item.is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-150' : 'bg-rose-50 text-rose-700 border-rose-150'" class="inline-flex rounded-full border px-2.5 py-0.5 text-[8px] font-extrabold uppercase tracking-wide">
                        {{ item.is_active ? 'Active' : 'Inactive' }}
                      </span>
                    </td>
                    <td class="px-5 py-4 text-xs font-semibold text-slate-500 whitespace-nowrap">{{ item.email }}</td>
                    <td class="px-5 py-4 text-xs font-bold text-right space-x-1.5 whitespace-nowrap">
                      <button @click="openEditModal(item)" class="inline-flex items-center justify-center rounded-xl border border-red-200/50 bg-red-50 text-red-600 hover:bg-red-100/60 px-3 py-1.5 transition">Edit</button>
                      <button @click="toggleStatus(item)" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 px-3 py-1.5 transition">
                        {{ item.is_active ? 'Suspend' : 'Activate' }}
                      </button>
                      <button @click="deleteUser(item)" class="inline-flex items-center justify-center rounded-xl border border-rose-200/50 bg-rose-50 text-rose-600 hover:bg-rose-100/60 px-3 py-1.5 transition">Remove</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Edit User Modal -->
    <transition name="fade">
      <div v-if="editModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm px-4 py-8" @click.self="closeEditModal">
        <div class="w-full max-w-2xl rounded-3xl bg-white shadow-2xl border border-slate-200/80 overflow-hidden hover:scale-[1.005] transition-all duration-300">
          <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
            <div>
              <h3 class="text-base font-bold text-slate-900 font-display">Edit System User</h3>
              <p class="mt-1 text-xs font-semibold text-slate-400">Modify email, credentials, assigned role permissions, and status.</p>
            </div>
            <button @click="closeEditModal" class="text-slate-400 hover:text-slate-900 transition">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          <div class="p-6">
            <form @submit.prevent="updateUser" class="space-y-4">
              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">First name</label>
                  <input type="text" v-model="editUserForm.first_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150" />
                </div>
                <div>
                  <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Last name</label>
                  <input type="text" v-model="editUserForm.last_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150" />
                </div>
              </div>

              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Username</label>
                  <input type="text" v-model="editUserForm.username" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150" />
                </div>
                <div>
                  <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Email Address</label>
                  <input type="email" v-model="editUserForm.email" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150" />
                </div>
              </div>

              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Role Permissions</label>
                  <select v-model="editUserForm.role_id" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-950 focus:border-red-500 focus:outline-none transition duration-150 font-display font-semibold uppercase tracking-wider">
                    <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
                  </select>
                </div>
                <div class="flex items-center gap-2.5 mt-6 cursor-pointer select-none">
                  <input type="checkbox" v-model="editUserForm.is_active" class="h-4.5 w-4.5 rounded border-slate-300 text-red-600 focus:ring-red-100 focus:ring-4 transition duration-150 cursor-pointer" />
                  <label class="text-xs font-bold text-slate-700 cursor-pointer">Active Account status</label>
                </div>
              </div>

              <div class="flex justify-end gap-3 pt-4 border-t border-slate-100 mt-4">
                <button type="button" @click="closeEditModal" class="rounded-2xl border border-slate-200 px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-600 hover:bg-slate-100 transition duration-150">Cancel</button>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-red-600 to-pink-650 hover:from-red-700 hover:to-pink-700 text-white font-bold px-6 py-3.5 text-xs shadow-md transition disabled:opacity-50 uppercase tracking-wider" :disabled="editUserForm.processing">
                  {{ editUserForm.processing ? 'Updating...' : 'Save changes' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { Link, useForm, usePage, router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
  users: Array,
  roles: Array,
})

const page = usePage()
const successMessage = computed(() => page.props.value?.flash?.success || null)

const newUserForm = useForm({
  first_name: '',
  last_name: '',
  username: '',
  email: '',
  role_id: props.roles?.[0]?.id || '',
  is_active: true,
  password: 'Password123!',
})

const editModalOpen = ref(false)
const editUserForm = useForm({
  id: null,
  first_name: '',
  last_name: '',
  username: '',
  email: '',
  role_id: props.roles?.[0]?.id || '',
  is_active: false,
})

const getRoleBadgeClass = (role) => {
  const slug = role.toLowerCase()
  if (slug === 'administrator') return 'bg-red-50 text-red-700 border-red-150'
  if (slug === 'examiner') return 'bg-purple-50 text-purple-700 border-purple-150'
  return 'bg-blue-50 text-blue-700 border-blue-150'
}

const openEditModal = (selectedUser) => {
  editUserForm.reset()
  editUserForm.id = selectedUser.id
  editUserForm.first_name = selectedUser.first_name
  editUserForm.last_name = selectedUser.last_name
  editUserForm.username = selectedUser.username
  editUserForm.email = selectedUser.email
  const role = props.roles.find((role) => role.name.toLowerCase() === selectedUser.role.toLowerCase())
  editUserForm.role_id = role?.id || props.roles?.[0]?.id || ''
  editUserForm.is_active = selectedUser.is_active
  editModalOpen.value = true
}

const closeEditModal = () => {
  editModalOpen.value = false
}

const createUser = () => {
  newUserForm.post(route('admin.users.store'), {
    preserveScroll: true,
    onSuccess: () => {
      newUserForm.reset('first_name', 'last_name', 'username', 'email', 'role_id', 'is_active', 'password')
      router.reload()
    },
  })
}

const updateUser = () => {
  editUserForm.post(route('admin.users.update', editUserForm.id), {
    preserveScroll: true,
    onSuccess: () => {
      editModalOpen.value = false
      router.reload()
    },
  })
}

const toggleStatus = (item) => {
  router.post(route('admin.users.toggle_status', item.id), {}, {
    preserveScroll: true,
    onSuccess: () => router.reload(),
  })
}

const deleteUser = (item) => {
  if (!confirm(`Remove ${item.first_name} ${item.last_name} from the system?`)) {
    return
  }

  router.post(route('admin.users.delete', item.id), {}, {
    preserveScroll: true,
    onSuccess: () => router.reload(),
  })
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => {
      router.visit('/')
    },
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
</style>
