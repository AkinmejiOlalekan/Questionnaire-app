<template>
  <ExaminerLayout :user="user">
    <!-- Header Hero block -->
    <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-8 text-white shadow-lg shadow-slate-950/15 mb-8 border border-slate-900">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
          <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">Performance Reports</h2>
          <p class="text-slate-400 text-xs md:text-sm font-medium leading-relaxed max-w-xl">
            Analyze questionnaire completion rates, passing thresholds, and detailed student performance outcomes.
          </p>
        </div>
        <div class="flex flex-wrap gap-3 flex-shrink-0">
          <Link :href="route('examiner.questionnaires')" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-3.5 text-xs shadow-sm shadow-blue-500/10 transition uppercase tracking-wider">
            View Questionnaires
          </Link>
        </div>
      </div>
    </div>

    <!-- Empty state -->
    <div v-if="!reports || Object.keys(reports).length === 0" class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center shadow-sm">
      <div class="h-14 w-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
        </svg>
      </div>
      <h4 class="text-slate-900 font-bold font-display">No Reports Found</h4>
      <p class="text-slate-400 text-xs mt-1 max-w-sm mx-auto font-medium">No completed attempts have been submitted by students yet. Reports will populate automatically upon completion.</p>
    </div>

    <!-- Reports Grid -->
    <div v-else class="grid gap-8 lg:grid-cols-2">
      <div v-for="(attempts, questionnaireId) in reports" :key="questionnaireId" class="rounded-3xl border border-slate-200/80 bg-white shadow-sm hover:shadow-md transition-all duration-300 p-6 flex flex-col justify-between">
        <div>
          <!-- Questionnaire Info Header -->
          <div class="flex items-start justify-between gap-4 pb-5 border-b border-slate-100">
            <div>
              <span class="inline-flex rounded-full bg-blue-50 text-blue-700 border border-blue-100/30 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider mb-2">
                Questionnaire ID #{{ questionnaireId }}
              </span>
              <h3 class="text-base font-bold text-slate-900 font-display leading-snug">{{ attempts[0].questionnaire.title }}</h3>
              <p class="mt-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ attempts.length }} completed attempt{{ attempts.length === 1 ? '' : 's' }}</p>
            </div>
          </div>

          <!-- Main Metrics Summary -->
          <div class="grid grid-cols-2 gap-4 mt-6">
            <div class="rounded-2xl bg-slate-50/70 border border-slate-100 p-4">
              <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Average Score</p>
              <div class="flex items-baseline gap-1 mt-2">
                <p class="text-2xl font-extrabold text-slate-800 font-display">{{ averageScore(attempts) }}</p>
                <p class="text-xs font-bold text-slate-400">%</p>
              </div>
            </div>
            
            <div class="rounded-2xl bg-slate-50/70 border border-slate-100 p-4">
              <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Passing Rate</p>
              <div class="flex items-baseline gap-1 mt-2">
                <p class="text-2xl font-extrabold text-blue-600 font-display">{{ passingRate(attempts) }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Submissions List -->
        <div class="mt-6 pt-5 border-t border-slate-100">
          <h4 class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-3.5">Recent Submissions</h4>
          <ul class="space-y-2.5">
            <li v-for="attempt in attempts.slice(0, 3)" :key="attempt.id" class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50/50 border border-slate-100 hover:bg-slate-50 transition duration-150">
              <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-xl bg-blue-50 text-blue-600 border border-blue-100/30 flex items-center justify-center font-bold text-xs uppercase shadow-inner">
                  {{ attempt.user.first_name.charAt(0) }}{{ attempt.user.last_name.charAt(0) }}
                </div>
                <div>
                  <p class="text-xs font-bold text-slate-800 font-display">{{ attempt.user.first_name }} {{ attempt.user.last_name }}</p>
                  <p class="text-[9px] font-bold text-slate-400 uppercase mt-0.5">Attempt #{{ attempt.attempt_number || 1 }}</p>
                </div>
              </div>
              <div class="flex items-center gap-2.5">
                <span class="text-xs font-extrabold text-slate-800 font-display">{{ formatScore(attempt.total_score) }}%</span>
                <span :class="attempt.passed ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100'" class="px-2 py-0.5 text-[8px] font-extrabold uppercase rounded-full border tracking-wide">
                  {{ attempt.passed ? 'Passed' : 'Failed' }}
                </span>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </ExaminerLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import ExaminerLayout from '@/Components/ExaminerLayout.vue'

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
</script>