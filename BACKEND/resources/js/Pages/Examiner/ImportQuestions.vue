<template>
  <ExaminerLayout :user="user">
    <!-- Compact Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 pb-5 border-b border-slate-200/80">
      <div>
        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 font-display">Import Questions 📤</h2>
        <p class="text-slate-500 text-xs font-medium mt-1">Upload questions in bulk from CSV, Excel, DOCX, or JSON formats.</p>
      </div>
      <button type="button" @click="downloadTemplate" class="inline-flex items-center justify-center rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold px-4 py-2.5 text-xs transition uppercase tracking-wider border border-blue-100/50">
        💾 Download Template
      </button>
    </div>

    <!-- 2-Column Responsive Layout -->
    <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr] items-start">
      <!-- Left Column: Import Actions Form -->
      <form @submit.prevent="submitForm" enctype="multipart/form-data" class="space-y-6">
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-6">
          <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Import Source</h3>
            <p class="text-slate-500 text-[11px] font-semibold">Configure import source and file parameters.</p>
          </div>

          <!-- Source Selector Option Cards -->
          <div class="grid gap-3 sm:grid-cols-2">
            <label class="flex items-center p-3.5 border rounded-2xl cursor-pointer hover:bg-slate-50/50 transition-all duration-150"
                   :class="importSource === 'local' ? 'border-blue-600 bg-blue-50/30 ring-1 ring-blue-500/10' : 'border-slate-200/80 bg-white'">
              <input type="radio" value="local" v-model="importSource" @change="handleSourceChange('local')" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300" />
              <span class="ml-3 text-[11px] font-bold uppercase tracking-wider text-slate-800 font-display">Local Upload</span>
            </label>

            <label class="flex items-center p-3.5 border rounded-2xl cursor-pointer hover:bg-slate-50/50 transition-all duration-150"
                   :class="importSource === 'cloud' ? 'border-blue-600 bg-blue-50/30 ring-1 ring-blue-500/10' : 'border-slate-200/80 bg-white'">
              <input type="radio" value="cloud" v-model="importSource" @change="handleSourceChange('cloud')" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300" />
              <span class="ml-3 text-[11px] font-bold uppercase tracking-wider text-slate-800 font-display">Cloud File URL</span>
            </label>
          </div>

          <!-- Local upload controls -->
          <div v-if="importSource === 'local'" class="pt-4 border-t border-slate-100">
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Select Questions File</label>
            <div class="mt-3 flex flex-wrap items-center gap-3">
              <label for="question-file" class="inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2.5 text-xs shadow-sm shadow-blue-500/10 cursor-pointer transition uppercase tracking-wider">
                Choose File
              </label>
              <span class="text-xs font-bold text-slate-600 font-display truncate max-w-xs">{{ selectedFileName || 'No file selected' }}</span>
            </div>
            <input id="question-file" type="file" accept=".csv,.txt,.json,.docx,.xlsx,.xls" @change="handleFileChange" class="hidden" />
            <p v-if="form.errors.question_file" class="mt-2 text-xs font-bold text-rose-600 font-display">{{ form.errors.question_file }}</p>
          </div>

          <!-- Cloud file controls -->
          <div v-if="importSource === 'cloud'" class="pt-4 border-t border-slate-100 space-y-3">
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Public File Link URL</label>
            <input type="url" v-model="form.question_file_url" placeholder="https://example.com/questions.csv" class="block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-xs text-slate-900 focus:border-blue-500 focus:outline-none transition duration-150" />
            <p v-if="form.errors.question_file_url" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.question_file_url }}</p>
            <p class="text-[9px] text-slate-400 font-semibold uppercase tracking-wider">Paste a publicly accessible URL to a CSV, JSON, DOCX, or Excel file.</p>
          </div>
        </div>

        <!-- Form Submit Action -->
        <div class="flex justify-end pt-2">
          <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3.5 text-xs shadow-sm shadow-blue-500/10 transition disabled:opacity-50 tracking-wider uppercase" :disabled="form.processing || (importSource === 'local' ? !selectedFile : !form.question_file_url)">
            {{ form.processing ? 'Importing...' : 'Import Questions' }}
          </button>
        </div>
      </form>

      <!-- Right Column: Supported Formats Info -->
      <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-6">
        <div>
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Supported Formats</h3>
          <p class="text-slate-500 text-[11px] font-semibold font-display">Keep your import data formatted as follows:</p>
        </div>

        <div class="space-y-4">
          <div class="p-4 rounded-2xl bg-blue-50/20 border border-blue-100/10 space-y-2">
            <h4 class="text-[11px] font-bold text-slate-800 font-display uppercase tracking-wider">Sheet / Table (CSV, XLSX)</h4>
            <p class="text-[11px] text-slate-500 font-medium leading-relaxed">
              Required headers: <code>Question</code>, <code>OptionA</code>, <code>OptionB</code>, <code>OptionC</code>, <code>OptionD</code>, <code>Answer</code>, <code>Type</code>, <code>Points</code>, <code>Explanation</code>.
            </p>
          </div>

          <div class="p-4 rounded-2xl bg-blue-50/20 border border-blue-100/10 space-y-3">
            <h4 class="text-[11px] font-bold text-slate-800 font-display uppercase tracking-wider">Structured Document (DOCX)</h4>
            <p class="text-[11px] text-slate-500 font-medium leading-relaxed">
              Separate questions with a blank line. Format lines: type, text, options (separated by |), correct option, points.
            </p>
            <div class="mt-2 bg-white border border-slate-200/70 rounded-xl p-3">
              <span class="block text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-1.5 font-display">DOCX Sample Block</span>
              <pre class="text-[10px] text-slate-650 font-mono overflow-x-auto leading-relaxed"><code>single_choice
