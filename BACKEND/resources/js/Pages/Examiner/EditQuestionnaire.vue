<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <div class="flex items-center gap-10">
            <h1 class="text-xl font-bold text-gray-800">Examiner Panel</h1>
            <div class="hidden md:flex items-center space-x-3">
              <Link :href="route('examiner.dashboard')" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">Dashboard</Link>
              <Link :href="route('examiner.questionnaires')" class="px-3 py-2 rounded-md text-sm font-medium bg-indigo-100 text-indigo-700">Questionnaires</Link>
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
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 class="text-2xl font-semibold text-slate-900">Edit questionnaire</h2>
            <p class="mt-2 text-slate-600">Update the questionnaire details and scheduling information.</p>
          </div>
          <Link :href="route('examiner.questionnaires')" class="inline-flex items-center justify-center rounded-2xl bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-200">Back to list</Link>
        </div>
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
              {{ form.processing ? 'Saving...' : 'Save changes' }}
            </button>
          </div>
        </div>
      </form>

      <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8 mt-8">
        <h3 class="text-xl font-semibold text-slate-900">Current questions</h3>
        <p class="mt-2 text-sm text-slate-500">Questions cannot be edited here yet, but you can update the questionnaire metadata.</p>
        <ol class="mt-6 space-y-4">
          <li v-for="question in questionnaire.questions" :key="question.id" class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <div class="flex items-start justify-between gap-4">
              <div>
                <p class="font-semibold text-slate-900">{{ question.text }}</p>
                <p class="mt-2 text-sm text-slate-500">Type: {{ question.type }}</p>
              </div>
              <div class="text-sm text-slate-600">Points: {{ question.points || 0 }}</div>
            </div>
            <div v-if="question.options && question.options.length" class="mt-4 grid gap-2">
              <div v-for="option in question.options" :key="option.id" class="text-sm text-slate-700">• {{ option.text }}</div>
            </div>
          </li>
        </ol>
      </div>
    </main>
  </div>
</template>

<script setup>
import { Link, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
  questionnaire: Object,
})

const form = useForm({
  title: props.questionnaire.title || '',
  description: props.questionnaire.description || '',
  instructions: props.questionnaire.instructions || '',
  time_limit_minutes: props.questionnaire.time_limit_minutes || 30,
  available_from: props.questionnaire.available_from ? props.questionnaire.available_from.substring(0, 16) : '',
  available_until: props.questionnaire.available_until ? props.questionnaire.available_until.substring(0, 16) : '',
  status: props.questionnaire.status || 'draft',
  passing_score: props.questionnaire.passing_score || 0,
})

const submitForm = () => {
  form.put(route('examiner.questionnaires.update', props.questionnaire.id), {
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
