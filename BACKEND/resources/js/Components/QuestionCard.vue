<template>
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 md:p-8 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6 pb-4 border-b border-slate-100">
      <div class="flex items-center gap-2.5">
        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider font-display">
          Question {{ questionNumber }}
          <span v-if="totalQuestions">of {{ totalQuestions }}</span>
        </span>
        <span class="inline-flex px-2.5 py-0.5 text-[10px] font-bold uppercase rounded-full border"
              :class="getQuestionTypeBadge(question.type)">
          {{ question.type.replace('_', ' ') }}
        </span>
      </div>
      <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-bold text-slate-600 font-display">
        {{ question.points }} {{ question.points === 1 ? 'Point' : 'Points' }}
      </span>
    </div>

    <div class="mb-8">
      <h3 class="text-lg font-bold text-slate-900 leading-relaxed font-display">
        {{ question.text }}
      </h3>
    </div>

    <!-- Single Choice -->
    <div v-if="question.type === 'single_choice'" class="space-y-3">
      <div v-for="option in question.options" :key="option.id">
        <label class="flex items-center p-4 border rounded-2xl cursor-pointer hover:bg-slate-50/50 transition-all duration-150"
               :class="response?.selected_options?.includes(option.id) ? 'border-blue-600 bg-blue-50/30 ring-1 ring-blue-500/10' : 'border-slate-200/80 bg-white'">
          <input
            type="radio"
            :name="'question_' + question.id"
            :value="option.id"
            :checked="response?.selected_options?.includes(option.id)"
            @change="selectSingleOption(option.id)"
            class="h-4.5 w-4.5 text-blue-600 focus:ring-blue-500/20 border-slate-300"
          />
          <span class="ml-3 text-sm font-semibold text-slate-700">{{ option.text }}</span>
        </label>
      </div>
    </div>

    <!-- Multiple Choice -->
    <div v-if="question.type === 'multiple_choice'" class="space-y-3">
      <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 px-1">Select all that apply</div>
      <div v-for="option in question.options" :key="option.id">
        <label class="flex items-center p-4 border rounded-2xl cursor-pointer hover:bg-slate-50/50 transition-all duration-150"
               :class="response?.selected_options?.includes(option.id) ? 'border-blue-600 bg-blue-50/30 ring-1 ring-blue-500/10' : 'border-slate-200/80 bg-white'">
          <input
            type="checkbox"
            :value="option.id"
            :checked="response?.selected_options?.includes(option.id)"
            @change="toggleOption(option.id)"
            class="h-4.5 w-4.5 text-blue-600 rounded focus:ring-blue-500/20 border-slate-300"
          />
          <span class="ml-3 text-sm font-semibold text-slate-700">{{ option.text }}</span>
        </label>
      </div>
    </div>

    <!-- Free Text -->
    <div v-if="question.type === 'free_text'">
      <textarea
        v-model="textResponse"
        rows="6"
        class="w-full border border-slate-200 bg-slate-50/50 rounded-2xl shadow-sm p-4 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 focus:outline-none transition duration-150"
        :placeholder="'Enter your answer...' + (question.min_words ? ' (Minimum ' + question.min_words + ' words)' : '')"
        @input="updateTextResponse"
      ></textarea>
      <div class="flex justify-between mt-2 px-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
        <span>
          Word count: {{ wordCount }}
        </span>
        <span v-if="question.max_words">
          Max allowed: {{ question.max_words }} words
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
    'single_choice': 'bg-blue-50 text-blue-700 border-blue-100',
    'multiple_choice': 'bg-purple-50 text-purple-700 border-purple-100',
    'free_text': 'bg-emerald-50 text-emerald-700 border-emerald-100',
  }
  return badges[type] || 'bg-slate-50 text-slate-700 border-slate-200'
}
</script>