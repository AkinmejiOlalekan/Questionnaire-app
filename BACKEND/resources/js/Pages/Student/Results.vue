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
              <a href="/student/questionnaires" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">My Questionnaires</a>
              <a href="/student/results" class="px-3 py-2 rounded-md text-sm font-medium bg-indigo-100 text-indigo-700">My Results</a>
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
        <h2 class="text-3xl font-bold mb-2">My Results</h2>
        <p class="text-indigo-100">View your completed questionnaires and scores</p>
      </div>
    </div>

    <!-- Results Table -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div v-if="attempts.length === 0" class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <p class="text-gray-500 text-lg">No results available yet</p>
        <p class="text-gray-400 text-sm mt-2">Complete some questionnaires to see your results here</p>
      </div>

      <div v-else class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Questionnaire</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed Date</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="attempt in attempts" :key="attempt.id" class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900">{{ attempt.questionnaire_title }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="text-sm font-semibold">{{ attempt.score }}%</div>
                <div class="w-24 h-2 bg-gray-200 rounded-full mt-1">
                  <div class="h-2 rounded-full" :class="attempt.score >= 70 ? 'bg-green-600' : attempt.score >= 50 ? 'bg-yellow-600' : 'bg-red-600'" :style="{ width: attempt.score + '%' }"></div>
                </div>
              </td>
              <td class="px-6 py-4">
                <span :class="attempt.passed ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="px-2 py-1 text-xs rounded-full">
                  {{ attempt.passed ? 'Passed' : 'Failed' }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500">
                {{ formatDate(attempt.completed_at) }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3'

const props = defineProps({
  user: {
    type: Object,
    required: true,
  },
  attempts: {
    type: Array,
    default: () => [],
  },
})

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => {
      window.location.href = '/'
    },
  })
}
</script>
