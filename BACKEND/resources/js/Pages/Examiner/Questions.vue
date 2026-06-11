<template>
  <ExaminerLayout :user="user">
    <!-- Header Hero block -->
    <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-8 text-white shadow-lg shadow-slate-950/15 mb-8 border border-slate-900">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
          <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">Question Bank</h2>
          <p class="text-slate-400 text-xs md:text-sm font-medium leading-relaxed max-w-xl">
            Inspect, search, and filter all assessment questions across your questionnaire pools. Eagerly manage your exam items.
          </p>
        </div>
        <div class="flex flex-wrap gap-3 flex-shrink-0">
          <Link :href="route('examiner.questionnaires.create')" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-3.5 text-xs shadow-sm shadow-blue-500/10 transition uppercase tracking-wider">
            + Create Questionnaire
          </Link>
          <Link :href="route('examiner.questions.import')" class="inline-flex items-center justify-center rounded-2xl bg-blue-900 hover:bg-blue-950 text-white font-bold px-5 py-3.5 text-xs shadow-sm transition uppercase tracking-wider">
            Import Questions
          </Link>
        </div>
      </div>
    </div>

    <!-- Alert toast -->
    <div v-if="success" class="mb-6 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800">
      {{ success }}
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white border border-slate-200/80 rounded-3xl p-5 shadow-sm mb-6 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
      <!-- Search Input -->
      <div class="relative flex-1">
        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
          <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
        </span>
        <input 
          type="text" 
          v-model="searchQuery" 
          placeholder="Search question content..." 
          class="block w-full pl-10 pr-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150"
        />
      </div>

      <!-- Type Filter Dropdown -->
      <div class="w-full md:w-48">
        <select 
          v-model="selectedType" 
          class="block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:outline-none transition duration-150"
        >
          <option value="">All Question Types</option>
          <option value="single_choice">Single Choice</option>
          <option value="multiple_choice">Multiple Choice</option>
          <option value="free_text">Free Text (Essay)</option>
        </select>
      </div>

      <!-- Questionnaire Filter Dropdown -->
      <div class="w-full md:w-64">
        <select 
          v-model="selectedQuestionnaire" 
          class="block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:outline-none transition duration-150"
        >
          <option value="">All Questionnaires</option>
          <option v-for="q in questionnaires" :key="q.id" :value="q.id">
            {{ q.title }}
          </option>
        </select>
      </div>
    </div>

    <!-- Empty state -->
    <div v-if="filteredQuestions.length === 0" class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center shadow-sm">
      <div class="h-14 w-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"></path>
        </svg>
      </div>
      <h4 class="text-slate-900 font-bold font-display">No matching questions</h4>
      <p class="text-slate-400 text-xs mt-1 max-w-sm mx-auto font-medium">
        Try modifying your text search or filter options.
      </p>
    </div>

    <!-- Questions list in Accordion Style -->
    <div v-else class="space-y-4">
      <div 
        v-for="question in filteredQuestions" 
        :key="question.id" 
        class="bg-white border border-slate-200/80 rounded-3xl shadow-sm overflow-hidden hover:shadow-md hover:border-slate-300 transition-all duration-300"
      >
        <!-- Accordion Header Row -->
        <div 
          @click="toggleExpand(question.id)"
          class="p-5 md:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 cursor-pointer select-none"
        >
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-3.5 mb-2.5">
              <span class="text-[10px] font-bold text-slate-400 font-display uppercase tracking-widest">
                Question #{{ question.id }}
              </span>
              <span 
                :class="question.is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100'"
                class="px-2 py-0.5 text-[8px] font-extrabold uppercase rounded-full border tracking-wider"
              >
                {{ question.is_active ? 'Active' : 'Inactive' }}
              </span>
              <span class="px-2 py-0.5 text-[8px] font-extrabold uppercase rounded-full bg-blue-50 text-blue-700 border border-blue-100 tracking-wider">
                {{ formatType(question.type) }}
              </span>
            </div>
            
            <h4 class="text-sm font-bold text-slate-800 leading-relaxed truncate pr-6 font-display">
              {{ question.text }}
            </h4>
          </div>

          <!-- Points and Toggle Action -->
          <div class="flex items-center justify-between sm:justify-end gap-4 flex-shrink-0">
            <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-slate-600 font-display">
              {{ question.points }} {{ question.points === 1 ? 'Point' : 'Points' }}
            </span>
            
            <!-- Chevron Icon -->
            <button 
              class="h-9 w-9 rounded-xl border border-slate-200/60 hover:bg-slate-50 flex items-center justify-center text-slate-400 hover:text-slate-600 transition duration-150"
            >
              <svg 
                class="w-4 h-4 transition-transform duration-200" 
                :class="{ 'rotate-180': isExpanded(question.id) }"
                fill="none" 
                stroke="currentColor" 
                stroke-width="2.5" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
          </div>
        </div>

        <!-- Accordion Expanded Content Panel -->
        <transition name="slide-fade">
          <div 
            v-if="isExpanded(question.id)" 
            class="px-5 pb-6 pt-2 border-t border-slate-100 bg-slate-50/30 space-y-6"
          >
            <!-- Full Question Text Display -->
            <div>
              <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest font-display mb-1.5">Full Question</p>
              <p class="text-sm font-semibold text-slate-800 leading-relaxed bg-white border border-slate-100 rounded-2xl p-4 shadow-sm font-display">
                {{ question.text }}
              </p>
            </div>

            <!-- Choice Options (if single/multiple choice) -->
            <div v-if="question.type === 'single_choice' || question.type === 'multiple_choice'">
              <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest font-display mb-2">Answer Choices</p>
              <div class="grid gap-2.5">
                <div 
                  v-for="opt in question.options" 
                  :key="opt.id"
                  :class="opt.is_correct ? 'bg-emerald-50/45 border-emerald-200 text-emerald-900' : 'bg-white border-slate-200/60 text-slate-600'"
                  class="flex items-center gap-3 p-3.5 rounded-2xl border text-xs font-semibold shadow-sm transition duration-150"
                >
                  <!-- Radio / Checkbox Indicator -->
                  <div 
                    :class="opt.is_correct ? 'bg-emerald-100 border-emerald-400 text-emerald-800' : 'bg-slate-50 border-slate-300'"
                    class="h-5.5 w-5.5 rounded-lg border flex items-center justify-center flex-shrink-0"
                  >
                    <svg v-if="opt.is_correct" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                    </svg>
                  </div>
                  
                  <span class="flex-grow">{{ opt.text }}</span>
                  
                  <span 
                    v-if="opt.is_correct" 
                    class="text-[9px] font-extrabold uppercase px-2 py-0.5 bg-emerald-100 text-emerald-800 border border-emerald-200/80 rounded-md tracking-wider flex-shrink-0"
                  >
                    Correct Answer
                  </span>
                </div>
              </div>
            </div>

            <!-- Free Text Answer Box -->
            <div v-else-if="question.type === 'free_text'" class="grid gap-4 md:grid-cols-2">
              <div>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest font-display mb-1.5">Correct Reference Answer</p>
                <div class="bg-white border border-slate-100 rounded-2xl p-4 shadow-sm h-full min-h-[5rem]">
                  <p class="text-xs font-semibold text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ question.reference_answer || 'No specific reference answer configured.' }}
                  </p>
                </div>
              </div>
              
              <div>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest font-display mb-1.5">Response Guidelines</p>
                <div class="bg-white border border-slate-100 rounded-2xl p-4 shadow-sm space-y-3">
                  <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                    <span>Minimum Length Constraint:</span>
                    <span class="text-slate-800 font-bold font-display">{{ question.min_words ?? 'None' }} {{ question.min_words ? 'words' : '' }}</span>
                  </div>
                  <div class="flex items-center justify-between text-xs font-semibold text-slate-500 border-t border-slate-100 pt-2.5">
                    <span>Maximum Length Constraint:</span>
                    <span class="text-slate-800 font-bold font-display">{{ question.max_words ?? 'None' }} {{ question.max_words ? 'words' : '' }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Associated Quizzes / Questionnaires -->
            <div>
              <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest font-display mb-2">Linked Questionnaires</p>
              <div class="flex flex-wrap gap-2">
                <span 
                  v-for="q in question.questionnaires" 
                  :key="q.id"
                  class="inline-flex items-center px-3 py-1.5 rounded-xl bg-white border border-slate-200/80 text-[10px] font-bold text-slate-700 font-display shadow-sm"
                >
                  📄 {{ q.title }}
                </span>
                <span 
                  v-if="!question.questionnaires.length"
                  class="text-xs font-semibold italic text-slate-400"
                >
                  This question is standalone and not assigned to any quiz templates.
                </span>
              </div>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </ExaminerLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import ExaminerLayout from '@/Components/ExaminerLayout.vue'

const props = defineProps({
  user: Object,
  questions: Array,
  questionnaires: Array,
  success: String,
})

// Search and filter states
const searchQuery = ref('')
const selectedType = ref('')
const selectedQuestionnaire = ref('')
const expandedQuestions = ref([])

// Toggle accordion visibility
const toggleExpand = (id) => {
  if (expandedQuestions.value.includes(id)) {
    expandedQuestions.value = expandedQuestions.value.filter(qId => qId !== id)
  } else {
    expandedQuestions.value.push(id)
  }
}

const isExpanded = (id) => {
  return expandedQuestions.value.includes(id)
}

// Formatting type badges
const formatType = (type) => {
  if (type === 'single_choice') return 'Single Choice'
  if (type === 'multiple_choice') return 'Multiple Choice'
  if (type === 'free_text') return 'Free Text'
  return type
}

// Computed property for search + filter logic
const filteredQuestions = computed(() => {
  return props.questions.filter(question => {
    // 1. Filter by text search
    const matchesSearch = !searchQuery.value || 
      question.text.toLowerCase().includes(searchQuery.value.toLowerCase())
      
    // 2. Filter by type
    const matchesType = !selectedType.value || question.type === selectedType.value
    
    // 3. Filter by questionnaire
    const matchesQuestionnaire = !selectedQuestionnaire.value || 
      question.questionnaires.some(q => q.id === Number(selectedQuestionnaire.value))
      
    return matchesSearch && matchesType && matchesQuestionnaire
  })
})
</script>

<style scoped>
.slide-fade-enter-active {
  transition: all 0.25s ease-out;
}
.slide-fade-leave-active {
  transition: all 0.2s cubic-bezier(1, 0.5, 0.8, 1);
}
.slide-fade-enter-from,
.slide-fade-leave-to {
  transform: translateY(-8px);
  opacity: 0;
}
</style>