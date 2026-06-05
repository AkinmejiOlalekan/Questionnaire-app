<template>
  <ExaminerLayout :user="user">
    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-900 via-indigo-900 to-blue-950 p-8 md:p-12 text-white shadow-xl shadow-blue-950/10 mb-8 border border-blue-850/50">
      <!-- Glow spots -->
      <div class="absolute right-0 top-0 -translate-x-12 -translate-y-12 w-[35rem] h-[35rem] rounded-full bg-gradient-to-br from-blue-500/25 to-cyan-500/25 blur-3xl pointer-events-none"></div>
      <div class="absolute left-1/4 bottom-0 translate-y-1/3 w-80 h-80 rounded-full bg-cyan-400/15 blur-2xl pointer-events-none"></div>
      
      <div class="relative max-w-2xl">
        <span class="inline-flex rounded-full bg-blue-500/20 border border-blue-500/30 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-blue-300 mb-4 backdrop-blur-sm font-display">
          Control Panel
        </span>
        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight font-display mb-3 text-white">
          Welcome back, {{ user.first_name }}! 📝
        </h2>
        <p class="text-blue-100/80 text-xs md:text-sm max-w-lg leading-relaxed font-medium">
          Manage questionnaires, grade student submissions, and track class analytics in real-time.
        </p>
      </div>
    </div>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
      <!-- Total Questionnaires Card -->
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 hover:shadow-md hover:scale-[1.01] transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Total Questionnaires</p>
            <p class="text-2xl font-extrabold text-slate-800 font-display mt-1.5">{{ stats.total_questionnaires }}</p>
          </div>
          <div class="bg-blue-50/80 text-blue-600 rounded-xl p-3 shadow-inner border border-blue-100/50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Total Questions Card -->
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 hover:shadow-md hover:scale-[1.01] transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Total Questions</p>
            <p class="text-2xl font-extrabold text-slate-800 font-display mt-1.5">{{ stats.total_questions }}</p>
          </div>
          <div class="bg-emerald-50/80 text-emerald-600 rounded-xl p-3 shadow-inner border border-emerald-100/50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Pending Grading Card -->
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 hover:shadow-md hover:scale-[1.01] transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Pending Grading</p>
            <p class="text-2xl font-extrabold text-rose-600 font-display mt-1.5">{{ stats.pending_grading }}</p>
          </div>
          <div class="bg-rose-50/80 text-rose-600 rounded-xl p-3 shadow-inner border border-rose-100/50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Active Students Card -->
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 hover:shadow-md hover:scale-[1.01] transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Active Students</p>
            <p class="text-2xl font-extrabold text-slate-800 font-display mt-1.5">{{ stats.active_students }}</p>
          </div>
          <div class="bg-amber-50/80 text-amber-600 rounded-xl p-3 shadow-inner border border-amber-100/50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-10">
      <h3 class="text-sm font-bold text-slate-900 font-display uppercase tracking-wider mb-5">Quick Operations</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <button @click="createQuestionnaire" class="group bg-white border border-slate-200/85 hover:border-blue-500/80 p-5 rounded-2xl shadow-sm hover:shadow transition duration-200 text-center flex flex-col items-center">
          <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-100/50 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
            </svg>
          </div>
          <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Create Quiz</span>
        </button>

        <button @click="importQuestions" class="group bg-white border border-slate-200/85 hover:border-emerald-500/80 p-5 rounded-2xl shadow-sm hover:shadow transition duration-200 text-center flex flex-col items-center">
          <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100/50 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
            </svg>
          </div>
          <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Import Files</span>
        </button>

        <button @click="gradeSubmissions" class="group bg-white border border-slate-200/85 hover:border-amber-500/80 p-5 rounded-2xl shadow-sm hover:shadow transition duration-200 text-center flex flex-col items-center">
          <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-100/50 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
          </div>
          <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Grading Queue</span>
        </button>

        <button @click="viewReports" class="group bg-white border border-slate-200/85 hover:border-purple-500/80 p-5 rounded-2xl shadow-sm hover:shadow transition duration-200 text-center flex flex-col items-center">
          <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 border border-purple-100/50 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
          </div>
          <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Reports Log</span>
        </button>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="mb-10">
      <h3 class="text-sm font-bold text-slate-900 font-display uppercase tracking-wider mb-5">Recent Submissions Activity</h3>
      <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div v-if="recentActivities.length === 0" class="p-8 text-center text-slate-400 font-semibold text-xs uppercase tracking-wider">
          No recent activity to display.
        </div>
        <div v-else class="divide-y divide-slate-100">
          <div v-for="activity in recentActivities" :key="activity.id" class="p-5 hover:bg-slate-50/50 transition duration-150">
            <div class="flex justify-between items-center gap-4">
              <div>
                <p class="text-xs font-bold text-slate-800 font-display">{{ activity.description }}</p>
                <p class="text-[10px] text-slate-400 mt-1 font-semibold">{{ formatDateTime(activity.created_at) }}</p>
              </div>
              <span :class="activity.type === 'submission' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-blue-50 text-blue-800 border-blue-100'" class="px-2.5 py-0.5 text-[9px] font-bold rounded-full border uppercase tracking-wider">
                {{ activity.type === 'submission' ? 'Submission' : 'Grading' }}
              </span>
            </div>
          </div>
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
    stats: Object,
    recentActivities: Array
})

const formatDateTime = (date) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleString(undefined, {
      dateStyle: 'medium',
      timeStyle: 'short'
    })
}

const createQuestionnaire = () => {
    router.visit('/examiner/questionnaires/create')
}

const importQuestions = () => {
    router.visit('/examiner/questions/import')
}

const gradeSubmissions = () => {
    router.visit('/examiner/grading')
}

const viewReports = () => {
    router.visit('/examiner/reports')
}
</script>