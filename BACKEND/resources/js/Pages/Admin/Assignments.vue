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
              <Link :href="route('admin.assignments')" class="px-3 py-2 rounded-md text-sm font-medium bg-green-100 text-green-700">Assignments</Link>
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
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8 mb-8">
          <h2 class="text-2xl font-semibold text-slate-900">Assignment management</h2>
          <p class="mt-2 text-slate-600">Assign questionnaires to students, set due dates, and keep control over required assessments.</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.1fr_1.4fr]">
          <section class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8">
            <h3 class="text-lg font-semibold text-slate-900">Assign a questionnaire</h3>
            <form @submit.prevent="createAssignment" class="space-y-5 mt-6">
              <div>
                <label class="block text-sm font-medium text-slate-700">Student</label>
                <select v-model="assignmentForm.user_id" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-green-500 focus:outline-none">
                  <option value="" disabled>Select a student</option>
                  <option v-for="student in students" :key="student.id" :value="student.id">{{ student.first_name }} {{ student.last_name }} — {{ student.email }}</option>
                </select>
                <p v-if="assignmentForm.errors.user_id" class="mt-1 text-sm text-rose-600">{{ assignmentForm.errors.user_id }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700">Questionnaire</label>
                <select v-model="assignmentForm.questionnaire_id" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-green-500 focus:outline-none">
                  <option value="" disabled>Select a questionnaire</option>
                  <option v-for="questionnaire in questionnaires" :key="questionnaire.id" :value="questionnaire.id">{{ questionnaire.title }}</option>
                </select>
                <p v-if="assignmentForm.errors.questionnaire_id" class="mt-1 text-sm text-rose-600">{{ assignmentForm.errors.questionnaire_id }}</p>
              </div>

              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label class="block text-sm font-medium text-slate-700">Due date</label>
                  <input type="date" v-model="assignmentForm.due_date" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-green-500 focus:outline-none" />
                </div>
                <div class="flex items-end gap-3">
                  <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" v-model="assignmentForm.is_mandatory" class="h-4 w-4 rounded border-slate-300 text-green-600 focus:ring-green-500" />
                    Mandatory
                  </label>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700">Notes</label>
                <textarea v-model="assignmentForm.notes" rows="4" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-green-500 focus:outline-none"></textarea>
                <p v-if="assignmentForm.errors.notes" class="mt-1 text-sm text-rose-600">{{ assignmentForm.errors.notes }}</p>
              </div>

              <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-green-700 disabled:opacity-50" :disabled="assignmentForm.processing">
                  {{ assignmentForm.processing ? 'Assigning...' : 'Assign questionnaire' }}
                </button>
              </div>
            </form>
          </section>

          <section class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8">
            <div class="flex items-center justify-between gap-4">
              <div>
                <h3 class="text-lg font-semibold text-slate-900">Active assignments</h3>
                <p class="mt-2 text-sm text-slate-500">View current student assignments and revoke them when needed.</p>
              </div>
              <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-700">{{ assignments.length }} assigned</span>
            </div>

            <div class="mt-6 grid gap-4">
              <div v-for="assignment in assignments" :key="assignment.id" class="rounded-xl border border-slate-200 bg-slate-50 p-4 flex items-center justify-between">
                <div>
                  <p class="text-sm text-slate-500">{{ assignment.student_name }}</p>
                  <p class="text-lg font-semibold text-slate-900">{{ assignment.questionnaire_title }}</p>
                  <p class="text-sm text-slate-500 mt-1">Assigned by <span class="font-medium text-slate-700">{{ assignment.assigned_by }}</span> • {{ formatDate(assignment.assigned_at) }}</p>
                </div>
                <div class="text-right flex flex-col items-end gap-2">
                  <p class="text-sm text-slate-500">Due: <span class="font-medium text-slate-700">{{ formatDate(assignment.due_date) || 'No due date' }}</span></p>
                  <p>
                    <span :class="assignment.is_mandatory ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700'" class="inline-flex rounded-full px-2 py-1 text-xs font-semibold">
                      {{ assignment.is_mandatory ? 'Required' : 'Optional' }}
                    </span>
                  </p>
                  <div class="mt-2">
                    <button @click="revokeAssignment(assignment.id)" class="inline-flex rounded-lg bg-rose-600 px-3 py-2 text-white hover:bg-rose-700">Revoke</button>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Link, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
  students: Array,
  questionnaires: Array,
  assignments: Array,
})

const assignmentForm = useForm({
  user_id: props.students?.[0]?.id || '',
  questionnaire_id: props.questionnaires?.[0]?.id || '',
  due_date: '',
  is_mandatory: false,
  notes: '',
})

const createAssignment = () => {
  assignmentForm.post(route('admin.assignments.store'), {
    preserveScroll: true,
    onSuccess: () => {
      assignmentForm.reset('user_id', 'questionnaire_id', 'due_date', 'is_mandatory', 'notes')
      router.reload()
    },
  })
}

const revokeAssignment = (assignmentId) => {
  if (!confirm('Revoke this assignment?')) {
    return
  }

  router.post(route('admin.assignments.revoke', assignmentId), {}, {
    preserveScroll: true,
    onSuccess: () => router.reload(),
  })
}

const formatDate = (value) => {
  if (!value) return null
  return new Date(value).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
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
