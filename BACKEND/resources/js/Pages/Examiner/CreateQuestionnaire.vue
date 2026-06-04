<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <div class="flex items-center gap-10">
            <h1 class="text-xl font-bold text-gray-800">Examiner Panel</h1>
            <div class="hidden md:flex items-center space-x-3">
              <Link :href="route('examiner.dashboard')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Dashboard</Link>
              <Link :href="route('examiner.questionnaires')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Questionnaires</Link>
              <Link :href="route('examiner.questions')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Question Bank</Link>
              <Link :href="route('examiner.grading')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Grading Queue</Link>
              <Link :href="route('examiner.reports')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Reports</Link>
            </div>
          </div>
          <div class="flex items-center gap-4">
            <div class="text-right">
              <p class="text-sm font-medium text-gray-900">{{ user.first_name }} {{ user.last_name }}</p>
              <p class="text-xs text-gray-500">Examiner</p>
            </div>
            <button @click="logout" class="px-4 py-2 rounded-md bg-red-600 text-white text-sm font-semibold hover:bg-red-700">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8 mb-8">
        <h2 class="text-2xl font-semibold text-slate-900">Create new questionnaire</h2>
        <p class="mt-2 text-slate-600">Build a questionnaire with timing, scoring, and access controls for your students.</p>
      </div>

      <form @submit.prevent="submitForm" class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8 space-y-6">
        <div>
          <label class="block text-sm font-medium text-slate-700">Title</label>
          <input type="text" v-model="form.title" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
          <p v-if="form.errors.title" class="mt-1 text-sm text-rose-600">{{ form.errors.title }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700">Description</label>
          <textarea v-model="form.description" rows="4" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none"></textarea>
          <p v-if="form.errors.description" class="mt-1 text-sm text-rose-600">{{ form.errors.description }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700">Instructions</label>
          <textarea v-model="form.instructions" rows="4" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none"></textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="block text-sm font-medium text-slate-700">Time limit (minutes)</label>
            <input type="number" min="1" v-model="form.time_limit_minutes" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
            <p v-if="form.errors.time_limit_minutes" class="mt-1 text-sm text-rose-600">{{ form.errors.time_limit_minutes }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Passing score</label>
            <input type="number" min="0" step="0.1" v-model="form.passing_score" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
            <p v-if="form.errors.passing_score" class="mt-1 text-sm text-rose-600">{{ form.errors.passing_score }}</p>
          </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
          <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <p class="text-sm font-semibold text-slate-900">Questions</p>
              <p class="mt-1 text-sm text-slate-500">Add the items students will answer in this questionnaire.</p>
            </div>
            <button type="button" @click="addQuestion" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Add question</button>
          </div>

          <div class="mt-6 space-y-4 max-h-[calc(100vh-28rem)] overflow-y-auto pr-2">
            <div v-if="form.questions.length === 0" class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">
              Start by adding a question. For choice questions, add options and mark the correct answer.
            </div>

            <details v-for="(question, index) in form.questions" :key="index" class="rounded-3xl border border-slate-200 bg-white overflow-hidden">
              <summary class="flex cursor-pointer items-center justify-between gap-4 bg-slate-100 px-6 py-4 text-left text-sm font-semibold text-slate-900 transition hover:bg-slate-200">
                <div>
                  <div>Question {{ index + 1 }}</div>
                  <div class="mt-1 text-xs text-slate-500">{{ question.type.replace('_', ' ') }} · {{ question.points || 0 }} points</div>
                </div>
                <button type="button" @click.stop="removeQuestion(index)" class="rounded-2xl border border-rose-200 bg-white px-3 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Remove</button>
              </summary>

              <div class="space-y-4 border-t border-slate-200 px-6 py-6">
                <div class="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label class="block text-sm font-medium text-slate-700">Question type</label>
                    <select v-model="question.type" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none">
                      <option value="single_choice">Single choice</option>
                      <option value="multiple_choice">Multiple choice</option>
                      <option value="free_text">Free text</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-slate-700">Points</label>
                    <input type="number" min="0" step="0.5" v-model.number="question.points" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700">Question text</label>
                  <textarea v-model="question.text" rows="3" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none"></textarea>
                </div>

                <div v-if="question.type !== 'free_text'" class="space-y-4">
                  <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-700">Options</p>
                    <button type="button" @click="addOption(question)" class="rounded-2xl bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Add option</button>
                  </div>
                  <div class="space-y-3">
                    <div v-for="(option, optionIndex) in question.options" :key="optionIndex" class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                      <div class="flex items-start justify-between gap-3">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                          <input
                            v-if="question.type === 'single_choice'"
                            type="radio"
                            :name="`correct-${index}`"
                            :checked="option.is_correct"
                            @change="markCorrectOption(question, optionIndex)"
                            class="h-4 w-4 text-indigo-600 border-slate-300 focus:ring-indigo-500"
                          />
                          <input
                            v-else
                            type="checkbox"
                            v-model="option.is_correct"
                            class="h-4 w-4 text-indigo-600 border-slate-300 focus:ring-indigo-500"
                          />
                          <span class="text-sm">Correct</span>
                        </label>
                        <button type="button" @click="removeOption(question, optionIndex)" class="text-rose-600 text-sm hover:underline">Remove option</button>
                      </div>
                      <input
                        type="text"
                        v-model="option.text"
                        placeholder="Option text"
                        class="mt-3 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none"
                      />
                    </div>
                  </div>
                </div>

                <div v-if="question.type === 'free_text'" class="space-y-2">
                  <label class="block text-sm font-medium text-slate-700">Reference answer</label>
                  <textarea v-model="question.reference_answer" rows="2" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none"></textarea>
                </div>
              </div>
            </details>
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="block text-sm font-medium text-slate-700">Available from</label>
            <input type="datetime-local" v-model="form.available_from" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Available until</label>
            <input type="datetime-local" v-model="form.available_until" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="block text-sm font-medium text-slate-700">Status</label>
            <select v-model="form.status" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none">
              <option value="draft">Draft</option>
              <option value="published">Published</option>
            </select>
          </div>
          <div class="flex items-end">
            <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 disabled:opacity-50" :disabled="form.processing">
              {{ form.processing ? 'Saving...' : 'Save Questionnaire' }}
            </button>
          </div>
        </div>
      </form>
    </main>
  </div>
</template>

<script setup>
import { Link, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
})

const form = useForm({
  title: '',
  description: '',
  instructions: '',
  time_limit_minutes: 30,
  available_from: '',
  available_until: '',
  status: 'draft',
  passing_score: 0,
  questions: [],
})

const addQuestion = () => {
  form.questions.push({
    type: 'single_choice',
    text: '',
    points: 1,
    options: [
      { text: '', is_correct: false },
      { text: '', is_correct: false },
    ],
    reference_answer: '',
  })
}

const removeQuestion = (index) => {
  form.questions.splice(index, 1)
}

const addOption = (question) => {
  question.options.push({ text: '', is_correct: false })
}

const removeOption = (question, optionIndex) => {
  question.options.splice(optionIndex, 1)
}

const markCorrectOption = (question, optionIndex) => {
  question.options.forEach((option, currentIndex) => {
    option.is_correct = currentIndex === optionIndex
  })
}

const submitForm = () => {
  form.post(route('examiner.questionnaires.store'), {
    preserveScroll: true,
    onSuccess: () => {
      router.visit(route('examiner.questionnaires'))
    },
  })
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => router.visit('/'),
  })
}
</script>