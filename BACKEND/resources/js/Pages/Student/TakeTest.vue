<template>
  <div class="min-h-screen bg-slate-50 relative pb-28 font-sans antialiased text-slate-800">
    <!-- Camera Activation Overlay -->
    <div v-if="!cameraActive" class="fixed inset-0 bg-slate-950 z-50 flex items-center justify-center p-6 text-center">
      <div class="max-w-md w-full bg-white rounded-3xl p-8 shadow-2xl border border-slate-200 flex flex-col items-center">
        <div class="h-16 w-16 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center mb-6">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
          </svg>
        </div>
        <h2 class="text-xl font-bold text-slate-900 mb-2">Camera Access Required</h2>
        <p class="text-slate-500 text-sm mb-6 leading-relaxed font-medium">
          To ensure assessment integrity, this questionnaire requires active camera monitoring. You must enable your camera and grant permission to start the test.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 w-full justify-center">
          <button @click="exitAssessment" class="rounded-xl border border-slate-200 px-6 py-3 text-xs font-bold text-slate-700 hover:bg-slate-50 transition uppercase tracking-wider">
            Exit Assessment
          </button>
          <button @click="startCamera" class="rounded-xl bg-blue-600 hover:bg-blue-700 px-8 py-3 text-xs font-bold text-white shadow-md shadow-blue-500/10 transition uppercase tracking-wider">
            Enable Camera & Start
          </button>
        </div>
      </div>
    </div>

    <!-- Premium Biro Blue Sticky Header -->
    <header class="sticky top-0 bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 text-white border-b border-blue-600/30 z-30 shadow-md">
      <div class="max-w-7xl mx-auto px-6 py-3.5 flex justify-between items-center gap-4">
        <div>
          <span class="text-[9px] font-bold text-blue-200 uppercase tracking-widest font-display">Active Assessment</span>
          <h1 class="text-sm font-bold text-white font-display leading-tight truncate max-w-[200px] sm:max-w-md" :title="questionnaireTitle">{{ questionnaireTitle }}</h1>
        </div>
        <div class="flex items-center space-x-3 flex-shrink-0">
          <Timer v-if="cameraActive" :seconds="timeLimitSeconds" @timeout="handleTimeout" />
          <button @click="saveProgress" class="rounded-xl border border-white/20 bg-white/10 text-white font-bold px-4 py-2.5 text-xs hover:bg-white/20 transition duration-150 uppercase tracking-wider">
            Save
          </button>
        </div>
      </div>
      <!-- Progress Bar indicator -->
      <div class="w-full bg-blue-950/30 h-1 overflow-hidden relative">
        <div class="bg-gradient-to-r from-cyan-400 to-emerald-400 h-full transition-all duration-300" :style="{ width: ((currentQuestionIndex + 1) / questions.length) * 100 + '%' }"></div>
      </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-3xl mx-auto px-6 py-12">
      <!-- Status toast -->
      <div v-if="saveStatus" class="mb-4">
        <div 
          :class="isSaveError ? 'border-rose-100 bg-rose-50 text-rose-800' : 'border-blue-100 bg-blue-50/60 text-blue-800'"
          class="rounded-2xl border backdrop-blur-sm px-4 py-3 text-xs font-bold shadow-sm"
        >
          {{ saveStatus }}
        </div>
      </div>

      <!-- Question Card Section -->
      <div v-if="currentQuestion" class="transition-all duration-300">
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-xl shadow-slate-950/5">
          <QuestionCard
            :question="currentQuestion"
            :question-number="currentQuestionIndex + 1"
            :total-questions="questions.length"
            :response="responses[currentQuestion.id]"
            @update-response="updateResponse"
          />
        </div>
        
        <!-- Navigation Buttons -->
        <div class="flex justify-between items-center mt-8">
          <button
            v-if="currentQuestionIndex > 0"
            @click="previousQuestion"
            class="rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold px-5 py-3.5 text-xs shadow-sm transition duration-150 uppercase tracking-wider"
          >
            ← Previous
          </button>
          <div v-else></div>

          <button
            v-if="currentQuestionIndex < questions.length - 1"
            @click="nextQuestion"
            class="rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3.5 text-xs shadow-sm shadow-blue-500/10 transition duration-150 uppercase tracking-wider"
          >
            Next Question →
          </button>
          <button
            v-else
            @click="submitTest"
            class="rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-8 py-3.5 text-xs shadow-md shadow-emerald-500/10 transition duration-150 uppercase tracking-wider"
          >
            Submit Assessment
          </button>
        </div>
      </div>
    </main>

    <!-- Proctor Camera Overlay (Sleek Circular Floating Widget) -->
    <div class="fixed bottom-6 right-6 z-40 bg-white/90 backdrop-blur-md p-2 rounded-full shadow-2xl border border-slate-200/80 flex flex-col items-center transition-all duration-300 hover:scale-[1.03]">
      <div class="relative w-32 h-32 rounded-full overflow-hidden bg-slate-950 border-2 border-blue-500 shadow-inner flex items-center justify-center">
        <video ref="webcam" autoplay playsinline muted class="w-full h-full object-cover rounded-full transform -scale-x-100"></video>
        <div v-if="!cameraActive" class="absolute inset-0 flex flex-col items-center justify-center text-center p-3 bg-slate-950/95 text-slate-400 text-[9px] leading-tight">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-rose-500 mb-1 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
          </svg>
          <span class="font-bold text-white">Camera Offline</span>
          <span class="mt-0.5 opacity-80">Allow access to continue</span>
        </div>
      </div>
      <div class="flex items-center space-x-1.5 mt-2 bg-blue-500/10 px-3 py-1 rounded-full border border-blue-500/20">
        <span class="relative flex h-1.5 w-1.5">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-rose-500"></span>
        </span>
        <span class="text-[8px] font-extrabold text-blue-700 tracking-wider uppercase">Proctor Active</span>
      </div>
    </div>

    <!-- Confirm Submission Modal -->
    <transition name="fade">
      <div v-if="showSubmitModal" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="showSubmitModal = false">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-md w-full overflow-hidden">
          <div class="p-6">
            <div class="h-12 w-12 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100/50 flex items-center justify-center mb-4">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="text-base font-bold text-slate-900 font-display uppercase tracking-wider">Finish Assessment</h3>
            <p class="text-slate-500 text-xs mt-2 leading-relaxed font-medium">
              Are you sure you want to submit? You have answered <strong class="text-slate-950 font-bold">{{ answeredCount }}</strong> out of <strong class="text-slate-950 font-bold">{{ questions.length }}</strong> questions.
            </p>
            <div v-if="unansweredCount > 0" class="mt-3.5 p-3 rounded-2xl bg-rose-50 border border-rose-100 text-xs text-rose-800 font-bold flex items-center gap-2">
              <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
              </svg>
              <span>Caution: You have {{ unansweredCount }} unanswered question(s).</span>
            </div>

            <div class="flex gap-3 justify-end mt-6 border-t border-slate-100 pt-4">
              <button @click="showSubmitModal = false" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition uppercase tracking-wider">
                Cancel
              </button>
              <button @click="confirmSubmit" class="rounded-xl bg-blue-600 hover:bg-blue-700 px-6 py-2.5 text-xs font-bold text-white shadow-sm shadow-blue-500/10 transition uppercase tracking-wider">
                Yes, Submit
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { router } from '@inertiajs/vue3'
import Timer from '@/Components/Timer.vue'
import QuestionCard from '@/Components/QuestionCard.vue'

