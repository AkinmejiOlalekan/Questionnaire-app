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
              <Link :href="route('examiner.grading')" class="px-3 py-2 rounded-md text-sm font-medium bg-yellow-100 text-yellow-700">Grading Queue</Link>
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

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
      <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8">
        <h2 class="text-2xl font-semibold text-slate-900">Grading queue</h2>
        <p class="mt-2 text-slate-600">Review student submissions and publish scores for completed questionnaires.</p>
      </div>

      <div class="grid gap-6 lg:grid-cols-3">
        <aside class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6">
          <h3 class="text-lg font-semibold text-slate-900">Pending submissions</h3>
          <p class="mt-2 text-sm text-slate-500">Select a submission to review and grade.</p>
          <div class="mt-6 space-y-3">
            <button v-for="attempt in pendingGrading" :key="attempt.id" @click="selectAttempt(attempt)" :class="selectedAttempt && selectedAttempt.id === attempt.id ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-900'" class="w-full rounded-2xl px-4 py-3 text-left text-sm font-medium hover:bg-indigo-600 hover:text-white transition">
              <p>{{ attempt.user.first_name }} {{ attempt.user.last_name }}</p>
              <p class="text-xs text-slate-500">{{ attempt.questionnaire.title }}</p>
            </button>
          </div>
        </aside>

        <section class="lg:col-span-2 rounded-3xl border border-slate-200 bg-white shadow-sm p-8">
          <div v-if="!selectedAttempt" class="text-center py-16 text-slate-500">
            Select a submission on the left to display grading details.
          </div>

          <div v-else>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
              <div>
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Review</p>
                <h3 class="text-2xl font-semibold text-slate-900">{{ selectedAttempt.questionnaire.title }}</h3>
              </div>
              <div class="rounded-2xl bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700">
                Attempt #{{ selectedAttempt.attempt_number }} • {{ formatDateTime(selectedAttempt.completed_at) }}
              </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
              <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Student</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ selectedAttempt.user.first_name }} {{ selectedAttempt.user.last_name }}</p>
                <p class="text-sm text-slate-500">{{ selectedAttempt.user.email }}</p>
              </div>
              <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Auto score</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ formatScore(selectedAttempt.auto_score) }}</p>
                <p class="text-sm text-slate-500">Max score {{ formatScore(selectedAttempt.max_possible_score) }}</p>
              </div>
            </div>

            <form @submit.prevent="submitGrade" class="mt-8 space-y-6">
              <div>
                <label class="block text-sm font-medium text-slate-700">Manual score</label>
                <input type="number" min="0" step="0.1" v-model.number="gradeForm.manual_score" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
              </div>
              <div>
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                  <input type="checkbox" v-model="gradeForm.results_published" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                  Publish results immediately
                </label>
              </div>

              <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
                <p class="text-sm text-slate-500">Save the grade and optionally publish the results for this attempt.</p>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-yellow-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-yellow-700 disabled:opacity-50" :disabled="gradeForm.processing">
                  {{ gradeForm.processing ? 'Saving...' : 'Submit grade' }}
                </button>
              </div>
            </form>
          </div>
        </section>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { Link, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
  pendingGrading: Array,
})

const selectedAttempt = ref(null)
const gradeForm = useForm({
  manual_score: 0,
  results_published: false,
})

const selectAttempt = (attempt) => {
  selectedAttempt.value = attempt
  gradeForm.reset()
  gradeForm.manual_score = attempt.manual_score || 0
  gradeForm.results_published = attempt.results_published || false
}

const submitGrade = () => {
  if (!selectedAttempt.value) return
  gradeForm.post(route('examiner.grading.score', selectedAttempt.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      router.visit(route('examiner.grading'))
    },
  })
}

const formatDateTime = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleString()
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