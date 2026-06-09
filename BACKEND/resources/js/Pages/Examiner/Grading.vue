<template>
  <ExaminerLayout :user="user">
    <!-- Header Hero block -->
    <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-8 text-white shadow-lg shadow-slate-950/15 mb-8 border border-slate-900">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative max-w-xl">
        <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">Grading Queue</h2>
        <p class="text-slate-400 text-xs md:text-sm font-medium leading-relaxed">
          Review candidate responses, input manual points for essay text inputs, and release grade outcomes.
        </p>
      </div>
    </div>

    <!-- Main Content Area -->
    <div class="grid gap-6 lg:grid-cols-3 items-start">
      <!-- Left sidebar: List of pending items -->
      <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-4">
        <div>
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Pending Submissions</h3>
          <p class="text-slate-500 text-xs font-semibold">Select a candidate submission to grade.</p>
        </div>

        <div v-if="pendingGrading.length === 0" class="text-center p-6 bg-slate-50 rounded-2xl text-xs font-semibold text-slate-400 uppercase tracking-wider">
          Queue is empty
        </div>

        <div v-else class="space-y-2.5 max-h-[500px] overflow-y-auto pr-1">
          <button 
            v-for="attempt in pendingGrading" 
            :key="attempt.id" 
            @click="selectAttempt(attempt)" 
            :class="selectedAttempt && selectedAttempt.id === attempt.id ? 'bg-blue-50/50 border-blue-600/60 ring-1 ring-blue-500/10 text-blue-900' : 'border-slate-200/80 bg-slate-50/50 text-slate-700 hover:bg-slate-50'" 
            class="w-full border rounded-2xl px-4 py-3 text-left transition duration-200 flex flex-col gap-1 focus:outline-none"
          >
            <p class="text-xs font-bold font-display">{{ attempt.user.first_name }} {{ attempt.user.last_name }}</p>
            <p class="text-[10px] font-semibold text-slate-500 leading-snug truncate w-full">{{ attempt.questionnaire.title }}</p>
          </button>
        </div>
      </div>

      <!-- Right Panel: Grading review interface -->
      <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm">
        <div v-if="!selectedAttempt" class="text-center py-20">
          <div class="h-12 w-12 rounded-2xl bg-blue-50/80 text-blue-600 border border-blue-100/50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
          </div>
          <h4 class="text-slate-900 font-bold font-display uppercase tracking-wider text-xs">No Attempt Selected</h4>
          <p class="text-slate-400 text-xs mt-1 font-medium max-w-xs mx-auto">Choose a candidate from the left list queue to grade their questionnaire answers.</p>
        </div>

        <div v-else class="space-y-6">
          <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between border-b border-slate-100 pb-5">
            <div>
              <span class="text-[9px] font-bold text-blue-600 uppercase tracking-widest font-display">Evaluation Panel</span>
              <h3 class="text-base font-bold text-slate-950 font-display mt-0.5">{{ selectedAttempt.questionnaire.title }}</h3>
            </div>
            <div class="rounded-2xl bg-blue-50/50 border border-blue-100/50 px-4.5 py-2 text-[10px] font-bold text-blue-900 font-display flex-shrink-0">
              Attempt #{{ selectedAttempt.attempt_number }} • {{ formatDateTime(selectedAttempt.completed_at) }}
            </div>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/30 p-4">
              <p class="text-[9px] uppercase font-bold tracking-wider text-slate-400">Candidate Student</p>
              <p class="mt-1.5 text-xs font-bold text-slate-800 font-display">{{ selectedAttempt.user.first_name }} {{ selectedAttempt.user.last_name }}</p>
              <p class="text-[10px] text-slate-400 font-semibold mt-0.5">{{ selectedAttempt.user.email }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/30 p-4">
              <p class="text-[9px] uppercase font-bold tracking-wider text-slate-400">Auto Score Outcome</p>
              <p class="mt-1.5 text-xs font-bold text-slate-800 font-display">{{ formatScore(selectedAttempt.auto_score) }}%</p>
              <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Max Possible: {{ formatScore(selectedAttempt.max_possible_score) }} Points</p>
            </div>
          </div>

          <form @submit.prevent="submitGrade" class="space-y-6 border-t border-slate-100 pt-6">
            <div v-if="selectedAttempt.free_text_questions && selectedAttempt.free_text_questions.length > 0" class="space-y-6">
              <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display">Essay Questions Grading</h4>
              
              <div v-for="question in selectedAttempt.free_text_questions" :key="question.id" class="p-5 border border-slate-200/80 rounded-2xl bg-slate-50/30 space-y-3">
                <div class="flex justify-between items-start gap-4">
                  <span class="text-xs font-bold text-slate-900 leading-snug">{{ question.text }}</span>
                  <span class="text-[10px] font-extrabold text-slate-500 uppercase whitespace-nowrap bg-white border border-slate-200 px-2 py-0.5 rounded-full">
                    Max: {{ question.points }} Pts
                  </span>
                </div>
                
                <div class="bg-white border border-slate-100 rounded-xl p-3.5 text-xs text-slate-600 font-medium italic shadow-inner whitespace-pre-wrap leading-relaxed">
                  {{ question.student_response }}
                </div>
                
                <div class="flex items-center gap-3">
                  <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Award Score:</label>
                  <input 
                    type="number" 
                    min="0" 
                    :max="question.points" 
                    step="0.1" 
                    v-model.number="gradeForm.question_scores[question.id]" 
                    class="rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-1.5 text-xs text-slate-900 w-24 focus:border-blue-500 focus:outline-none transition duration-150" 
                  />
                </div>
              </div>
            </div>

            <div v-else>
              <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Manual Score Awarded</label>
              <input type="number" min="0" step="0.1" v-model.number="gradeForm.manual_score" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            </div>

            <div>
              <label class="flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" v-model="gradeForm.results_published" class="h-4.5 w-4.5 text-blue-600 rounded border-slate-300 focus:ring-blue-500" />
                <span class="text-xs font-semibold text-slate-700">Release & Publish Results Instantly</span>
              </label>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center pt-4 border-t border-slate-100">
              <p class="text-xs text-slate-400 leading-relaxed font-medium max-w-sm">Saving details releases manual scores immediately. Check publish trigger to open outcomes to candidate dashboard views.</p>
              <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3.5 text-xs shadow-sm shadow-blue-500/10 transition disabled:opacity-50 tracking-wider uppercase" :disabled="gradeForm.processing">
                {{ gradeForm.processing ? 'Saving...' : 'Submit Evaluation' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </ExaminerLayout>
</template>

<script setup>
import { ref } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import ExaminerLayout from '@/Components/ExaminerLayout.vue'

const props = defineProps({
  user: Object,
  pendingGrading: Array,
})

const selectedAttempt = ref(null)
const gradeForm = useForm({
  manual_score: 0,
  question_scores: {},
  results_published: true,
})

const selectAttempt = (attempt) => {
  selectedAttempt.value = attempt
  gradeForm.reset()
  gradeForm.manual_score = attempt.manual_score || 0
  gradeForm.results_published = true
  
  // Eagerly initialize scores object for free text questions
  const scores = {}
  if (attempt.free_text_questions) {
    attempt.free_text_questions.forEach(q => {
      scores[q.id] = 0
    })
  }
  gradeForm.question_scores = scores
}

const submitGrade = () => {
  if (!selectedAttempt.value) return
  
  if (selectedAttempt.value.free_text_questions && selectedAttempt.value.free_text_questions.length > 0) {
    let sum = 0
    selectedAttempt.value.free_text_questions.forEach(q => {
      sum += Number(gradeForm.question_scores[q.id] || 0)
    })
    gradeForm.manual_score = sum
  }

  gradeForm.post(route('examiner.grading.score', selectedAttempt.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      router.visit(route('examiner.grading'))
    },
  })
}

const formatDateTime = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleString(undefined, {
    dateStyle: 'medium',
    timeStyle: 'short'
  })
}

const formatScore = (value) => {
  return value === null || value === undefined ? '-' : Number(value).toFixed(2)
}
</script>