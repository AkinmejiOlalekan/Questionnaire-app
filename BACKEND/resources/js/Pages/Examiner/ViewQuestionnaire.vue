<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <h1 class="text-lg font-bold">Examiner Panel</h1>
        <div class="text-sm text-slate-600">Viewing questionnaire</div>
      </div>
    </nav>

    <main class="max-w-5xl mx-auto py-8 px-4">
      <div class="bg-white rounded-2xl shadow p-6">
        <div class="flex items-start justify-between gap-4">
          <div>
            <h2 class="text-2xl font-bold text-slate-900">{{ questionnaire.title }}</h2>
            <p class="text-sm text-slate-500 mt-2">{{ questionnaire.description }}</p>
            <div class="mt-3 flex gap-3">
              <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-800">{{ questionnaire.status }}</span>
              <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">{{ questionnaire.time_limit_minutes }} min</span>
            </div>
          </div>
          <div class="text-right">
            <a :href="`/examiner/questionnaires/${questionnaire.id}/edit`" class="inline-flex items-center gap-2 rounded-full bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Edit</a>
          </div>
        </div>

        <div class="mt-6">
          <h3 class="text-lg font-semibold text-slate-800">Questions</h3>
          <ol class="mt-4 space-y-4">
            <li v-for="q in questionnaire.questions" :key="q.id" class="p-4 rounded-xl bg-slate-50 border">
              <div class="flex items-start justify-between">
                <div>
                  <p class="font-semibold text-slate-900">{{ q.text }}</p>
                  <p class="text-sm text-slate-500 mt-2">Type: {{ q.type }}</p>
                </div>
                <div class="text-sm text-slate-600">Points: {{ q.points || 0 }}</div>
              </div>

              <div v-if="q.options && q.options.length" class="mt-3 grid gap-2">
                <div v-for="opt in q.options" :key="opt.id" class="text-sm text-slate-700">- {{ opt.text }}</div>
              </div>
            </li>
          </ol>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
const props = defineProps({
  user: Object,
  questionnaire: Object,
})
</script>
