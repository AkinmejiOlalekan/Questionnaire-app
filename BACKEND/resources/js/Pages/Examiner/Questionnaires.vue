<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <div class="flex items-center gap-10">
            <h1 class="text-xl font-bold text-gray-800">Examiner Panel</h1>
            <div class="hidden md:flex items-center space-x-3">
              <Link :href="route('examiner.dashboard')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Dashboard</Link>
              <Link :href="route('examiner.questionnaires')" class="px-3 py-2 rounded-md text-sm font-medium bg-indigo-100 text-indigo-700">Questionnaires</Link>
              <Link :href="route('examiner.questions')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Question Bank</Link>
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
      <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8 mb-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
          <div>
            <h2 class="text-2xl font-semibold text-slate-900">Questionnaires</h2>
            <p class="mt-2 text-slate-600">Manage your questionnaires and create new assessments for your students.</p>
          </div>
          <div class="flex flex-wrap gap-3">
            <Link :href="route('examiner.questionnaires.create')" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">New Questionnaire</Link>
            <Link :href="route('examiner.questions.import')" class="inline-flex items-center justify-center rounded-2xl bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">Import Questions</Link>
          </div>
        </div>
      </div>

      <div v-if="questionnaires.length === 0" class="rounded-3xl border border-slate-200 bg-slate-50 shadow-sm p-8 text-center text-slate-500">
        No questionnaires created yet. Use the buttons above to create or import questions and build your first assessment.
      </div>

      <div v-else class="grid gap-6 lg:grid-cols-2">
        <div v-for="questionnaire in questionnaires" :key="questionnaire.id" class="rounded-3xl border border-slate-200 bg-white shadow-lg p-6 hover:shadow-2xl transition-shadow">
          <div class="flex items-start justify-between gap-4">
            <div>
              <h3 class="text-xl font-semibold text-slate-900">{{ questionnaire.title }}</h3>
              <p class="mt-2 text-sm text-slate-500">{{ questionnaire.description || 'No description provided.' }}</p>
              <div class="mt-3 flex items-center gap-3">
                <span :class="questionnaire.status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700'" class="rounded-full px-3 py-1 text-xs font-semibold uppercase">
                  {{ questionnaire.status || 'draft' }}
                </span>
                <span class="text-sm text-slate-400">{{ questionnaire.questions_count }} questions</span>
                <span class="text-sm text-slate-400">•</span>
                <span class="text-sm text-slate-400">{{ questionnaire.time_limit_minutes || 0 }} min</span>
              </div>
            </div>
            <div class="text-right">
              <div class="flex flex-col items-end gap-2">
                <a :href="`/examiner/questionnaires/${questionnaire.id}`" class="inline-flex items-center gap-2 rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Open</a>
                <a :href="`/examiner/questionnaires/${questionnaire.id}/edit`" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1 text-sm font-medium text-slate-700 hover:bg-slate-50">Edit</a>
              </div>
            </div>
          </div>

          <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl bg-slate-50 p-4">
              <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Questions</p>
              <p class="mt-2 text-lg font-semibold text-slate-900">{{ questionnaire.questions_count }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4">
              <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Time limit</p>
              <p class="mt-2 text-lg font-semibold text-slate-900">{{ questionnaire.time_limit_minutes || 0 }} min</p>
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
  questionnaires: Array,
})

const editQuestionnaire = (id) => {
  router.visit(`/examiner/questionnaires/${id}`)
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => router.visit('/'),
  })
}
</script>