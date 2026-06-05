<template>
  <ExaminerLayout :user="user">
    <!-- Header Hero block -->
    <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-8 text-white shadow-lg shadow-slate-950/15 mb-8 border border-slate-900">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="max-w-2xl">
          <span class="inline-flex rounded-full bg-blue-500/20 border border-blue-500/30 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-blue-300 mb-4 backdrop-blur-sm font-display">
            Quiz Preview
          </span>
          <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">{{ questionnaire.title }}</h2>
          <p class="text-slate-400 text-xs md:text-sm font-medium leading-relaxed">
            {{ questionnaire.description || 'No description provided.' }}
          </p>
        </div>
        <div class="flex flex-wrap gap-3 flex-shrink-0">
          <Link :href="route('examiner.questionnaires')" class="inline-flex items-center justify-center rounded-2xl bg-blue-900 hover:bg-blue-950 text-white font-bold px-5 py-3.5 text-xs shadow-sm transition uppercase tracking-wider">
            ← Back to List
          </Link>
          <Link :href="route('examiner.questionnaires.edit', questionnaire.id)" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-3.5 text-xs shadow-sm shadow-blue-500/10 transition uppercase tracking-wider">
            Edit Quiz Settings
          </Link>
        </div>
      </div>
    </div>

    <!-- Metadata Panel Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Publish Status</p>
        <div class="mt-2.5">
          <span :class="questionnaire.status === 'published' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-amber-50 text-amber-700 border-amber-100'" class="inline-flex px-2.5 py-1 text-[10px] font-bold rounded-full border uppercase tracking-wider">
            {{ questionnaire.status }}
          </span>
        </div>
      </div>

      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Time Limit</p>
        <p class="text-lg font-extrabold text-slate-800 font-display mt-1.5">{{ questionnaire.time_limit_minutes || 30 }} <span class="text-xs font-bold text-slate-400">mins</span></p>
      </div>

      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Passing Score</p>
        <p class="text-lg font-extrabold text-slate-800 font-display mt-1.5">{{ questionnaire.passing_score || 0 }}<span class="text-xs font-bold text-slate-400">%</span></p>
      </div>

      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Questions</p>
        <p class="text-lg font-extrabold text-slate-800 font-display mt-1.5">{{ questionnaire.questions ? questionnaire.questions.length : 0 }}</p>
      </div>

      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm col-span-2 lg:col-span-1">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Points</p>
        <p class="text-lg font-extrabold text-blue-600 font-display mt-1.5">{{ totalPoints }}</p>
      </div>
    </div>

    <!-- Instructions Block -->
    <div v-if="questionnaire.instructions" class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm mb-8">
      <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-3">Assessment Instructions</h3>
      <div class="prose prose-slate max-w-none text-xs md:text-sm text-slate-600 leading-relaxed whitespace-pre-line">
        {{ questionnaire.instructions }}
      </div>
    </div>

    <!-- Current Questions Display -->
    <div class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm">
      <div class="mb-6">
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Assessment Question Pool</h3>
        <p class="text-slate-500 text-xs font-semibold">Verify choices, correctness settings, and points allocated per item.</p>
      </div>

      <div v-if="!questionnaire.questions || !questionnaire.questions.length" class="text-center p-12 bg-slate-50 rounded-2xl border border-slate-100 text-slate-400 font-semibold text-xs uppercase tracking-wider">
        No questions currently loaded in this quiz.
      </div>
      
      <ol v-else class="space-y-4">
        <li v-for="(question, qIndex) in questionnaire.questions" :key="question.id" class="bg-slate-50/50 border border-slate-200/60 rounded-2xl p-5 md:p-6 space-y-4">
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="text-xs font-bold text-slate-400 uppercase tracking-wider font-display">Question {{ qIndex + 1 }}</p>
              <h4 class="text-sm font-bold text-slate-900 mt-1.5 leading-relaxed">{{ question.text }}</h4>
              <p class="text-[9px] font-bold text-slate-400 mt-1 uppercase tracking-wider">Type: {{ question.type.replace('_', ' ') }}</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-100 border border-slate-200 text-xs font-bold text-slate-600 font-display flex-shrink-0">
              {{ question.points || 0 }} {{ question.points === 1 ? 'Point' : 'Points' }}
            </span>
          </div>
          
          <!-- Multiple/Single Choice Options -->
          <div v-if="question.options && question.options.length" class="grid gap-2 border-t border-slate-200/40 pt-3.5">
            <div v-for="option in question.options" :key="option.id" class="flex items-center gap-2 text-xs font-semibold" :class="option.is_correct ? 'text-blue-700 font-bold' : 'text-slate-600'">
              <span class="h-1.5 w-1.5 rounded-full" :class="option.is_correct ? 'bg-blue-600' : 'bg-slate-400'"></span>
              <span>{{ option.text }}</span>
              <span v-if="option.is_correct" class="text-[9px] font-bold uppercase bg-blue-50 text-blue-700 border border-blue-100 px-1.5 py-0.5 rounded-md ml-1.5">Correct Answer</span>
            </div>
          </div>

          <!-- Free text reference answer -->
          <div v-if="question.type === 'free_text' && question.reference_answer" class="grid gap-1 border-t border-slate-200/40 pt-3.5 text-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Reference Answer Key</span>
            <p class="text-slate-700 bg-white border border-slate-100 rounded-xl p-3 font-medium leading-relaxed">
              {{ question.reference_answer }}
            </p>
          </div>
        </li>
      </ol>
    </div>
  </ExaminerLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import ExaminerLayout from '@/Components/ExaminerLayout.vue'

const props = defineProps({
  user: Object,
  questionnaire: Object,
})

const totalPoints = computed(() => {
  if (!props.questionnaire.questions) return 0
  return props.questionnaire.questions.reduce((sum, q) => sum + Number(q.points || 0), 0)
})
</script>
