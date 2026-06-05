<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <div class="flex items-center gap-10">
            <h1 class="text-xl font-bold text-gray-800">Examiner Panel</h1>
            <div class="hidden md:flex items-center space-x-3">
              <Link :href="route('examiner.dashboard')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Dashboard</Link>
              <Link :href="route('examiner.questionnaires')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Questionnaires</Link>
              <Link :href="route('examiner.questions')" class="px-3 py-2 rounded-md text-sm font-medium bg-green-100 text-green-700">Question Bank</Link>
              <Link :href="route('examiner.grading')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Grading Queue</Link>
              <Link :href="route('examiner.reports')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Reports</Link>
            </div>
          </div>
          <div class="flex items-center gap-4">
            <div class="text-right">
              <p class="text-sm font-medium text-gray-900">{{ user.first_name }} {{ user.last_name }}</p>
              <p class="text-xs text-gray-500">Examiner</p>
            </div>
            <button @click="logout" class="px-4 py-2 rounded-md bg-red-600 text-white text-sm font-semibold hover:bg-red-700">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <div v-if="success" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
        {{ success }}
      </div>
      <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8 mb-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
          <div>
            <h2 class="text-2xl font-semibold text-slate-900">Question bank</h2>
            <p class="mt-2 text-slate-600">Browse and manage questions available for your questionnaires.</p>
          </div>
          <div class="flex flex-wrap gap-3">
            <Link :href="route('examiner.questionnaires.create')" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">New Questionnaire</Link>
            <Link :href="route('examiner.questions.import')" class="inline-flex items-center justify-center rounded-2xl bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">Import Questions</Link>
          </div>
        </div>
      </div>

      <div class="grid gap-6">
        <div v-if="questions.length === 0" class="rounded-3xl border border-slate-200 bg-slate-50 shadow-sm p-8 text-center text-slate-500">
          No questions available yet. Import questions or create new ones to start building questionnaires.
        </div>

        <div v-else class="grid gap-6 lg:grid-cols-2">
          <div v-for="question in questions" :key="question.id" class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6">
            <div class="flex items-start justify-between gap-4">
              <div>
                <h3 class="text-lg font-semibold text-slate-900">Question #{{ question.id }}</h3>
                <p class="mt-2 text-sm text-slate-500">{{ question.type.replace('_', ' ') }}</p>
              </div>
              <span :class="question.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'" class="rounded-full px-3 py-1 text-xs font-semibold uppercase">
                {{ question.is_active ? 'Active' : 'Inactive' }}
              </span>
            </div>
            <p class="mt-4 text-slate-700">{{ question.text }}</p>
            <div class="mt-4 text-sm text-slate-500">
              <p>Points: {{ question.points || 1 }}</p>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
  questions: Array,
  success: String,
})

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => router.visit('/'),
  })
}
</script>