Question text
Option A|Option B|Option C
Option A
1</code></pre>
            </div>
          </div>
        </div>
      </div>
    </div>
  </ExaminerLayout>
</template>

<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import ExaminerLayout from '@/Components/ExaminerLayout.vue'

const props = defineProps({
  user: Object,
})

const form = useForm({
  import_source: 'local',
  question_file: null,
  question_file_url: '',
})

const importSource = ref('local')
const selectedFile = ref(null)
const selectedFileName = ref('')

const handleSourceChange = (source) => {
  importSource.value = source
  form.import_source = source

  if (source === 'local') {
    form.question_file_url = ''
  } else {
    selectedFile.value = null
    selectedFileName.value = ''
    form.question_file = null
  }
}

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
  })
}

const downloadTemplate = () => {
  const headers = ['Question', 'OptionA', 'OptionB', 'OptionC', 'OptionD', 'Answer', 'Type', 'Points', 'Explanation']
  const samples = [
    [
      'What is the capital of France?',
      'Paris',
      'London',
      'Berlin',
      'Madrid',
      'OptionA',
      'single_choice',
      '1',
      'Paris is the capital and most populous city of France.'
    ],
    [
      'Which of the following are programming languages?',
      'HTML',
      'PHP',
      'CSS',
      'JavaScript',
      'OptionB|OptionD',
      'multiple_choice',
      '2',
      'PHP and JavaScript are server and client side programming languages respectively.'
    ],
    [
      'Describe the difference between GET and POST requests.',
      '',
      '',
      '',
      '',
      'GET requests parameters are in the URL while POST request parameters are in the message body.',
      'free_text',
      '5',
      'Check explanation for URL parameter comparison vs request body payload.'
    ]
  ]

  let csvContent = '\uFEFF' // UTF-8 BOM for proper excel import formatting
  csvContent += headers.join(',') + '\r\n'
  samples.forEach((row) => {
    const escapedRow = row.map((val) => {
      let v = String(val)
      if (v.includes(',') || v.includes('"') || v.includes('\n') || v.includes('\r')) {
        v = '"' + v.replace(/"/g, '""') + '"'
      }
      return v
    })
    csvContent += escapedRow.join(',') + '\r\n'
  })

  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const link = document.createElement('a')
  link.setAttribute('href', url)
  link.setAttribute('download', 'questions_import_template.csv')
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
}
</script>