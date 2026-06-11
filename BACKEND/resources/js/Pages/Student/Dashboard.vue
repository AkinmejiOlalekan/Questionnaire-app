<template>
  <StudentLayout :user="user">
    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 p-6 md:p-8 text-white shadow-xl shadow-blue-900/15 mb-6 border border-blue-600/35">
      <!-- Glow spots -->
      <div class="absolute right-0 top-0 -translate-x-12 -translate-y-12 w-[35rem] h-[35rem] rounded-full bg-gradient-to-br from-blue-400/20 to-indigo-400/20 blur-3xl pointer-events-none"></div>
      <div class="absolute left-1/4 bottom-0 translate-y-1/3 w-80 h-80 rounded-full bg-blue-300/10 blur-2xl pointer-events-none"></div>
      
      <div class="relative max-w-2xl">
        <span class="inline-flex rounded-full bg-white/10 border border-white/20 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-blue-200 mb-4 backdrop-blur-sm font-display">
          Overview Portal
        </span>
        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight font-display mb-3 text-white">
          Welcome back, {{ user.first_name }}! 👋
        </h2>
        <p class="text-blue-100/90 text-xs md:text-sm max-w-lg leading-relaxed font-medium">
          Ready to demonstrate your skills? Below are your assigned assessments and active performance stats.
        </p>
      </div>
    </div>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      <!-- Total Questionnaires Card -->
      <div class="bg-white rounded-xl border-t-4 border-t-blue-700 border-x border-b border-slate-200/80 shadow-sm p-4 hover:shadow-md hover:scale-[1.01] transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Total Questionnaires</p>
            <p class="text-3xl font-extrabold text-slate-900 font-display mt-1.5">{{ stats.total_questionnaires }}</p>
          </div>
          <div class="bg-blue-50/80 text-blue-700 rounded-xl p-3 shadow-inner border border-blue-100/50 animate-pulse">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Completed Tests Card -->
      <div class="bg-white rounded-xl border-t-4 border-t-emerald-600 border-x border-b border-slate-200/80 shadow-sm p-4 hover:shadow-md hover:scale-[1.01] transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Completed Tests</p>
            <p class="text-3xl font-extrabold text-slate-900 font-display mt-1.5">{{ stats.completed }}</p>
          </div>
          <div class="bg-emerald-50/80 text-emerald-600 rounded-xl p-3 shadow-inner border border-emerald-100/50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Average Score Card -->
      <div class="bg-white rounded-xl border-t-4 border-t-amber-500 border-x border-b border-slate-200/80 shadow-sm p-4 hover:shadow-md hover:scale-[1.01] transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Average Score</p>
            <p class="text-3xl font-extrabold text-slate-900 font-display mt-1.5">{{ stats.average_score }}%</p>
          </div>
          <div class="bg-amber-50/80 text-amber-600 rounded-xl p-3 shadow-inner border border-amber-100/50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Active Questionnaires Grid -->
    <div class="mb-6">
      <div class="flex justify-between items-center mb-4">
        <div>
          <h3 class="text-lg font-bold text-slate-900 font-display uppercase tracking-wider">Active Assessments</h3>
          <p class="text-slate-500 text-xs mt-0.5">Assigned assessments open for attempts.</p>
        </div>
        <Link :href="route('student.questionnaires')" class="inline-flex items-center text-xs font-bold text-blue-600 hover:text-blue-700 transition uppercase tracking-wider">
          View All <span class="ml-1 font-sans">→</span>
        </Link>
      </div>

      <div v-if="availableQuestionnaires.length === 0" class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center shadow-sm">
        <div class="h-14 w-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
          <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
          </svg>
        </div>
        <h4 class="text-slate-900 font-bold font-display">No Available Questionnaires</h4>
        <p class="text-slate-400 text-xs mt-1 max-w-sm mx-auto font-medium">There are no questionnaires open for submission right now. Check back soon!</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div v-for="questionnaire in availableQuestionnaires" :key="questionnaire.id" class="bg-white border border-slate-200/80 rounded-xl shadow-sm hover:shadow-md hover:scale-[1.01] transition-all duration-300 flex flex-col justify-between overflow-hidden">
          <div class="p-4">
            <div class="flex justify-between items-start mb-3">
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
            <p class="text-slate-500 text-xs leading-relaxed line-clamp-2 mb-4 font-medium">{{ questionnaire.description || 'No description provided.' }}</p>
            
            <div class="space-y-1.5 border-t border-slate-100 pt-3 text-xs font-bold text-slate-500">
              <div class="flex justify-between">
                <span>Questions</span>
                <span class="text-slate-900 font-display">{{ questionnaire.total_questions }}</span>
              </div>
              <div class="flex justify-between">
                <span>Time Limit</span>
                <span class="text-slate-900 font-display">{{ questionnaire.time_limit_minutes }} mins</span>
              </div>
              <div class="flex justify-between">
                <span>Attempts</span>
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

          <div class="px-4 pb-4 bg-slate-50/50 border-t border-slate-100/50 pt-3">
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
    </div>

    <!-- Recent Results Section -->
    <div v-if="recentResults.length > 0" class="mb-6">
      <div class="flex justify-between items-center mb-4">
        <div>
          <h3 class="text-lg font-bold text-slate-900 font-display uppercase tracking-wider">Recent Scores</h3>
          <p class="text-slate-500 text-xs mt-0.5">Review your latest submitted attempt evaluations.</p>
        </div>
        <Link :href="route('student.results')" class="inline-flex items-center text-xs font-bold text-blue-600 hover:text-blue-700 transition uppercase tracking-wider">
          View All Results <span class="ml-1 font-sans">→</span>
        </Link>
      </div>

      <div class="bg-white border border-slate-200/80 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50/70">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider font-display">Questionnaire</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider font-display">Score</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider font-display">Performance</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider font-display">Completed</th>
                <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider font-display">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
              <tr 
                v-for="result in recentResults" 
                :key="result.id" 
                class="hover:bg-slate-50/50 cursor-pointer transition-colors duration-150" 
                @click="viewDetailedResult(result)"
              >
                <td class="px-4 py-3 whitespace-nowrap">
                  <button 
                    v-if="result.results_published"
                    @click.stop="openReviewModal(result)"
                    class="text-xs font-bold font-display text-blue-600 hover:text-blue-800 hover:underline text-left focus:outline-none transition duration-150"
                  >
                    {{ result.questionnaire_title }}
                  </button>
                  <div v-else class="text-xs font-bold text-slate-900 font-display">{{ result.questionnaire_title }}</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <div class="text-xs font-extrabold text-blue-600 font-display">
                    <span v-if="result.results_published">{{ result.score }}%</span>
                    <span v-else class="text-slate-400 font-bold uppercase tracking-wider">Pending</span>
                  </div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span :class="result.results_published ? getGradeClass(result.score) : 'bg-amber-50 text-amber-700 border-amber-100'" class="inline-flex items-center px-2 py-0.5 text-[9px] font-extrabold uppercase rounded-full border tracking-wide">
                    {{ result.results_published ? getGrade(result.score) : 'Pending' }}
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-500 font-semibold">
                  {{ formatDateTime(result.completed_at) }}
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span 
                    :class="result.status === 'passed' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : result.status === 'pending' ? 'bg-amber-50 text-amber-700 border-amber-100' : 'bg-rose-50 text-rose-700 border-rose-100'" 
                    class="inline-flex items-center px-2 py-0.5 text-[9px] font-extrabold rounded-full border uppercase tracking-widest"
                  >
                    {{ result.status === 'passed' ? 'Passed' : result.status === 'pending' ? 'Pending' : 'Failed' }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Start Assessment Confirmation Modal -->
    <transition name="fade">
      <div v-if="showConfirmModal" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="showConfirmModal = false">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-md w-full overflow-hidden transform transition-all duration-300 scale-100">
          <div class="p-6">
            <div class="h-12 w-12 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100/50 flex items-center justify-center mb-4">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
              </svg>
            </div>
            <h3 class="text-base font-bold text-slate-900 font-display uppercase tracking-wider">Start Assessment</h3>
            <p class="text-slate-500 text-xs leading-relaxed mt-2 font-medium">
              Are you ready to begin <strong class="text-slate-900 font-bold">"{{ selectedQuestionnaireTitle }}"</strong>? Once started, the timer cannot be paused.
            </p>
            
            <div class="bg-blue-50/50 border border-blue-100/85 rounded-2xl p-4 my-5 space-y-2.5 text-xs font-bold text-blue-900/80">
              <div class="flex items-center gap-2.5">
                <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Time Allowed: {{ selectedTimeLimit }} Minutes</span>
              </div>
              <div class="flex items-center gap-2.5">
                <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                <span>Active Webcam Monitoring Enabled</span>
              </div>
              <div class="flex items-center gap-2.5">
                <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                </svg>
                <span>Auto-Submit on lost focus (leaving page)</span>
              </div>
            </div>

            <div class="flex gap-3 justify-end pt-3 border-t border-slate-100">
              <button 
                @click="showConfirmModal = false" 
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition uppercase tracking-wider"
              >
                Cancel
              </button>
              <button 
                @click="confirmStart" 
                class="rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-xs font-bold text-white shadow-sm shadow-blue-500/10 transition uppercase tracking-wider"
              >
                Start Now
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- Detailed Results Review Modal -->
    <transition name="fade">
      <div v-if="showReviewModal && selectedAttempt" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="closeReviewModal">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl max-w-2xl w-full flex flex-col max-h-[85vh] overflow-hidden transform transition-all duration-300 scale-100">
          
          <!-- Modal Header -->
          <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
              <h3 class="text-base font-bold text-slate-900 font-display truncate max-w-[400px] sm:max-w-md" :title="selectedAttempt.questionnaire_title">
                Review: {{ selectedAttempt.questionnaire_title }}
              </h3>
              <p class="text-slate-500 text-[10px] font-semibold uppercase mt-0.5 tracking-wider">
                Score: {{ selectedAttempt.score }}% &bull; {{ formatDateTime(selectedAttempt.completed_at) }}
              </p>
            </div>
            <button @click="closeReviewModal" class="h-8 w-8 rounded-full hover:bg-slate-200/60 flex items-center justify-center text-slate-400 hover:text-slate-600 transition">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>

          <!-- Modal Body (Scrollable) -->
          <div class="p-6 overflow-y-auto space-y-6 flex-1 bg-slate-50/20">
            <div 
              v-for="(question, index) in selectedAttempt.questions_review" 
              :key="question.id" 
              class="bg-white border rounded-2xl p-5 shadow-sm space-y-4 transition duration-200"
              :class="question.is_correct ? 'border-emerald-100/90' : 'border-rose-100/90'"
            >
              <!-- Card Header -->
              <div class="flex items-start justify-between gap-4">
                <div>
                  <span class="text-[9px] font-extrabold uppercase tracking-widest text-slate-400 font-display">
                    Question {{ index + 1 }}
                  </span>
                  <div class="flex items-center gap-1.5 mt-0.5">
                    <span 
                      v-if="question.is_correct" 
                      class="inline-flex items-center gap-0.5 px-2 py-0.5 text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-md uppercase tracking-wider"
                    >
                      ✓ Correct
                    </span>
                    <span 
                      v-else 
                      class="inline-flex items-center gap-0.5 px-2 py-0.5 text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-100 rounded-md uppercase tracking-wider"
                    >
                      ✗ Missed
                    </span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase bg-slate-50 border border-slate-200/30 px-2 py-0.5 rounded-md tracking-wider">
                      {{ question.type.replace('_', ' ') }}
                    </span>
                  </div>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-slate-600 font-display flex-shrink-0">
                  {{ question.points_earned }} / {{ question.points }} Pt
                </span>
              </div>

              <!-- Question Text -->
              <h4 class="text-sm font-bold text-slate-800 leading-relaxed">{{ question.text }}</h4>

              <!-- Single Choice / Multiple Choice Options -->
              <div v-if="question.type === 'single_choice' || question.type === 'multiple_choice'" class="grid gap-2 pt-2 border-t border-slate-100">
                <div 
                  v-for="option in question.options" 
                  :key="option.id" 
                  class="flex items-center gap-3 p-3 rounded-xl border text-xs transition font-semibold"
                  :class="[
                    option.is_correct 
                      ? 'bg-emerald-50/40 border-emerald-200/60 text-emerald-800' 
                      : (question.selected_options.includes(option.id) 
                        ? 'bg-rose-50/45 border-rose-200/60 text-rose-800' 
                        : 'bg-slate-50/30 border-slate-100 text-slate-600')
                  ]"
                >
                  <!-- Radio / Checkbox mock -->
                  <div class="h-4 w-4 rounded-md border flex items-center justify-center flex-shrink-0" 
                    :class="[
                      option.is_correct 
                        ? 'border-emerald-400 bg-emerald-100 text-emerald-800' 
                        : (question.selected_options.includes(option.id) 
                          ? 'border-rose-400 bg-rose-100 text-rose-800' 
                          : 'border-slate-300 bg-white')
                    ]"
                  >
                    <svg v-if="option.is_correct" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <svg v-else-if="question.selected_options.includes(option.id)" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                  </div>
                  
                  <span class="flex-1">{{ option.text }}</span>

                  <!-- Status badges -->
                  <div class="flex gap-1">
                    <span 
                      v-if="question.selected_options.includes(option.id)" 
                      class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-100 tracking-wider flex-shrink-0"
                    >
                      Your Choice
                    </span>
                    <span 
                      v-if="option.is_correct" 
                      class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 border border-emerald-200 tracking-wider flex-shrink-0"
                    >
                      Correct
                    </span>
                  </div>
                </div>
              </div>

              <!-- Free Text Response -->
              <div v-else-if="question.type === 'free_text'" class="grid gap-4 pt-2 border-t border-slate-100 sm:grid-cols-2">
                <!-- Student's response -->
                <div class="bg-slate-50/60 border border-slate-100 rounded-xl p-3.5">
                  <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Your Response</p>
                  <p class="text-xs font-semibold text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ question.text_response || 'No response submitted.' }}
                  </p>
                </div>

                <!-- Reference answer -->
                <div class="bg-emerald-50/25 border border-emerald-100/50 rounded-xl p-3.5">
                  <p class="text-[9px] font-bold text-emerald-600/80 uppercase tracking-wider mb-1.5">Correct / Reference Answer</p>
                  <p class="text-xs font-semibold text-emerald-800 leading-relaxed whitespace-pre-line">
                    {{ question.reference_answer || 'No reference answer provided.' }}
                  </p>
                </div>
              </div>

            </div>
          </div>

          <!-- Modal Footer -->
          <div class="p-6 border-t border-slate-100 bg-slate-50/50 flex justify-end">
            <button 
              @click="closeReviewModal" 
              class="w-full sm:w-auto rounded-2xl bg-slate-800 hover:bg-slate-900 text-white font-bold px-8 py-3.5 text-xs shadow-md shadow-slate-900/10 transition uppercase tracking-wider"
            >
              Close Review
            </button>
          </div>

        </div>
      </div>
    </transition>
  </StudentLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import StudentLayout from '@/Components/StudentLayout.vue'

