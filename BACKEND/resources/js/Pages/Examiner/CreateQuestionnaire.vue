<template>
  <ExaminerLayout :user="user">
    <!-- Header Hero banner -->
    <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-8 text-white shadow-lg shadow-slate-950/15 mb-8 border border-slate-900">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative max-w-xl">
        <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">Create Questionnaire</h2>
        <p class="text-slate-400 text-xs md:text-sm font-medium leading-relaxed">
          Configure questionnaire settings, timings, passing requirements, and author exam questions.
        </p>
      </div>
    </div>

    <!-- Main Form Container -->
    <form @submit.prevent="submitForm" class="space-y-8">
      <!-- General Settings -->
      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 md:p-5 shadow-sm space-y-4">
        <div>
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">General Settings</h3>
          <p class="text-slate-500 text-xs font-semibold">Specify the title, description, and candidate instructions.</p>
        </div>

        <div class="space-y-3">
          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Title</label>
            <input type="text" v-model="form.title" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" placeholder="e.g., General Programming Assessment" />
            <p v-if="form.errors.title" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.title }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Description</label>
            <textarea v-model="form.description" rows="2" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" placeholder="Provide a brief summary of what this quiz covers..."></textarea>
            <p v-if="form.errors.description" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.description }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Instructions</label>
            <textarea v-model="form.instructions" rows="2" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" placeholder="Describe anti-cheat conditions, camera setup, or timing rules..."></textarea>
          </div>
        </div>
      </div>

      <!-- Limits and Rules -->
      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 md:p-5 shadow-sm space-y-4">
        <div>
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Exam Controls</h3>
          <p class="text-slate-500 text-xs font-semibold">Set timing limits, passing scores, and scheduling constraints.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Time Limit (Minutes)</label>
            <input type="number" min="1" v-model="form.time_limit_minutes" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.time_limit_minutes" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.time_limit_minutes }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Passing Score Percentage (%)</label>
            <input type="number" min="0" max="100" step="0.1" v-model="form.passing_score" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.passing_score" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.passing_score }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Allowed Attempts</label>
            <input type="number" min="1" v-model="form.allowed_attempts" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.allowed_attempts" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.allowed_attempts }}</p>
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 border-t border-slate-100 pt-4">
          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Available From</label>
            <input type="datetime-local" v-model="form.available_from" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2 text-sm text-slate-955 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.available_from" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.available_from }}</p>
          </div>
          
          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Available Until</label>
            <input type="datetime-local" v-model="form.available_until" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2 text-sm text-slate-955 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.available_until" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.available_until }}</p>
          </div>
        </div>
      </div>

      <!-- Question Pool Section -->
      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 md:p-5 shadow-sm space-y-4">
        <div>
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Assessment Questions</h3>
          <p class="text-slate-500 text-xs font-semibold">Write questions, insert options, and select correct answers.</p>
        </div>

        <div v-if="form.questions.length" class="space-y-3.5 border-t border-slate-100 pt-4">
          <div 
            v-for="(question, index) in form.questions" 
            :key="index" 
            class="overflow-hidden border transition-all duration-200 rounded-2xl"
            :class="activeQuestionIndex === index ? 'border-blue-200 bg-blue-50/10 p-4 md:p-5' : 'border-slate-200 bg-white p-0 hover:border-slate-300'"
          >
            <!-- Collapsed Header -->
            <div 
              v-if="activeQuestionIndex !== index" 
              @click="activeQuestionIndex = index"
              class="flex items-center justify-between gap-4 cursor-pointer hover:bg-slate-50/50 py-2.5 px-3.5 transition-all duration-200"
            >
              <div class="flex items-center gap-4 min-w-0 flex-1">
                <span class="flex-shrink-0 inline-flex items-center justify-center rounded-xl bg-blue-50 text-blue-700 border border-blue-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider">
                  Q{{ index + 1 }}
                </span>
                <span class="text-xs font-semibold text-slate-800 truncate" :class="{'italic text-slate-400': !question.text}">
                  {{ question.text || 'Empty question text... (Click to edit)' }}
                </span>
              </div>
              
              <div class="flex items-center gap-3 flex-shrink-0">
                <span class="inline-flex px-2 py-0.5 text-[8px] font-bold uppercase rounded-md bg-slate-100 text-slate-600 border border-slate-200/50">
                  {{ question.type.replace('_', ' ') }}
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-slate-50 border border-slate-200 text-[10px] font-semibold text-slate-500">
                  {{ question.points || 1 }} {{ (question.points || 1) === 1 ? 'pt' : 'pts' }}
                </span>
                <button type="button" @click.stop="removeQuestion(index)" class="text-[10px] font-bold text-rose-600 hover:text-rose-700 transition uppercase tracking-wider ml-2">
                  Remove
                </button>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
              </div>
            </div>

            <!-- Expanded Editor -->
            <div v-else class="space-y-3.5">
              <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <div class="flex items-center gap-3">
                  <span class="inline-flex items-center justify-center rounded-xl bg-blue-600 text-white px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider font-display">
                    Question {{ index + 1 }} (Editing)
                  </span>
                </div>
                <div class="flex items-center gap-3">
                  <button type="button" @click="activeQuestionIndex = null" class="text-[10px] font-bold text-blue-600 hover:text-blue-700 transition uppercase tracking-wider">
                    Collapse
                  </button>
                  <button type="button" @click="removeQuestion(index)" class="text-[10px] font-bold text-rose-600 hover:text-rose-700 transition uppercase tracking-wider ml-2">
                    Remove
                  </button>
                  <svg @click="activeQuestionIndex = null" class="w-4 h-4 text-slate-400 cursor-pointer" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                  </svg>
                </div>
              </div>

              <div class="grid gap-4 sm:grid-cols-2">
                <div>
                  <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Question Type</label>
                  <select v-model="question.type" class="mt-2 block w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150">
                    <option value="single_choice">Single Choice</option>
                    <option value="multiple_choice">Multiple Choice (MCQ)</option>
                    <option value="free_text">Free Text / Essay</option>
                  </select>
                </div>
                
                <div>
                  <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Weight / Points</label>
                  <input type="number" min="0" step="0.5" v-model.number="question.points" class="mt-2 block w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
                </div>
              </div>

              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Question Text</label>
                <textarea v-model="question.text" rows="2" class="mt-2 block w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" placeholder="Type the question content here..."></textarea>
              </div>

              <!-- Choice options (Single / Multiple) -->
              <div v-if="question.type !== 'free_text'" class="space-y-3 pt-2.5 border-t border-slate-200/50">
                <div class="flex items-center justify-between">
                  <p class="text-xs font-bold text-slate-800 uppercase tracking-wider">Choice Options</p>
                  <button type="button" @click="addOption(question)" class="inline-flex items-center justify-center rounded-xl bg-blue-50 text-blue-600 border border-blue-100/50 px-3 py-1.5 text-[10px] font-bold hover:bg-blue-100 transition uppercase tracking-wider">
                    + Add Option
                  </button>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                  <div v-for="(option, optionIndex) in question.options" :key="optionIndex" class="bg-white border border-slate-200/80 rounded-xl p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between">
                      <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input
                          v-if="question.type === 'single_choice'"
                          type="radio"
                          :name="`correct-${index}`"
                          :checked="option.is_correct"
                          @change="markCorrectOption(question, optionIndex)"
                          class="h-4 w-4 text-blue-600 border-slate-300 focus:ring-blue-500"
                        />
                        <input
                          v-else
                          type="checkbox"
                          v-model="option.is_correct"
                          class="h-4 w-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500"
                        />
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Correct Answer</span>
                      </label>
                      <button type="button" @click="removeOption(question, optionIndex)" class="text-[10px] font-bold text-rose-600 hover:underline uppercase tracking-wider">
                        Delete
                      </button>
                    </div>
                    <input
                      type="text"
                      v-model="option.text"
                      placeholder="Option text"
                      class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-3 py-2 text-xs text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150"
                    />
                  </div>
                </div>
              </div>

              <!-- Free Text reference answer -->
              <div v-if="question.type === 'free_text'" class="space-y-2 pt-2.5 border-t border-slate-200/50">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Reference Answer / Rubric Summary</label>
                <textarea v-model="question.reference_answer" rows="2" class="mt-2 block w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" placeholder="Provide a reference text for automated/manual review scoring checks..."></textarea>
              </div>
            </div>
          </div>
        </div>

        <div v-else class="rounded-xl border border-slate-200 bg-slate-50 p-6 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">
          No questions authored yet. Click below to add your first question item.
        </div>

        <!-- Add question button below list -->
        <div class="flex justify-center pt-3 border-t border-slate-200">
          <button type="button" @click="addQuestion" class="inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 text-xs shadow-sm shadow-blue-500/10 transition uppercase tracking-wider">
            + Add Question
          </button>
        </div>
      </div>

      <!-- Action Footer -->
      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 md:p-5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="w-full sm:max-w-xs">
          <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Publishing Status</label>
          <select v-model="form.status" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none transition duration-150 font-display font-semibold uppercase tracking-wider">
            <option value="draft">Draft Mode</option>
            <option value="published">Published</option>
          </select>
        </div>
        
        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 text-xs shadow-sm shadow-blue-500/10 transition disabled:opacity-50 tracking-wider uppercase" :disabled="form.processing">
          {{ form.processing ? 'Saving...' : 'Save Questionnaire' }}
        </button>
      </div>
    </form>
  </ExaminerLayout>
