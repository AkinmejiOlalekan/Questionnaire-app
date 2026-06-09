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
            Browse, manage, and inspect all active assessment questions across your organization's questionnaire pools.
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

    <!-- Empty state -->
    <div v-if="questions.length === 0" class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center shadow-sm">
      <div class="h-14 w-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"></path>
        </svg>
      </div>
      <h4 class="text-slate-900 font-bold font-display">Question Bank Empty</h4>
      <p class="text-slate-400 text-xs mt-1 max-w-sm mx-auto font-medium">No questions currently reside in the bank. Author a new questionnaire or import items to build your pool.</p>
    </div>

    <!-- Questions Grid -->
    <div v-else class="grid gap-6 lg:grid-cols-2">
      <div v-for="question in questions" :key="question.id" class="bg-white border border-slate-200/80 rounded-3xl shadow-sm hover:shadow-md p-6 flex flex-col justify-between overflow-hidden transition-all duration-300">
        <div>
          <div class="flex items-center justify-between gap-3 mb-4">
            <span class="text-xs font-bold text-slate-400 font-display uppercase tracking-wider">
              <span v-if="question.is_imported_group">Imported Questionnaire</span>
              <span v-else>Question #{{ question.id }}</span>
            </span>
            <div class="flex items-center gap-2">
              <span :class="question.is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100'" class="px-2 py-0.5 text-[8px] font-extrabold uppercase rounded-full border tracking-wide">
                {{ question.is_active ? 'Active' : 'Inactive' }}
              </span>
            </div>
          </div>

          <h4 class="text-sm font-bold text-slate-900 leading-relaxed font-display" :class="question.is_imported_group ? 'mb-2' : 'mb-4'">
            {{ question.text }}
          </h4>
          <p v-if="question.is_imported_group" class="text-xs font-semibold text-slate-500 mt-1 mb-4 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-slate-450" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>
            Contains {{ question.question_count }} questions
          </p>
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-slate-100 mt-2 text-xs font-bold text-slate-500">
          <span class="inline-flex px-2 py-0.5 text-[9px] uppercase rounded-md bg-blue-50 text-blue-700 border border-blue-100/30">
            {{ question.type.replace('_', ' ') }}
          </span>
          <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-slate-600 font-display">
            {{ question.points || 1 }} {{ question.points === 1 ? 'Point' : 'Points' }}
          </span>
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
  questions: Array,
  success: String,
})
</script>