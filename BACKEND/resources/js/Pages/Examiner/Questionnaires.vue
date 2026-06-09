<template>
  <ExaminerLayout :user="user">
    <!-- Header Hero block -->
    <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-8 text-white shadow-lg shadow-slate-950/15 mb-8 border border-slate-900">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
          <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">Manage Questionnaires</h2>
          <p class="text-slate-400 text-xs md:text-sm font-medium leading-relaxed max-w-xl">
            Build and monitor assessment tools. Review student eligibility, modify test layouts, and publish test runs.
          </p>
        </div>
        <div class="flex flex-wrap gap-3 flex-shrink-0">
          <Link :href="route('examiner.questionnaires.create')" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-3.5 text-xs shadow-sm shadow-blue-500/10 transition uppercase tracking-wider">
            + New Questionnaire
          </Link>
          <Link :href="route('examiner.questions.import')" class="inline-flex items-center justify-center rounded-2xl bg-blue-900 hover:bg-blue-950 text-white font-bold px-5 py-3.5 text-xs shadow-sm transition uppercase tracking-wider">
            Import Questions
          </Link>
        </div>
      </div>
    </div>

    <!-- Empty state -->
    <div v-if="questionnaires.length === 0" class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center shadow-sm">
      <div class="h-14 w-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
        </svg>
      </div>
      <h4 class="text-slate-900 font-bold font-display">No Questionnaires Found</h4>
      <p class="text-slate-400 text-xs mt-1 max-w-sm mx-auto font-medium">Create your first questionnaire or import your test pool from files above.</p>
    </div>

    <!-- Grid of items -->
    <div v-else class="grid gap-6 lg:grid-cols-2">
      <div v-for="questionnaire in questionnaires" :key="questionnaire.id" class="bg-white border border-slate-200/80 rounded-3xl shadow-sm hover:shadow-md hover:scale-[1.01] transition-all duration-300 p-6 flex flex-col justify-between overflow-hidden">
        <div>
          <div class="flex items-start justify-between gap-4 mb-3">
            <div>
              <h3 class="text-sm font-bold text-slate-900 font-display leading-snug truncate max-w-[200px] sm:max-w-md" :title="questionnaire.title">{{ questionnaire.title }}</h3>
              <p class="text-slate-500 text-xs leading-relaxed mt-1 line-clamp-2 font-medium">{{ questionnaire.description || 'No description provided.' }}</p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
              <span :class="questionnaire.status === 'published' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-slate-50 text-slate-600 border-slate-200'" class="px-2.5 py-0.5 text-[9px] font-extrabold uppercase rounded-full border tracking-wide">
                {{ questionnaire.status || 'draft' }}
              </span>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4 my-6">
            <div class="rounded-2xl bg-blue-50/20 border border-blue-100/10 p-4">
              <p class="text-[9px] uppercase font-bold tracking-widest text-slate-400">Questions</p>
              <p class="mt-1 text-base font-extrabold text-slate-900 font-display">{{ questionnaire.questions_count }} Items</p>
            </div>
            <div class="rounded-2xl bg-blue-50/20 border border-blue-100/10 p-4">
              <p class="text-[9px] uppercase font-bold tracking-widest text-slate-400">Time Limit</p>
              <p class="mt-1 text-base font-extrabold text-slate-900 font-display">{{ questionnaire.time_limit_minutes || 0 }} Mins</p>
            </div>
          </div>
        </div>

        <div class="flex gap-2.5 justify-end pt-4 border-t border-slate-100 mt-2">
          <button @click="deleteQuestionnaire(questionnaire.id)" class="rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100/60 px-4 py-2.5 text-xs font-bold text-rose-600 transition uppercase tracking-wider">
            Delete
          </button>
          <Link :href="route('examiner.questionnaires.edit', questionnaire.id)" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition uppercase tracking-wider">
            Edit
          </Link>
          <Link :href="route('examiner.questionnaires.show', questionnaire.id)" class="rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-blue-500/10 transition uppercase tracking-wider">
            Open
          </Link>
        </div>
      </div>
    </div>
  </ExaminerLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import ExaminerLayout from '@/Components/ExaminerLayout.vue'

const props = defineProps({
  user: Object,
  questionnaires: Array,
})

const deleteQuestionnaire = (id) => {
  if (!confirm('Are you sure you want to delete this questionnaire? All associated attempts and assignments will be deleted.')) {
    return
  }
  router.delete(route('examiner.questionnaires.destroy', id), {
    preserveScroll: true,
  })
}
</script>