</template>

<script setup>
import { useForm, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import ExaminerLayout from '@/Components/ExaminerLayout.vue'

const props = defineProps({
  user: Object,
  importedQuestions: {
    type: Array,
    default: () => [],
  },
})

const form = useForm({
  title: props.importedQuestions.length ? 'Imported questionnaire' : '',
  description: '',
  instructions: '',
  time_limit_minutes: 30,
  available_from: '',
  available_until: '',
  status: 'draft',
  passing_score: 0,
  allowed_attempts: 1,
  questions: [],
  is_imported: props.importedQuestions.length > 0,
})

const activeQuestionIndex = ref(0)

const convertImportedOptions = (options, correctOptions = []) => {
  if (!Array.isArray(options)) {
    return []
  }

  let normalizedCorrect = []
  if (Array.isArray(correctOptions)) {
    normalizedCorrect = correctOptions.map((item) => String(item).trim().toLowerCase())
  } else if (typeof correctOptions === 'string') {
    normalizedCorrect = correctOptions.split(/[,|;]+/).map((item) => item.trim().toLowerCase()).filter(Boolean)
  }

  const mappedOptions = options.map((option, index) => {
    let text = ''
    let is_correct = false

    if (typeof option === 'string') {
      text = option.trim()
    } else if (option && typeof option === 'object') {
      text = String(option.text || '').trim()
      is_correct = Boolean(option.is_correct)
    }

    if (!is_correct) {
      const numIdx = String(index + 1)
      const letterIdx = String.fromCharCode(65 + index).toLowerCase() // 'a', 'b', 'c', 'd'...
      const columnName = 'option' + letterIdx // 'optiona', 'optionb'...

      if (
        normalizedCorrect.includes(numIdx) ||
        normalizedCorrect.includes(letterIdx) ||
        normalizedCorrect.includes(columnName)
      ) {
        is_correct = true
      }
    }

    return {
      text,
      is_correct,
    }
  })

  // Filter out empty options unless they are somehow marked as correct
  return mappedOptions.filter((opt) => opt.text !== '' || opt.is_correct)
}

const loadImportedQuestions = () => {
  if (!props.importedQuestions?.length) {
    return
  }

  const sorted = [...props.importedQuestions].sort((a, b) => {
    const ai = parseInt(a.import_order ?? a.order ?? 0, 10) || 0
    const bi = parseInt(b.import_order ?? b.order ?? 0, 10) || 0
    return ai - bi
  })

  form.questions = sorted.map((question) => {
    let optionsArray = []
    if (Array.isArray(question.options)) {
      optionsArray = question.options
    } else if (typeof question.options === 'string' && question.options.trim()) {
      optionsArray = question.options
        .split(/[|\n,;]+/)
        .map((o) => o.trim())
        .filter((o) => o.length > 0)
    }

    let correctOptionsArray = question.correct_options || []
    if (typeof correctOptionsArray === 'string') {
      correctOptionsArray = correctOptionsArray
        .split(/[|,;]+/)
        .map((o) => o.trim())
        .filter((o) => o.length > 0)
    }

    return {
      type: question.type || 'single_choice',
      text: question.text || '',
      points: question.points ?? 1,
      options: convertImportedOptions(optionsArray, correctOptionsArray),
      reference_answer: question.reference_answer || '',
      import_order: question.import_order ?? null,
    }
  })
}

const addQuestion = () => {
  form.questions.push({
    type: 'single_choice',
    text: '',
    points: 1,
    options: [
      { text: '', is_correct: false },
      { text: '', is_correct: false },
    ],
    reference_answer: '',
  })
  activeQuestionIndex.value = form.questions.length - 1
}

const removeQuestion = (index) => {
  form.questions.splice(index, 1)
  if (activeQuestionIndex.value === index) {
    activeQuestionIndex.value = Math.max(0, index - 1)
  } else if (activeQuestionIndex.value > index) {
    activeQuestionIndex.value--
  }
}

const addOption = (question) => {
  question.options.push({ text: '', is_correct: false })
}

const removeOption = (question, optionIndex) => {
  question.options.splice(optionIndex, 1)
}

const markCorrectOption = (question, optionIndex) => {
  question.options.forEach((option, currentIndex) => {
    option.is_correct = currentIndex === optionIndex
  })
}

loadImportedQuestions()

watch(() => props.importedQuestions, () => {
  loadImportedQuestions()
}, { deep: true })

const submitForm = () => {
  if (props.importedQuestions?.length && !form.title) {
    form.title = 'Imported questionnaire'
  }

  form.post(route('examiner.questionnaires.store'), {
    preserveScroll: true,
    onSuccess: () => {
      router.visit(route('examiner.questionnaires'))
    },
  })
}
</script>