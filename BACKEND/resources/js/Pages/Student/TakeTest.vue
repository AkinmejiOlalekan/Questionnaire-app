<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Timer Header -->
    <div class="sticky top-0 bg-white shadow-md z-10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex justify-between items-center">
          <h1 class="text-xl font-semibold">{{ questionnaire.title }}</h1>
          <div class="flex items-center space-x-4">
            <Timer :seconds="timeLimitSeconds" @timeout="handleTimeout" />
            <button @click="saveProgress" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
              Save Progress
            </button>
            <button @click="submitTest" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
              Submit Test
            </button>
          </div>
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2">
            <p v-if="saveStatus" class="text-sm font-medium text-green-700">{{ saveStatus }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Question Display -->
    <div class="max-w-4xl mx-auto px-4 py-8">
      <div v-if="questionnaire.question_display_mode === 'all_at_once'">
        <div v-for="(question, index) in questions" :key="question.id" class="mb-8">
          <QuestionCard
            :question="question"
            :question-number="index + 1"
            :response="responses[question.id]"
            @update-response="updateResponse"
          />
        </div>
      </div>

      <div v-else>
        <div v-if="currentQuestion" class="transition-all duration-300">
          <QuestionCard
            :question="currentQuestion"
            :question-number="currentQuestionIndex + 1"
            :total-questions="questions.length"
            :response="responses[currentQuestion.id]"
            @update-response="updateResponse"
          />
          
          <div class="flex justify-between mt-6">
            <button
              v-if="currentQuestionIndex > 0"
              @click="previousQuestion"
              class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600"
            >
              Previous
            </button>
            <div></div>
            <button
              v-if="currentQuestionIndex < questions.length - 1"
              @click="nextQuestion"
              class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700"
            >
              Next
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Confirm Submission Modal -->
    <div v-if="showSubmitModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg max-w-md w-full mx-4">
        <div class="p-6">
          <h3 class="text-lg font-medium">Submit Test?</h3>
          <div class="mt-4">
            <p class="text-gray-600">
              You have answered {{ answeredCount }} out of {{ questions.length }} questions.
            </p>
            <div v-if="unansweredCount > 0" class="mt-2 text-yellow-600">
              Warning: {{ unansweredCount }} questions unanswered.
            </div>
          </div>
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="showSubmitModal = false" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</button>
            <button @click="confirmSubmit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Submit</button>
          </div>
        </div>
      </div>
    </div>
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
  user: Object
})

const questions = ref(props.questionnaire.questions || [])
const responses = ref({})
const currentQuestionIndex = ref(0)
const showSubmitModal = ref(false)
const timeLimitSeconds = ref(props.questionnaire.time_limit_minutes * 60)
const autoSaveTimer = ref(null)
const saveStatus = ref('')
const saveStatusTimer = ref(null)
const submitting = ref(false)
const submitError = ref('')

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

let debounceTimer = ref(null)

const saveProgress = async () => {
  const token = document.querySelector('meta[name="csrf-token"]')?.content || ''
  try {
    const response = await fetch(`/student/attempts/${props.attempt.id}/save-progress`, {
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

    saveStatus.value = 'Progress saved successfully.'
    if (saveStatusTimer.value) clearTimeout(saveStatusTimer.value)
    saveStatusTimer.value = setTimeout(() => {
      saveStatus.value = ''
    }, 2500)
  } catch (error) {
    saveStatus.value = error.message || 'Failed to save progress.'
    if (saveStatusTimer.value) clearTimeout(saveStatusTimer.value)
    saveStatusTimer.value = setTimeout(() => {
      saveStatus.value = ''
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

  router.post(`/student/attempts/${props.attempt.id}/complete`, {}, {
    onSuccess: () => {
      router.visit('/student/results')
    },
    onError: (errors) => {
      console.error('Failed to submit test:', errors)
      submitError.value = errors?.message || 'Failed to submit test. Please try again.'
    },
    onFinish: () => {
      submitting.value = false
    }
  })
}

onMounted(() => {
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
  
  // Auto-save every 30 seconds
  autoSaveTimer.value = setInterval(saveProgress, 30000)
  
  // Warn before leaving
  window.addEventListener('beforeunload', beforeUnload)
})

onBeforeUnmount(() => {
  if (autoSaveTimer.value) clearInterval(autoSaveTimer.value)
  window.removeEventListener('beforeunload', beforeUnload)
})

const beforeUnload = (e) => {
  e.preventDefault()
  e.returnValue = ''
}
</script>