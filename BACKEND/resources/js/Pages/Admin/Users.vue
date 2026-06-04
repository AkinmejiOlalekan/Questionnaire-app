<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <div class="flex items-center gap-10">
            <h1 class="text-xl font-bold text-gray-800">Admin Panel</h1>
            <div class="hidden md:flex items-center space-x-3">
              <Link :href="route('admin.dashboard')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Dashboard</Link>
              <Link :href="route('admin.users')" class="px-3 py-2 rounded-md text-sm font-medium bg-indigo-100 text-indigo-700">User Management</Link>
              <Link :href="route('admin.assignments')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Assignments</Link>
              <Link :href="route('admin.settings')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Settings</Link>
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
        <div class="grid gap-6 lg:grid-cols-[1.2fr_1fr] items-start">
          <div class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8">
              <h2 class="text-2xl font-semibold text-slate-900">User Management</h2>
              <p class="mt-2 text-slate-600">Create, update, and manage roles for administrators, examiners, and students.</p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8">
              <h3 class="text-lg font-semibold text-slate-900">Create new user</h3>
              <p class="mt-2 text-sm text-slate-500">Add users with a role and a secure onboarding password.</p>
              <form @submit.prevent="createUser" class="space-y-5 mt-6">
                <div class="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label class="block text-sm font-medium text-slate-700">First name</label>
                    <input type="text" v-model="newUserForm.first_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                    <p v-if="newUserForm.errors.first_name" class="mt-1 text-sm text-rose-600">{{ newUserForm.errors.first_name }}</p>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-slate-700">Last name</label>
                    <input type="text" v-model="newUserForm.last_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                    <p v-if="newUserForm.errors.last_name" class="mt-1 text-sm text-rose-600">{{ newUserForm.errors.last_name }}</p>
                  </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label class="block text-sm font-medium text-slate-700">Username</label>
                    <input type="text" v-model="newUserForm.username" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                    <p v-if="newUserForm.errors.username" class="mt-1 text-sm text-rose-600">{{ newUserForm.errors.username }}</p>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-slate-700">Email address</label>
                    <input type="email" v-model="newUserForm.email" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                    <p v-if="newUserForm.errors.email" class="mt-1 text-sm text-rose-600">{{ newUserForm.errors.email }}</p>
                  </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label class="block text-sm font-medium text-slate-700">Role</label>
                    <select v-model="newUserForm.role_id" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none">
                      <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
                    </select>
                    <p v-if="newUserForm.errors.role_id" class="mt-1 text-sm text-rose-600">{{ newUserForm.errors.role_id }}</p>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-slate-700">Initial password</label>
                    <input type="text" v-model="newUserForm.password" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                    <p class="mt-1 text-sm text-slate-500">Default password for onboarding. Users can update it later.</p>
                  </div>
                </div>

                <div class="flex items-center gap-4">
                  <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" v-model="newUserForm.is_active" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                    Active account
                  </label>
                  <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 disabled:opacity-50" :disabled="newUserForm.processing">
                    {{ newUserForm.processing ? 'Creating...' : 'Create User' }}
                  </button>
                </div>
              </form>
            </div>
          </div>

          <div class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8">
              <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <h3 class="text-lg font-semibold text-slate-900">All users</h3>
                  <p class="mt-1 text-sm text-slate-500">Review every user, status, and role in the system.</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-sm text-slate-700">{{ users.length }} accounts</span>
              </div>

              <div class="mt-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                  <thead class="bg-slate-50">
                    <tr>
                      <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Name</th>
                      <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Role</th>
                      <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                      <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Email</th>
                      <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Actions</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-200 bg-white">
                    <tr v-for="item in users" :key="item.id" class="hover:bg-slate-50">
                      <td class="px-4 py-4 text-sm text-slate-700">{{ item.first_name }} {{ item.last_name }}</td>
                      <td class="px-4 py-4 text-sm text-slate-600 capitalize">{{ item.role }}</td>
                      <td class="px-4 py-4 text-sm">
                        <span :class="item.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'" class="inline-flex rounded-full px-2 py-1 text-xs font-semibold">
                          {{ item.is_active ? 'Active' : 'Inactive' }}
                        </span>
                      </td>
                      <td class="px-4 py-4 text-sm text-slate-500">{{ item.email }}</td>
                      <td class="px-4 py-4 text-sm text-slate-600 space-x-2">
                        <button @click="openEditModal(item)" class="inline-flex rounded-lg bg-indigo-600 px-3 py-2 text-white hover:bg-indigo-700">Edit</button>
                        <button @click="toggleStatus(item)" class="inline-flex rounded-lg bg-slate-200 px-3 py-2 text-slate-700 hover:bg-slate-300">
                          {{ item.is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                        <button @click="deleteUser(item)" class="inline-flex rounded-lg bg-rose-600 px-3 py-2 text-white hover:bg-rose-700">Remove</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="editModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 px-4 py-8" @click.self="closeEditModal">
      <div class="w-full max-w-2xl rounded-3xl bg-white shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
          <div>
            <h3 class="text-xl font-semibold text-slate-900">Edit user</h3>
            <p class="mt-1 text-sm text-slate-500">Adjust role, email, username, and account status.</p>
          </div>
          <button @click="closeEditModal" class="text-sm font-semibold text-slate-500 hover:text-slate-900">Close</button>
        </div>
        <div class="p-6">
          <form @submit.prevent="updateUser" class="space-y-5">
            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-sm font-medium text-slate-700">First name</label>
                <input type="text" v-model="editUserForm.first_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Last name</label>
                <input type="text" v-model="editUserForm.last_name" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
              </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-sm font-medium text-slate-700">Username</label>
                <input type="text" v-model="editUserForm.username" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" v-model="editUserForm.email" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
              </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-sm font-medium text-slate-700">Role</label>
                <select v-model="editUserForm.role_id" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none">
                  <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
                </select>
              </div>
              <div class="flex items-center gap-2 mt-6">
                <input type="checkbox" v-model="editUserForm.is_active" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                <label class="text-sm text-slate-700">Active account</label>
              </div>
            </div>

            <div class="flex justify-end gap-3">
              <button type="button" @click="closeEditModal" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cancel</button>
              <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50" :disabled="editUserForm.processing">
                {{ editUserForm.processing ? 'Updating...' : 'Save changes' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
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