const props = defineProps({
  attempt: Object,
  questionnaire: Object,
  user: Object,
  time_remaining_seconds: Number
})

const urlParams = new URLSearchParams(window.location.search)
const tabId = urlParams.get('tab') || sessionStorage.getItem('tab_id') || ''

const questions = ref(props.questionnaire.questions || [])
const responses = ref({})
const currentQuestionIndex = ref(0)
const showSubmitModal = ref(false)
const timeLimitSeconds = ref(props.time_remaining_seconds ?? props.questionnaire.time_limit_minutes * 60)
const questionnaireTitle = ref(props.questionnaire.title)
const autoSaveTimer = ref(null)
const saveStatus = ref('')
const saveStatusTimer = ref(null)
const isSaveError = ref(false)
const submitting = ref(false)
const submitError = ref('')

const webcam = ref(null)
const cameraActive = ref(false)
const stream = ref(null)
const wasAutoSubmitted = ref(false)
const debounceTimer = ref(null)

const currentQuestion = computed(() => questions.value[currentQuestionIndex.value])

const answeredCount = computed(() => 
  Object.keys(responses.value).filter(key => {
    const response = responses.value[key]
    return response && (response.text_response || response.selected_options?.length > 0)
  }).length
)

const unansweredCount = computed(() => questions.value.length - answeredCount.value)

