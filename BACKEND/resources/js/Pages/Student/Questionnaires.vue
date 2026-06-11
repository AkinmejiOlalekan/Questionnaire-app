<template>
  <StudentLayout :user="user">
    <!-- Header Hero banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 p-8 text-white shadow-lg shadow-blue-900/15 mb-8 border border-blue-600/35">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-400/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative max-w-xl">
        <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">My Questionnaires</h2>
        <p class="text-blue-100/80 text-xs md:text-sm font-medium leading-relaxed">
          Browse and start active questionnaires assigned to your profile, or review completed attempts.
        </p>
      </div>
    </div>

    <!-- Questionnaires List -->
    <div v-if="questionnaires.length === 0" class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center shadow-sm">
      <div class="h-14 w-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
        </svg>
      </div>
      <h4 class="text-slate-900 font-bold font-display">No Assigned Questionnaires</h4>
      <p class="text-slate-400 text-xs mt-1 max-w-sm mx-auto font-medium">You do not have any questionnaires assigned to your account yet. Contact your course instructor.</p>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="questionnaire in questionnaires" :key="questionnaire.id" class="bg-white border border-slate-200/80 rounded-2xl shadow-sm hover:shadow-md hover:scale-[1.01] transition-all duration-300 flex flex-col justify-between overflow-hidden">
        <div class="p-6">
          <div class="flex justify-between items-start mb-4">
            <h4 class="text-sm font-bold text-slate-900 font-display leading-snug truncate max-w-[70%]" :title="questionnaire.title">{{ questionnaire.title }}</h4>
            <span 
              :class="{
                'bg-emerald-50 text-emerald-700 border-emerald-100': questionnaire.availability_status === 'available',
                'bg-blue-50 text-blue-700 border-blue-100': questionnaire.availability_status === 'upcoming',
                'bg-rose-50 text-rose-700 border-rose-100': questionnaire.availability_status === 'closed',
                'bg-slate-50 text-slate-700 border-slate-100': questionnaire.availability_status === 'draft',
              }" 
              class="px-2 py-0.5 text-[9px] font-extrabold uppercase rounded-full border tracking-wide"
            >
              <span v-if="questionnaire.availability_status === 'available'">Available</span>
              <span v-else-if="questionnaire.availability_status === 'upcoming'">Upcoming</span>
              <span v-else-if="questionnaire.availability_status === 'closed'">Closed</span>
              <span v-else>Draft</span>
            </span>
          </div>
          <p class="text-slate-500 text-xs leading-relaxed line-clamp-2 mb-6 font-medium">{{ questionnaire.description || 'No description provided.' }}</p>
          
          <div class="space-y-2 border-t border-slate-100 pt-4 text-xs font-bold text-slate-500">
            <div class="flex justify-between">
              <span>Questions</span>
              <span class="text-slate-900 font-display">{{ questionnaire.total_questions }}</span>
            </div>
            <div class="flex justify-between">
              <span>Time Limit</span>
              <span class="text-slate-900 font-display">{{ questionnaire.time_limit_minutes }} mins</span>
            </div>
            <div class="flex justify-between">
              <span>Attempts Remaining</span>
              <span class="text-slate-900 font-display">{{ questionnaire.attempts_used }} / {{ questionnaire.max_attempts }}</span>
            </div>
            <div v-if="questionnaire.available_from" class="flex justify-between">
              <span>Start Date & Time</span>
              <span class="text-slate-900 font-display">{{ formatDateTime(questionnaire.available_from) }}</span>
            </div>
            <div v-if="questionnaire.due_date" class="flex justify-between text-rose-600 font-bold">
              <span>Due Date & Time</span>
              <span class="font-display">{{ formatDateTime(questionnaire.due_date) }}</span>
            </div>
          </div>
        </div>

        <div class="px-6 pb-6 bg-blue-50/20 border-t border-blue-100/20 pt-4">
          <button 
            v-if="questionnaire.can_attempt"
            @click="startQuestionnaire(questionnaire.id)"
            :disabled="starting"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-xs transition duration-200 flex items-center justify-center gap-1.5 shadow-sm shadow-blue-500/10 disabled:opacity-50 tracking-wider uppercase"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ starting && startingId === questionnaire.id ? 'Starting...' : (questionnaire.has_in_progress ? 'Resume Assessment' : 'Start Assessment') }}</span>
          </button>
          
          <button 
            v-else-if="questionnaire.has_attempts"
            @click="viewResults"
            class="w-full bg-slate-900 hover:bg-slate-950 text-white font-bold py-2.5 rounded-xl text-xs transition duration-200 flex items-center justify-center gap-1.5 tracking-wider uppercase"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            <span>View Results</span>
          </button>
          
          <button 
            v-else
            disabled
            class="w-full bg-slate-100 text-slate-400 font-bold py-2.5 rounded-xl text-xs cursor-not-allowed tracking-wider uppercase border border-slate-200"
          >
            <span v-if="questionnaire.availability_status === 'upcoming'">Upcoming</span>
            <span v-else-if="questionnaire.availability_status === 'closed'">Closed</span>
            <span v-else-if="questionnaire.availability_status === 'draft'">Draft Mode</span>
            <span v-else>Not Available</span>
          </button>
        </div>
      </div>
    </div>
  </StudentLayout>
</template>

<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import StudentLayout from '@/Components/StudentLayout.vue'

const props = defineProps({
  user: Object,
  questionnaires: Array
})

const starting = ref(false)
const startingId = ref(null)

const startQuestionnaire = (id) => {
  starting.value = true
  startingId.value = id
  
  router.post('/student/attempts/start', {
    questionnaire_id: id
  }, {
    onSuccess: () => {
      starting.value = false
      startingId.value = null
    },
    onError: (errors) => {
      starting.value = false
      startingId.value = null
      const firstError = Object.values(errors || {})[0]
      const errorMessage = errors?.message || (Array.isArray(firstError) ? firstError[0] : firstError) || 'Failed to start questionnaire'
      alert(errorMessage)
    }
  })
}

const viewResults = () => {
  router.visit('/student/results')
}

const formatDateTime = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleString(undefined, {
    dateStyle: 'medium',
    timeStyle: 'short'
  })
}
</script>