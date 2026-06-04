<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <h1 class="text-xl font-bold text-gray-800">Questionnaire App</h1>
            <div class="ml-10 flex space-x-4">
              <a href="/student/dashboard" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Dashboard</a>
              <a href="/student/questionnaires" class="px-3 py-2 rounded-md text-sm font-medium bg-indigo-100 text-indigo-700">My Questionnaires</a>
              <a href="/student/results" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">My Results</a>
            </div>
          </div>
          <div class="flex items-center">
            <span class="text-gray-700 mr-4">{{ user.first_name }} {{ user.last_name }}</span>
            <button @click="logout" class="text-red-600 hover:text-red-800">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold mb-2">My Questionnaires</h2>
        <p class="text-indigo-100">Browse and take your assigned questionnaires</p>
      </div>
    </div>

    <!-- Questionnaires List -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div v-if="questionnaires.length === 0" class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
        </svg>
        <p class="text-gray-500 text-lg">No questionnaires available</p>
        <p class="text-gray-400 text-sm mt-2">Check back later or contact your administrator</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="questionnaire in questionnaires" :key="questionnaire.id" class="bg-white rounded-lg shadow-md hover:shadow-lg transition">
          <div class="p-6">
            <div class="flex justify-between items-start mb-4">
              <h3 class="text-lg font-semibold text-gray-800">{{ questionnaire.title }}</h3>
              <span :class="questionnaire.is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="px-2 py-1 text-xs rounded-full">
                {{ questionnaire.is_available ? 'Available' : 'Expired' }}
              </span>
            </div>
            <p class="text-gray-600 text-sm mb-4">{{ questionnaire.description || 'No description' }}</p>
            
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
              class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition"
            >
              Start Now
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
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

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
            const errorMessage = errors?.message || Object.values(errors || {})[0]?.[0] || 'Failed to start questionnaire'
            alert(errorMessage)
        }
    })
}

const viewResults = (id) => {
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