const updateResponse = (questionId, data) => {
  responses.value[questionId] = {
    ...responses.value[questionId],
    ...data
  }
  
  // Auto-save on response update (debounced)
  if (debounceTimer.value) clearTimeout(debounceTimer.value)
  debounceTimer.value = setTimeout(() => saveProgress(), 2000)
}

const saveProgress = async () => {
  if (wasAutoSubmitted.value) return
  const token = document.querySelector('meta[name="csrf-token"]')?.content || ''
  try {
    const response = await fetch(`/student/attempts/${props.attempt.id}/save-progress?tab=${tabId}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': token,
      },
      credentials: 'same-origin',
      body: JSON.stringify({
        responses: responses.value,
        current_question_index: currentQuestionIndex.value,
      }),
    })

    const data = await response.json()
    if (!response.ok) {
      throw new Error(data.error || data.message || 'Failed to save progress.')
    }

    if (data.questions) {
      questions.value = data.questions
      if (currentQuestionIndex.value >= questions.value.length) {
        currentQuestionIndex.value = Math.max(0, questions.value.length - 1)
      }
    }
    if (typeof data.time_remaining_seconds === 'number') {
      timeLimitSeconds.value = data.time_remaining_seconds
    }
    if (data.title) {
      questionnaireTitle.value = data.title
    }

    saveStatus.value = ''
    isSaveError.value = false
  } catch (error) {
    isSaveError.value = true
    saveStatus.value = error.message || 'Failed to save progress.'
    if (saveStatusTimer.value) clearTimeout(saveStatusTimer.value)
    saveStatusTimer.value = setTimeout(() => {
      saveStatus.value = ''
      isSaveError.value = false
    }, 3500)
  }
}

const nextQuestion = () => {
  if (currentQuestionIndex.value < questions.value.length - 1) {
    currentQuestionIndex.value++
  }
}

const previousQuestion = () => {
  if (currentQuestionIndex.value > 0) {
    currentQuestionIndex.value--
  }
}

const handleTimeout = () => {
  alert('Time is up! Your test will be submitted automatically.')
  confirmSubmit()
}

const submitTest = () => {
  showSubmitModal.value = true
}

const confirmSubmit = () => {
  submitting.value = true
  submitError.value = ''
  removeAntiCheatListeners()

  router.post(`/student/attempts/${props.attempt.id}/complete`, {}, {
    onSuccess: () => {
      router.visit('/student/results')
    },
    onError: (errors) => {
      console.error('Failed to submit test:', errors)
      submitError.value = errors?.message || 'Failed to submit test. Please try again.'
      addAntiCheatListeners()
    },
    onFinish: () => {
      submitting.value = false
    }
  })
}

const exitAssessment = () => {
  autoSubmitTest()
}

// Function to start camera
const startCamera = async () => {
  try {
    const mediaStream = await navigator.mediaDevices.getUserMedia({
      video: { width: 320, height: 320, facingMode: 'user' },
      audio: false
    })
    stream.value = mediaStream
    if (webcam.value) {
      webcam.value.srcObject = mediaStream
    }
    cameraActive.value = true
  } catch (err) {
    console.error('Webcam error:', err)
    cameraActive.value = false
  }
}

// Function to stop camera
const stopCamera = () => {
  if (stream.value) {
    stream.value.getTracks().forEach(track => track.stop())
    stream.value = null
  }
  cameraActive.value = false
}

// Anti-Cheat: Auto-submit test
const autoSubmitTest = () => {
  if (wasAutoSubmitted.value || submitting.value) return
  wasAutoSubmitted.value = true
  submitting.value = true

  // Disable event listeners to avoid double triggering
  removeAntiCheatListeners()

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || ''

  const tabId = sessionStorage.getItem('tab_id') || ''
  // Trigger auto-submit in background using fetch with keepalive to ensure it goes through even if tab is closing
  fetch(`/student/attempts/${props.attempt.id}/complete?tab=${tabId}`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
      'X-Tab-Id': tabId,
      'Accept': 'application/json',
    },
    body: JSON.stringify({ time_spent_seconds: 0 }),
    keepalive: true
  }).catch(err => console.error('Fetch keepalive failed:', err))

  // Simultaneously use standard Inertia route to submit and redirect user
  router.post(`/student/attempts/${props.attempt.id}/complete`, {
    time_spent_seconds: 0
  }, {
    onFinish: () => {
      submitting.value = false
      router.visit('/student/results')
    }
  })
}

// Event handlers
const handleVisibilityChange = () => {
  if (document.hidden) {
    console.log('Tab visibility changed - auto submitting test')
    autoSubmitTest()
  }
}

const handleWindowBlur = () => {
  console.log('Window lost focus - auto submitting test')
  autoSubmitTest()
}

const addAntiCheatListeners = () => {
  document.addEventListener('visibilitychange', handleVisibilityChange)
  window.addEventListener('blur', handleWindowBlur)
}

const removeAntiCheatListeners = () => {
  document.removeEventListener('visibilitychange', handleVisibilityChange)
  window.removeEventListener('blur', handleWindowBlur)
}

let inertiaBeforeHook = null

onMounted(() => {
  // Start camera
  startCamera()

  // Add anti-cheat listeners
  addAntiCheatListeners()

  // Hook into Inertia navigation to auto-submit when leaving the page
  inertiaBeforeHook = router.on('before', (event) => {
    if (wasAutoSubmitted.value || submitting.value) return
    
    const targetUrl = event.detail.visit.url.toString()
    const isSamePage = targetUrl.includes(`/student/take/${props.attempt.id}`) || targetUrl.includes(`/take/${props.attempt.id}`)
    if (!isSamePage) {
      autoSubmitTest()
      event.preventDefault()
    }
  })

  // Load saved responses if any
  if (props.attempt.responses) {
    try {
      const savedResponses = typeof props.attempt.responses === 'string' 
        ? JSON.parse(props.attempt.responses) 
        : props.attempt.responses
      responses.value = savedResponses
    } catch (e) {
      console.error('Failed to parse saved responses:', e)
    }
  }
  
  if (props.attempt.current_question_index) {
    currentQuestionIndex.value = props.attempt.current_question_index
  }
  
  // Auto-save & sync every 10 seconds
  autoSaveTimer.value = setInterval(saveProgress, 10000)
  
  // Warn before leaving and auto-submit
  window.addEventListener('beforeunload', beforeUnload)
})

onBeforeUnmount(() => {
  stopCamera()
  removeAntiCheatListeners()
  if (autoSaveTimer.value) clearInterval(autoSaveTimer.value)
  window.removeEventListener('beforeunload', beforeUnload)
  if (inertiaBeforeHook) {
    inertiaBeforeHook()
  }
})

const beforeUnload = (e) => {
  if (wasAutoSubmitted.value || submitting.value) return
  autoSubmitTest()
  e.preventDefault()
  e.returnValue = ''
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>