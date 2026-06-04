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
              <Link :href="route('examiner.questions')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Question Bank</Link>
              <Link :href="route('examiner.grading')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Grading Queue</Link>
              <Link :href="route('examiner.reports')" class="px-3 py-2 rounded-md text-sm font-medium bg-purple-100 text-purple-700">Reports</Link>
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
      <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8 mb-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
          <div>
            <h2 class="text-2xl font-semibold text-slate-900">Reports</h2>
            <p class="mt-2 text-slate-600">Analyze questionnaire performance and completion metrics across your students.</p>
          </div>
          <Link :href="route('examiner.questionnaires')" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Back to questionnaires</Link>
        </div>
      </div>

      <div class="grid gap-6 lg:grid-cols-2">
        <div v-for="(attempts, questionnaireId) in reports" :key="questionnaireId" class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6">
          <div class="flex items-start justify-between gap-4">
            <div>
              <h3 class="text-xl font-semibold text-slate-900">{{ attempts[0].questionnaire.title }}</h3>
              <p class="mt-2 text-sm text-slate-500">{{ attempts.length }} completed attempt(s)</p>
            </div>
            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase text-slate-700">Report</span>
          </div>

          <div class="mt-6 space-y-4">
            <div class="rounded-2xl bg-slate-50 p-4">
              <p class="text-sm text-slate-500">Average score</p>
              <p class="mt-2 text-2xl font-semibold text-slate-900">{{ averageScore(attempts) }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4">
              <p class="text-sm text-slate-500">Passing rate</p>
              <p class="mt-2 text-2xl font-semibold text-slate-900">{{ passingRate(attempts) }}</p>
            </div>
          </div>

          <div class="mt-6 border-t border-slate-200 pt-4">
            <h4 class="text-sm uppercase tracking-[0.2em] text-slate-400">Recent submissions</h4>
            <ul class="mt-4 space-y-3">
              <li v-for="attempt in attempts.slice(0, 3)" :key="attempt.id" class="rounded-2xl bg-white p-4 shadow-sm">
                <p class="text-sm font-medium text-slate-900">{{ attempt.user.first_name }} {{ attempt.user.last_name }}</p>
                <p class="text-sm text-slate-500">Score: {{ formatScore(attempt.total_score) }}</p>
              </li>
            </ul>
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
  reports: Object,
})

const averageScore = (attempts) => {
  if (!attempts.length) return '0'
  const total = attempts.reduce((sum, item) => sum + Number(item.total_score || 0), 0)
  return (total / attempts.length).toFixed(2)
}

const passingRate = (attempts) => {
  if (!attempts.length) return '0%'
  const passed = attempts.filter((item) => item.passed).length
  return `${Math.round((passed / attempts.length) * 100)}%`
}

const formatScore = (value) => {
  return value === null || value === undefined ? '-' : Number(value).toFixed(2)
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => router.visit('/'),
  })
}
</script>