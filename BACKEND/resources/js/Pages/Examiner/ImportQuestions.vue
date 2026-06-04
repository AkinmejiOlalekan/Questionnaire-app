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
              <Link :href="route('examiner.questions')" class="px-3 py-2 rounded-md text-sm font-medium bg-green-100 text-green-700">Question Bank</Link>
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
        <h2 class="text-2xl font-semibold text-slate-900">Import questions</h2>
        <p class="mt-2 text-slate-600">Upload questions from a supported file format so you can build questionnaires faster.</p>
      </div>

      <form @submit.prevent="submitForm" enctype="multipart/form-data" class="rounded-3xl border border-slate-200 bg-white shadow-sm p-8 space-y-6">
        <div>
          <label class="block text-sm font-medium text-slate-700">Upload a file</label>
          <input type="file" accept=".csv,.json,.docx" @change="handleFileChange" class="mt-2 block w-full text-slate-900" />
          <p v-if="form.errors.question_file" class="mt-1 text-sm text-rose-600">{{ form.errors.question_file }}</p>
          <p v-if="selectedFileName" class="mt-2 text-sm text-slate-600">Selected file: {{ selectedFileName }}</p>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
          <p class="text-sm font-semibold text-slate-900">Supported formats</p>
          <ul class="mt-3 space-y-2 text-sm text-slate-600">
            <li>• CSV — header row plus fields like <code>type</code>, <code>question_text</code>, <code>points</code>, <code>options</code>, <code>correct_options</code></li>
            <li>• DOCX — plain text blocks with one question per block, separated by blank lines</li>
          </ul>
          <p class="mt-3 text-sm text-slate-500">For DOCX, use a simple structure such as:</p>
          <pre class="mt-2 rounded-2xl bg-white p-4 text-xs text-slate-600"><code>single_choice
Question text
Option A|Option B|Option C
1
1</code></pre>
          <p class="mt-3 text-sm text-slate-500">This keeps the imported questions clear and readable for your device or cloud files.</p>
        </div>

        <div class="flex justify-end">
          <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-green-700 disabled:opacity-50" :disabled="form.processing || !selectedFile">
            {{ form.processing ? 'Importing...' : 'Import questions' }}
          </button>
        </div>
      </form>
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Link, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
})

const form = useForm({
  question_file: null,
})

const selectedFile = ref(null)
const selectedFileName = ref('')

const handleFileChange = (event) => {
  const file = event.target.files[0]
  if (!file) {
    selectedFile.value = null
    selectedFileName.value = ''
    form.question_file = null
    return
  }

  selectedFile.value = file
  selectedFileName.value = file.name
  form.question_file = file
}

const submitForm = () => {
  form.post(route('examiner.questions.import.store'), {
    preserveScroll: true,
    onSuccess: () => {
      router.visit(route('examiner.questions'))
    },
  })
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => router.visit('/'),
  })
}
</script>