const props = defineProps({
  user: {
    type: Object,
    required: true
  },
  availableQuestionnaires: {
    type: Array,
    default: () => []
  },
  recentResults: {
    type: Array,
    default: () => []
  },
  stats: {
    type: Object,
    default: () => ({
      total_questionnaires: 0,
      completed: 0,
      average_score: 0
    })
  }
})

const showConfirmModal = ref(false)
const starting = ref(false)
const startingId = ref(null)
const selectedQuestionnaireId = ref(null)
const selectedQuestionnaireTitle = ref('')
const selectedTimeLimit = ref(0)

const showReviewModal = ref(false)
const selectedAttempt = ref(null)

const openReviewModal = (attempt) => {
  selectedAttempt.value = attempt
  showReviewModal.value = true
}

const closeReviewModal = () => {
  showReviewModal.value = false
  selectedAttempt.value = null
}

const getGradeClass = (score) => {
  if (score >= 70) return 'bg-emerald-50 text-emerald-700 border-emerald-100'
  if (score >= 50) return 'bg-amber-50 text-amber-700 border-amber-100'
  return 'bg-rose-50 text-rose-700 border-rose-100'
}

const getGrade = (score) => {
  if (score >= 70) return 'Excellent'
  if (score >= 60) return 'Good'
  if (score >= 50) return 'Average'
  return 'Poor'
}

const formatDateTime = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleString(undefined, {
    dateStyle: 'medium',
    timeStyle: 'short'
  })
}

const startQuestionnaire = (id) => {
  const questionnaire = props.availableQuestionnaires.find(q => q.id === id)
  if (questionnaire) {
    selectedQuestionnaireId.value = id
    selectedQuestionnaireTitle.value = questionnaire.title
    selectedTimeLimit.value = questionnaire.time_limit_minutes
    showConfirmModal.value = true
  }
}

const confirmStart = () => {
  showConfirmModal.value = false
  starting.value = true
  startingId.value = selectedQuestionnaireId.value
  
  router.post('/student/attempts/start', {
    questionnaire_id: selectedQuestionnaireId.value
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

const viewDetailedResult = (result) => {
  if (result.results_published) {
    openReviewModal(result)
  } else {
    router.visit('/student/results')
  }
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