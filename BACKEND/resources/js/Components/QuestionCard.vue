<template>
  <div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-start mb-4">
      <div>
        <span class="text-sm font-medium text-gray-500">
          Question {{ questionNumber }}
          <span v-if="totalQuestions">of {{ totalQuestions }}</span>
        </span>
        <span class="ml-2 px-2 py-1 text-xs rounded-full"
              :class="getQuestionTypeBadge(question.type)">
          {{ question.type.replace('_', ' ') }}
        </span>
      </div>
      <span class="text-sm text-gray-500">{{ question.points }} points</span>
    </div>

    <div class="prose max-w-none mb-6">
      <p>{{ question.text }}</p>
    </div>

    <!-- Single Choice -->
    <div v-if="question.type === 'single_choice'" class="space-y-3">
      <div v-for="option in question.options" :key="option.id">
        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50"
               :class="{ 'border-indigo-500 bg-indigo-50': response?.selected_options?.includes(option.id) }">
          <input
            type="radio"
            :name="'question_' + question.id"
            :value="option.id"
            :checked="response?.selected_options?.includes(option.id)"
            @change="selectSingleOption(option.id)"
            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500"
          />
          <span class="ml-3">{{ option.text }}</span>
        </label>
      </div>
    </div>

    <!-- Multiple Choice -->
    <div v-if="question.type === 'multiple_choice'" class="space-y-3">
      <div class="text-sm text-gray-500 mb-2">Select all that apply</div>
      <div v-for="option in question.options" :key="option.id">
        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50"
               :class="{ 'border-indigo-500 bg-indigo-50': response?.selected_options?.includes(option.id) }">
          <input
            type="checkbox"
            :value="option.id"
            :checked="response?.selected_options?.includes(option.id)"
            @change="toggleOption(option.id)"
            class="h-4 w-4 text-indigo-600 rounded focus:ring-indigo-500"
          />
          <span class="ml-3">{{ option.text }}</span>
        </label>
      </div>
    </div>

    <!-- Free Text -->
    <div v-if="question.type === 'free_text'">
      <textarea
        v-model="textResponse"
        rows="6"
        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        :placeholder="'Enter your answer...' + (question.min_words ? ' (Minimum ' + question.min_words + ' words)' : '')"
        @input="updateTextResponse"
      ></textarea>
      <div class="flex justify-between mt-2">
        <span class="text-sm text-gray-500">
          Word count: {{ wordCount }}
        </span>
        <span v-if="question.max_words" class="text-sm text-gray-500">
          Max: {{ question.max_words }} words
        </span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  question: Object,
  questionNumber: Number,
  totalQuestions: Number,
  response: Object,
})

const emit = defineEmits(['update-response'])

const textResponse = ref(props.response?.text_response || '')

const wordCount = computed(() => {
  return textResponse.value ? textResponse.value.trim().split(/\s+/).length : 0
})

const selectSingleOption = (optionId) => {
  emit('update-response', props.question.id, {
    selected_options: [optionId],
    question_type: props.question.type
  })
}

const toggleOption = (optionId) => {
  let selectedOptions = [...(props.response?.selected_options || [])]
  const index = selectedOptions.indexOf(optionId)
  
  if (index > -1) {
    selectedOptions.splice(index, 1)
  } else {
    selectedOptions.push(optionId)
  }
  
  emit('update-response', props.question.id, {
    selected_options: selectedOptions,
    question_type: props.question.type
  })
}

const updateTextResponse = () => {
  emit('update-response', props.question.id, {
    text_response: textResponse.value,
    question_type: props.question.type
  })
}

const getQuestionTypeBadge = (type) => {
  const badges = {
    'single_choice': 'bg-blue-100 text-blue-800',
    'multiple_choice': 'bg-purple-100 text-purple-800',
    'free_text': 'bg-green-100 text-green-800',
  }
  return badges[type] || 'bg-gray-100 text-gray-800'
}
</script>