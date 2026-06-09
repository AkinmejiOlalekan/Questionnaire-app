<template>
  <ExaminerLayout :user="user">
    <!-- Header Hero block -->
    <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-8 text-white shadow-lg shadow-slate-950/15 mb-8 border border-slate-900">
      <!-- Glow spot -->
      <div class="absolute right-0 top-0 -translate-x-6 -translate-y-6 w-96 h-96 rounded-full bg-blue-600/20 blur-3xl pointer-events-none"></div>
      
      <div class="relative max-w-xl">
        <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight font-display mb-2">Import Questions</h2>
        <p class="text-slate-400 text-xs md:text-sm font-medium leading-relaxed">
          Upload bulk questions from CSV, Excel, DOCX, or JSON formats, and preview/edit them immediately.
        </p>
      </div>
    </div>

    <!-- Main Import Form -->
    <form @submit.prevent="submitForm" enctype="multipart/form-data" class="space-y-8">
      <!-- Source Configuration -->
      <div class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
        <div>
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Import Source</h3>
          <p class="text-slate-500 text-xs font-semibold">Choose where your questions file is located.</p>
        </div>

        <!-- Source Selector Option Cards -->
        <div class="grid gap-4 sm:grid-cols-2">
          <label class="flex items-center p-4 border rounded-2xl cursor-pointer hover:bg-slate-50/50 transition-all duration-150"
                 :class="importSource === 'local' ? 'border-blue-600 bg-blue-50/30 ring-1 ring-blue-500/10' : 'border-slate-200/80 bg-white'">
            <input type="radio" value="local" v-model="importSource" @change="handleSourceChange('local')" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300" />
            <span class="ml-3 text-xs font-bold uppercase tracking-wider text-slate-800 font-display">Local Upload</span>
          </label>

          <label class="flex items-center p-4 border rounded-2xl cursor-pointer hover:bg-slate-50/50 transition-all duration-150"
                 :class="importSource === 'cloud' ? 'border-blue-600 bg-blue-50/30 ring-1 ring-blue-500/10' : 'border-slate-200/80 bg-white'">
            <input type="radio" value="cloud" v-model="importSource" @change="handleSourceChange('cloud')" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300" />
            <span class="ml-3 text-xs font-bold uppercase tracking-wider text-slate-800 font-display">Cloud File URL</span>
          </label>
        </div>

        <!-- Local upload controls -->
        <div v-if="importSource === 'local'" class="pt-4 border-t border-slate-100">
          <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Select Questions File</label>
          <div class="mt-3 flex flex-col sm:flex-row sm:items-center gap-4">
            <label for="question-file" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-3 text-xs shadow-sm shadow-blue-500/10 cursor-pointer transition uppercase tracking-wider">
              Choose File
            </label>
            <span class="text-xs font-bold text-slate-500 font-display">{{ selectedFileName || 'No file selected' }}</span>
          </div>
          <input id="question-file" type="file" accept=".csv,.txt,.json,.docx,.xlsx,.xls" @change="handleFileChange" class="hidden" />
          <p v-if="form.errors.question_file" class="mt-2 text-xs font-bold text-rose-600 font-display">{{ form.errors.question_file }}</p>
        </div>

        <!-- Cloud file controls -->
        <div v-if="importSource === 'cloud'" class="pt-4 border-t border-slate-100 space-y-3">
          <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Public File Link URL</label>
          <input type="url" v-model="form.question_file_url" placeholder="https://example.com/questions.csv" class="block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none transition duration-150" />
          <p v-if="form.errors.question_file_url" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ form.errors.question_file_url }}</p>
          <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Paste a publicly accessible URL to a CSV, JSON, DOCX, or Excel file.</p>
        </div>
      </div>

      <!-- Supported Formats block -->
      <div class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
          <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Supported File Formats</h3>
            <p class="text-slate-500 text-xs font-semibold font-display">Ensure your import files align with these layouts.</p>
          </div>
          <button type="button" @click="downloadTemplate" class="inline-flex items-center justify-center rounded-2xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold px-4 py-2.5 text-xs transition uppercase tracking-wider border border-blue-100/50">
            Download Sample Template
          </button>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
          <div class="bg-blue-50/20 border border-blue-100/10 rounded-2xl p-5 space-y-3">
            <h4 class="text-xs font-bold text-slate-800 font-display uppercase tracking-wider border-b border-slate-200/40 pb-2">Sheet / Table layouts (CSV, XLSX)</h4>
            <p class="text-xs text-slate-500 font-medium leading-relaxed">
              Include a header row. Expected columns: <code>Question</code>, <code>OptionA</code>, <code>OptionB</code>, <code>OptionC</code>, <code>OptionD</code>, <code>Answer</code> (e.g., <code>OptionA</code> or <code>OptionB|OptionD</code>), <code>Type</code> (e.g., <code>single_choice</code>, <code>multiple_choice</code>, <code>free_text</code>), <code>Points</code>, and <code>Explanation</code>.
            </p>
          </div>

          <div class="bg-blue-50/20 border border-blue-100/10 rounded-2xl p-5 space-y-3">
            <h4 class="text-xs font-bold text-slate-800 font-display uppercase tracking-wider border-b border-slate-200/40 pb-2">Structured document layouts (DOCX)</h4>
            <p class="text-xs text-slate-500 font-medium leading-relaxed">
              Separate question blocks by blank lines. Write the type on line 1, text on line 2, options on line 3 (separated by |), correct option on line 4, and point values on line 5.
            </p>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-5">
          <p class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 font-display">DOCX Block Example</p>
          <pre class="bg-white border border-slate-200/80 rounded-xl p-4 text-[11px] text-slate-600 overflow-x-auto"><code>single_choice
Question text
Option A|Option B|Option C
Option A
1</code></pre>
        </div>
      </div>

      <!-- Action Button Footer -->
      <div class="bg-white border border-slate-200/80 rounded-3xl p-6 md:p-8 shadow-sm flex justify-end">
        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3.5 text-xs shadow-sm shadow-blue-500/10 transition disabled:opacity-50 tracking-wider uppercase" :disabled="form.processing || (importSource === 'local' ? !selectedFile : !form.question_file_url)">
          {{ form.processing ? 'Importing...' : 'Import Questions' }}
        </button>
      </div>
    </form>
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