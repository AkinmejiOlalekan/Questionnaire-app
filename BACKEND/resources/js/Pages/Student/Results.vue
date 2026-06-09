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
                <button 
                  v-if="attempt.results_published"
                  @click="openReviewModal(attempt)" 
                  class="text-xs font-bold font-display text-blue-600 hover:text-blue-800 hover:underline text-left focus:outline-none transition duration-150"
                >
                  {{ attempt.questionnaire_title }}
                </button>
                <div v-else class="text-xs font-bold text-slate-900 font-display">{{ attempt.questionnaire_title }}</div>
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

    <!-- Submission Success Modal -->
    <transition name="fade">
      <div v-if="showSuccessModal" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="showSuccessModal = false">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl max-w-md w-full overflow-hidden transform transition-all duration-300 scale-100">
          <div class="p-8 text-center">
            <!-- Sleek Premium Success Icon Animation Wrapper -->
            <div class="h-20 w-20 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-100/80 flex items-center justify-center mx-auto mb-6 shadow-sm shadow-emerald-500/10">
              <svg class="w-10 h-10 animate-bounce" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            
            <h3 class="text-xl font-bold text-slate-900 font-display tracking-tight mb-2">Assessment Submitted!</h3>
            <p class="text-slate-500 text-xs md:text-sm leading-relaxed font-medium mb-6">
              You have successfully submitted your answers. Your performance has been logged and you can view your results below.
            </p>

            <div class="flex justify-center border-t border-slate-100 pt-6">
              <button 
                @click="showSuccessModal = false" 
                class="w-full sm:w-auto rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3.5 text-xs shadow-md shadow-blue-500/10 hover:shadow-blue-500/20 transition duration-150 uppercase tracking-wider"
              >
                View Results
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- Detailed Results Review Modal -->
    <transition name="fade">
      <div v-if="showReviewModal && selectedAttempt" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="closeReviewModal">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl max-w-2xl w-full flex flex-col max-h-[85vh] overflow-hidden transform transition-all duration-300 scale-100">
          
          <!-- Modal Header -->
          <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
              <h3 class="text-base font-bold text-slate-900 font-display truncate max-w-[400px] sm:max-w-md" :title="selectedAttempt.questionnaire_title">
                Review: {{ selectedAttempt.questionnaire_title }}
              </h3>
              <p class="text-slate-500 text-[10px] font-semibold uppercase mt-0.5 tracking-wider">
                Score: {{ selectedAttempt.score }}% &bull; {{ formatDate(selectedAttempt.completed_at) }}
              </p>
            </div>
            <button @click="closeReviewModal" class="h-8 w-8 rounded-full hover:bg-slate-200/60 flex items-center justify-center text-slate-400 hover:text-slate-600 transition">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>

          <!-- Modal Body (Scrollable) -->
          <div class="p-6 overflow-y-auto space-y-6 flex-1 bg-slate-50/20">
            <div 
              v-for="(question, index) in selectedAttempt.questions_review" 
              :key="question.id" 
              class="bg-white border rounded-2xl p-5 shadow-sm space-y-4 transition duration-200"
              :class="question.is_correct ? 'border-emerald-100/90' : 'border-rose-100/90'"
            >
              <!-- Card Header -->
              <div class="flex items-start justify-between gap-4">
                <div>
                  <span class="text-[9px] font-extrabold uppercase tracking-widest text-slate-400 font-display">
                    Question {{ index + 1 }}
                  </span>
                  <div class="flex items-center gap-1.5 mt-0.5">
                    <span 
                      v-if="question.is_correct" 
                      class="inline-flex items-center gap-0.5 px-2 py-0.5 text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-md uppercase tracking-wider"
                    >
                      ✓ Correct
                    </span>
                    <span 
                      v-else 
                      class="inline-flex items-center gap-0.5 px-2 py-0.5 text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-100 rounded-md uppercase tracking-wider"
                    >
                      ✗ Missed
                    </span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase bg-slate-50 border border-slate-200/30 px-2 py-0.5 rounded-md tracking-wider">
                      {{ question.type.replace('_', ' ') }}
                    </span>
                  </div>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-slate-600 font-display flex-shrink-0">
                  {{ question.points_earned }} / {{ question.points }} Pt
                </span>
              </div>

              <!-- Question Text -->
              <h4 class="text-sm font-bold text-slate-800 leading-relaxed">{{ question.text }}</h4>

              <!-- Single Choice / Multiple Choice Options -->
              <div v-if="question.type === 'single_choice' || question.type === 'multiple_choice'" class="grid gap-2 pt-2 border-t border-slate-100">
                <div 
                  v-for="option in question.options" 
                  :key="option.id" 
                  class="flex items-center gap-3 p-3 rounded-xl border text-xs transition font-semibold"
                  :class="[
                    option.is_correct 
                      ? 'bg-emerald-50/40 border-emerald-200/60 text-emerald-800' 
                      : (question.selected_options.includes(option.id) 
                        ? 'bg-rose-50/45 border-rose-200/60 text-rose-800' 
                        : 'bg-slate-50/30 border-slate-100 text-slate-600')
                  ]"
                >
                  <!-- Radio / Checkbox mock -->
                  <div class="h-4 w-4 rounded-md border flex items-center justify-center flex-shrink-0" 
                    :class="[
                      option.is_correct 
                        ? 'border-emerald-400 bg-emerald-100 text-emerald-800' 
                        : (question.selected_options.includes(option.id) 
                          ? 'border-rose-400 bg-rose-100 text-rose-800' 
                          : 'border-slate-300 bg-white')
                    ]"
                  >
                    <svg v-if="option.is_correct" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <svg v-else-if="question.selected_options.includes(option.id)" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                  </div>
                  
                  <span class="flex-1">{{ option.text }}</span>

                  <!-- Status badges -->
                  <div class="flex gap-1">
                    <span 
                      v-if="question.selected_options.includes(option.id)" 
                      class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-100 tracking-wider flex-shrink-0"
                    >
                      Your Choice
                    </span>
                    <span 
                      v-if="option.is_correct" 
                      class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-200 tracking-wider flex-shrink-0"
                    >
                      Correct
                    </span>
                  </div>
                </div>
              </div>

              <!-- Free Text Response -->
              <div v-else-if="question.type === 'free_text'" class="grid gap-4 pt-2 border-t border-slate-100 sm:grid-cols-2">
                <!-- Student's response -->
                <div class="bg-slate-50/60 border border-slate-100 rounded-xl p-3.5">
                  <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Your Response</p>
                  <p class="text-xs font-semibold text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ question.text_response || 'No response submitted.' }}
                  </p>
                </div>

                <!-- Reference answer -->
                <div class="bg-emerald-50/25 border border-emerald-100/50 rounded-xl p-3.5">
                  <p class="text-[9px] font-bold text-emerald-600/80 uppercase tracking-wider mb-1.5">Correct / Reference Answer</p>
                  <p class="text-xs font-semibold text-emerald-800 leading-relaxed whitespace-pre-line">
                    {{ question.reference_answer || 'No reference answer provided.' }}
                  </p>
                </div>
              </div>

            </div>
          </div>

          <!-- Modal Footer -->
          <div class="p-6 border-t border-slate-100 bg-slate-50/50 flex justify-end">
            <button 
              @click="closeReviewModal" 
              class="w-full sm:w-auto rounded-2xl bg-slate-800 hover:bg-slate-900 text-white font-bold px-8 py-3.5 text-xs shadow-md shadow-slate-900/10 transition uppercase tracking-wider"
            >
              Close Review
            </button>
          </div>

        </div>
      </div>
    </transition>
  </StudentLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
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

const page = usePage()
const showSuccessModal = ref(false)
const showReviewModal = ref(false)
const selectedAttempt = ref(null)

onMounted(() => {
  const flash = page.props.flash || page.props.value?.flash
  const successMsg = flash?.success
  if (successMsg && (successMsg.toLowerCase().includes('submitted successfully') || successMsg.toLowerCase().includes('attempt completed') || successMsg.toLowerCase().includes('test submitted'))) {
    showSuccessModal.value = true
  }
})

const openReviewModal = (attempt) => {
  selectedAttempt.value = attempt
  showReviewModal.value = true
}

const closeReviewModal = () => {
  showReviewModal.value = false
  selectedAttempt.value = null
}

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleString(undefined, {
    dateStyle: 'medium',
    timeStyle: 'short'
  })
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.25s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
