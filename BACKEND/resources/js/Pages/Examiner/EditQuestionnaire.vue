<template>
  <ExaminerLayout :user="user">
    <!-- Header Hero block -->
    <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-8 text-white shadow-lg shadow-slate-950/15 mb-8 border border-slate-900">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
        <div>
          <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">Edit Questionnaire</h2>
          <p class="text-slate-400 text-xs md:text-sm font-medium leading-relaxed">
            Update questionnaire instructions, time configurations, accessibility timeframes, and publishing status.
          </p>
        </div>
        <Link :href="route('examiner.questionnaires')" class="inline-flex items-center justify-center rounded-2xl bg-blue-900 hover:bg-blue-950 text-white font-bold px-5 py-3.5 text-xs shadow-sm transition uppercase tracking-wider flex-shrink-0">
          ← Back to List
        </Link>
      </div>
    </div>

    <!-- Edit Form Container -->
    <form @submit.prevent="submitForm" class="space-y-8">
      <!-- General Settings -->
      <div class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
        <div>
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">General Settings</h3>
          <p class="text-slate-500 text-xs font-semibold">Change title, descriptions, or exam instructions.</p>
        </div>

        <div class="space-y-4">
          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Title</label>
            <input type="text" v-model="form.title" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.title" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.title }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Description</label>
            <textarea v-model="form.description" rows="3" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150"></textarea>
            <p v-if="form.errors.description" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.description }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Instructions</label>
            <textarea v-model="form.instructions" rows="3" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150"></textarea>
          </div>
        </div>
      </div>

      <!-- timing and controls -->
      <div class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
        <div>
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Time & Policy Controls</h3>
          <p class="text-slate-500 text-xs font-semibold">Alter assessment durations, constraints, and scheduling times.</p>
        </div>        <div class="grid gap-6 sm:grid-cols-3">
          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Time Limit (Minutes)</label>
            <input type="number" min="1" v-model="form.time_limit_minutes" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.time_limit_minutes" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.time_limit_minutes }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Passing Score Percentage (%)</label>
            <input type="number" min="0" step="0.1" v-model="form.passing_score" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.passing_score" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.passing_score }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Allowed Attempts</label>
            <input type="number" min="1" v-model="form.allowed_attempts" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.allowed_attempts" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.allowed_attempts }}</p>
          </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 border-t border-slate-100 pt-6">
          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Available From</label>
            <input type="datetime-local" v-model="form.available_from" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-955 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.available_from" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.available_from }}</p>
          </div>

          <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Available Until</label>
            <input type="datetime-local" v-model="form.available_until" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-955 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
            <p v-if="form.errors.available_until" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.available_until }}</p>
          </div>
        </div>
      </div>

      <!-- Action and Status -->
      <div class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="w-full sm:max-w-xs">
          <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Publishing Status</label>
          <select v-model="form.status" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:outline-none transition duration-150 font-display font-semibold uppercase tracking-wider">
            <option value="draft">Draft Mode</option>
            <option value="published">Published</option>
          </select>
        </div>
        
        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3.5 text-xs shadow-sm shadow-blue-500/10 transition disabled:opacity-50 tracking-wider uppercase" :disabled="form.processing">
          {{ form.processing ? 'Saving...' : 'Save Changes' }}
        </button>
      </div>
    </form>

    <!-- Current Questions display -->
    <div class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm mt-8 space-y-6">
      <div>
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Current Question Pool</h3>
        <p class="text-slate-500 text-xs font-semibold">Questions associated with this quiz cannot be edited here. Update them in the Question Bank tab.</p>
      </div>

      <div v-if="!questionnaire.questions || !questionnaire.questions.length" class="text-center p-8 bg-slate-50 rounded-2xl border border-slate-100 text-slate-400 font-semibold text-xs uppercase tracking-wider">
        No questions currently loaded in this quiz.
      </div>
      
      <ol v-else class="space-y-4">
        <li v-for="(question, qIndex) in questionnaire.questions" :key="question.id" class="bg-blue-50/20 border border-blue-100/10 rounded-2xl p-5 md:p-6 space-y-4">
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="text-xs font-bold text-slate-400 uppercase tracking-wider font-display">Question {{ qIndex + 1 }}</p>
              <h4 class="text-sm font-bold text-slate-900 mt-1.5 leading-relaxed">{{ question.text }}</h4>
              <p class="text-[9px] font-bold text-slate-400 mt-1 uppercase tracking-wider">Type: {{ question.type.replace('_', ' ') }}</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-slate-600 font-display flex-shrink-0">
              {{ question.points || 0 }} {{ question.points === 1 ? 'Point' : 'Points' }}
            </span>
          </div>
          
          <div v-if="question.options && question.options.length" class="grid gap-2 border-t border-slate-200/40 pt-3.5">
            <div v-for="option in question.options" :key="option.id" class="flex items-center gap-2 text-xs font-semibold" :class="option.is_correct ? 'text-blue-700' : 'text-slate-600'">
              <span class="h-1.5 w-1.5 rounded-full" :class="option.is_correct ? 'bg-blue-600' : 'bg-slate-400'"></span>
              <span>{{ option.text }}</span>
              <span v-if="option.is_correct" class="text-[9px] font-bold uppercase bg-blue-50 text-blue-600 border border-blue-100 px-1.5 py-0.5 rounded-md ml-1.5">Correct</span>
            </div>
          </div>
        </li>
      </ol>
    </div>
  </ExaminerLayout>
</template>

<script setup>
import { useForm, router, Link } from '@inertiajs/vue3'
import ExaminerLayout from '@/Components/ExaminerLayout.vue'

const props = defineProps({
  user: Object,
  questionnaire: Object,
})

const form = useForm({
  title: props.questionnaire.title || '',
  description: props.questionnaire.description || '',
  instructions: props.questionnaire.instructions || '',
  time_limit_minutes: props.questionnaire.time_limit_minutes || 30,
  available_from: props.questionnaire.available_from ? props.questionnaire.available_from.substring(0, 16).replace(' ', 'T') : '',
  available_until: props.questionnaire.available_until ? props.questionnaire.available_until.substring(0, 16).replace(' ', 'T') : '',
  status: props.questionnaire.status || 'draft',
  passing_score: props.questionnaire.passing_score || 0,
  allowed_attempts: props.questionnaire.allowed_attempts || 1,
})

const submitForm = () => {
  form.put(route('examiner.questionnaires.update', props.questionnaire.id), {
    preserveScroll: true,
    onSuccess: () => {
      router.visit(route('examiner.questionnaires'))
    },
  })
}
</script>
