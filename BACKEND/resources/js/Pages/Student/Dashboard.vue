<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <h1 class="text-xl font-bold text-gray-800">Questionnaire App</h1>
            <div class="ml-10 flex space-x-4">
              <a href="/student/dashboard" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                Dashboard
              </a>
              <a href="/student/questionnaires" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                My Questionnaires
              </a>
              <a href="/student/results" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                My Results
              </a>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <div class="relative">
              <button @click="showProfileMenu = !showProfileMenu" class="flex items-center space-x-2 focus:outline-none">
                <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center">
                  <span class="text-white text-sm font-bold">{{ user.first_name.charAt(0) }}{{ user.last_name.charAt(0) }}</span>
                </div>
                <span class="text-gray-700">{{ user.first_name }} {{ user.last_name }}</span>
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </button>
              
              <div v-if="showProfileMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                <a href="/student/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile Settings</a>
                <button @click="logout" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Logout</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold mb-2">Welcome back, {{ user.first_name }}! 👋</h2>
        <p class="text-indigo-100">Track your progress, complete questionnaires, and improve your scores.</p>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm">Total Questionnaires</p>
              <p class="text-2xl font-bold text-gray-800">{{ stats.total_questionnaires }}</p>
            </div>
            <div class="bg-blue-100 rounded-full p-3">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm">Completed</p>
              <p class="text-2xl font-bold text-gray-800">{{ stats.completed }}</p>
            </div>
            <div class="bg-green-100 rounded-full p-3">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm">Average Score</p>
              <p class="text-2xl font-bold text-gray-800">{{ stats.average_score }}%</p>
            </div>
            <div class="bg-yellow-100 rounded-full p-3">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Available Questionnaires -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Available Questionnaires</h3>
        <a href="/student/questionnaires" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View All →</a>
      </div>

      <div v-if="availableQuestionnaires.length === 0" class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
        </svg>
        <p class="text-gray-500 text-lg">No questionnaires available at the moment.</p>
        <p class="text-gray-400 text-sm mt-2">Check back later or contact your administrator.</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="questionnaire in availableQuestionnaires" :key="questionnaire.id" class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
          <div class="p-6">
            <div class="flex justify-between items-start mb-4">
              <h4 class="text-lg font-semibold text-gray-800">{{ questionnaire.title }}</h4>
              <span :class="questionnaire.is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="px-2 py-1 text-xs rounded-full">
                {{ questionnaire.is_available ? 'Available' : 'Not Available' }}
              </span>
            </div>
            <p class="text-gray-600 text-sm mb-4">{{ questionnaire.description || 'No description provided' }}</p>
            
            <div class="space-y-2 text-sm mb-4">
              <div class="flex justify-between">
                <span class="text-gray-500">Questions:</span>
                <span class="font-medium">{{ questionnaire.total_questions }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Time Limit:</span>
                <span class="font-medium">{{ questionnaire.time_limit_minutes }} minutes</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Attempts:</span>
                <span class="font-medium">{{ questionnaire.attempts_used }} / {{ questionnaire.max_attempts }}</span>
              </div>
            </div>

            <button 
              v-if="questionnaire.can_attempt"
              @click="startQuestionnaire(questionnaire.id)"
              :disabled="starting"
              class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition disabled:opacity-50"
            >
              <span v-if="starting && startingId === questionnaire.id">Starting...</span>
              <span v-else>Start Questionnaire</span>
            </button>
            
            <button 
              v-else-if="questionnaire.has_attempts"
              @click="viewResults(questionnaire.id)"
              class="w-full bg-gray-600 text-white py-2 rounded-lg hover:bg-gray-700 transition"
            >
              View Results
            </button>
            
            <button 
              v-else
              disabled
              class="w-full bg-gray-300 text-gray-500 py-2 rounded-lg cursor-not-allowed"
            >
              Not Available
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Results -->
    <div v-if="recentResults.length > 0" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Recent Results</h3>
        <a href="/student/results" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">View All →</a>
      </div>

      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Questionnaire</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Completed</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="result in recentResults" :key="result.id" class="hover:bg-gray-50 cursor-pointer" @click="viewDetailedResult(result.id)">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ result.questionnaire_title }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ result.score }}%</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span :class="getGradeClass(result.score)" class="px-2 py-1 text-xs rounded-full">
                  {{ getGrade(result.score) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDateTime(result.completed_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span :class="result.status === 'passed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="px-2 py-1 text-xs rounded-full">
                  {{ result.status === 'passed' ? 'Passed' : 'Failed' }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Confirmation Modal -->
    <div v-if="showConfirmModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg max-w-md w-full mx-4">
        <div class="p-6">
          <h3 class="text-lg font-semibold mb-4">Start Questionnaire</h3>
          <p class="text-gray-600 mb-4">Are you ready to start "{{ selectedQuestionnaireTitle }}"?</p>
          <div class="bg-yellow-50 p-3 rounded-lg mb-4">
            <p class="text-sm text-yellow-800">⚠️ Important Notes:</p>
            <ul class="text-sm text-yellow-700 mt-2 list-disc list-inside">
              <li>Time limit: {{ selectedTimeLimit }} minutes</li>
              <li>You cannot pause the timer once started</li>
              <li>Your progress will be auto-saved</li>
            </ul>
          </div>
          <div class="flex justify-end space-x-3">
            <button @click="showConfirmModal = false" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Cancel</button>
            <button @click="confirmStart" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Start Now</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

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

const showProfileMenu = ref(false)
const showConfirmModal = ref(false)
const starting = ref(false)
const startingId = ref(null)
const selectedQuestionnaireId = ref(null)
const selectedQuestionnaireTitle = ref('')
const selectedTimeLimit = ref(0)

const getGradeClass = (score) => {
    if (score >= 70) return 'bg-green-100 text-green-800'
    if (score >= 50) return 'bg-yellow-100 text-yellow-800'
    return 'bg-red-100 text-red-800'
}

const getGrade = (score) => {
    if (score >= 70) return 'Excellent'
    if (score >= 60) return 'Good'
    if (score >= 50) return 'Average'
    return 'Poor'
}

const formatDateTime = (date) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleString()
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
            alert(errors.message || 'Failed to start questionnaire')
        }
    })
}

const viewResults = (id) => {
    window.location.href = `/student/results`
}

const viewDetailedResult = (id) => {
    window.location.href = `/student/results`
}

const logout = () => {
    router.post('/logout', {}, {
        onSuccess: () => {
            window.location.href = '/'
        }
    })
}
</script>