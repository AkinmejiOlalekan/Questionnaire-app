<template>
  <StudentLayout :user="user">
    <!-- Header Hero banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 p-8 text-white shadow-lg shadow-blue-900/15 mb-8 border border-blue-600/35">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-400/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative max-w-xl">
        <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">My Results</h2>
        <p class="text-blue-100/80 text-xs md:text-sm font-medium leading-relaxed">
          Review your completed questionnaires, scores, and evaluation performance over time.
        </p>
      </div>
    </div>

    <!-- Results Table -->
    <div v-if="attempts.length === 0" class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center shadow-sm">
      <div class="h-14 w-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
      </div>
      <h4 class="text-slate-900 font-bold font-display">No Results Available</h4>
      <p class="text-slate-400 text-xs mt-1 max-w-sm mx-auto font-medium">You have not completed any questionnaires yet. Once submitted, your attempts will appear here.</p>
    </div>

    <div v-else class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
          <thead class="bg-slate-50/70">
            <tr>
              <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider font-display">Questionnaire</th>
              <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider font-display">Score</th>
              <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider font-display">Status</th>
              <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider font-display">Completed Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 bg-white">
            <tr v-for="attempt in attempts" :key="attempt.id" class="hover:bg-slate-50/50 transition duration-150">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-xs font-bold text-slate-900 font-display">{{ attempt.questionnaire_title }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center gap-3">
                  <span class="text-xs font-extrabold text-slate-800 w-10 font-display">
                    <span v-if="attempt.results_published">{{ attempt.score }}%</span>
                    <span v-else class="text-slate-400 font-bold uppercase tracking-wider">Pending</span>
                  </span>
                  <div v-if="attempt.results_published" class="w-32 bg-slate-50 rounded-full h-1.5 border border-slate-200/50 overflow-hidden hidden sm:block">
                    <div class="h-full rounded-full transition-all duration-300 animate-pulse" :class="attempt.score >= 70 ? 'bg-emerald-500' : attempt.score >= 50 ? 'bg-amber-500' : 'bg-rose-500'" :style="{ width: attempt.score + '%' }"></div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span 
                  :class="attempt.results_published ? (attempt.passed ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100') : 'bg-amber-50 text-amber-700 border-amber-100'" 
                  class="inline-flex items-center px-2.5 py-0.5 text-[9px] font-extrabold rounded-full border uppercase tracking-wider"
                >
                  {{ attempt.results_published ? (attempt.passed ? 'Passed' : 'Failed') : 'Pending Grading' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500 font-semibold">
                {{ formatDate(attempt.completed_at) }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </StudentLayout>
</template>

<script setup>
import StudentLayout from '@/Components/StudentLayout.vue'

const props = defineProps({
  user: {
    type: Object,
    required: true,
  },
  attempts: {
    type: Array,
    default: () => [],
  },
})

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleString(undefined, {
    dateStyle: 'medium',
    timeStyle: 'short'
  })
}
</script>
