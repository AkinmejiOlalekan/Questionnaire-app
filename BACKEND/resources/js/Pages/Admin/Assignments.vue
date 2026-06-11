<template>
  <div class="min-h-screen bg-slate-50 font-sans antialiased text-slate-800">
    <!-- Navigation -->
    <nav class="bg-white border-b border-slate-200/80 sticky top-0 z-30 h-16 flex items-center">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex justify-between items-center">
        <div class="flex items-center gap-10">
          <h1 class="text-lg font-bold text-slate-900 font-display uppercase tracking-wider flex items-center gap-2">
            <span class="h-8 w-8 rounded-xl bg-gradient-to-br from-red-500 to-pink-500 flex items-center justify-center text-white text-sm font-extrabold shadow-md">A</span>
            Admin Panel
          </h1>
          <div class="hidden md:flex items-center space-x-2">
            <Link :href="route('admin.dashboard')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-bold text-slate-600 hover:text-red-600 hover:bg-red-50/40 transition duration-150">Dashboard</Link>
            <Link :href="route('admin.users')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-bold text-slate-600 hover:text-red-600 hover:bg-red-50/40 transition duration-150">User Management</Link>
            <Link :href="route('admin.assignments')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-extrabold bg-red-50 text-red-600 border border-red-100/30 transition duration-150">Assignments</Link>
            <Link :href="route('admin.settings')" class="px-3.5 py-2 rounded-xl text-xs uppercase tracking-wider font-bold text-slate-600 hover:text-red-600 hover:bg-red-50/40 transition duration-150">Settings</Link>
          </div>
        </div>
        <div class="flex items-center gap-4">
          <div class="text-right hidden sm:block">
            <p class="text-xs font-bold text-slate-800 font-display">{{ user.first_name }} {{ user.last_name }}</p>
            <p class="text-[9px] font-bold text-red-500 uppercase tracking-widest mt-0.5">Administrator</p>
          </div>
          <button @click="logout" class="px-3.5 py-2 rounded-xl border border-red-200/60 bg-red-50 text-red-600 hover:bg-red-100/60 text-xs font-bold uppercase tracking-wider transition duration-150">Logout</button>
        </div>
      </div>
    </nav>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Hero Banner -->
      <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-red-600 to-pink-600 p-8 text-white shadow-xl shadow-red-900/10 mb-8 border border-red-500/20">
        <!-- Glow spots -->
        <div class="absolute right-0 top-0 -translate-x-12 -translate-y-12 w-[35rem] h-[35rem] rounded-full bg-gradient-to-br from-white/10 to-transparent blur-3xl pointer-events-none"></div>
        
        <div class="relative max-w-2xl">
          <span class="inline-flex rounded-full bg-white/20 border border-white/30 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-red-100 mb-4 backdrop-blur-sm font-display">
            Assessment Dispatch
          </span>
          <h2 class="text-3xl font-extrabold tracking-tight font-display mb-3">
            Assignment Management 📋
          </h2>
          <p class="text-red-100 text-xs md:text-sm max-w-lg leading-relaxed font-medium">
            Allocate questionnaires to registered student profiles, define assessment deadlines, and configure retake policies.
          </p>
        </div>
      </div>

      <div class="grid gap-8 xl:grid-cols-[1.1fr_1.4fr]">
        <!-- Assign Questionnaire Form Card -->
        <section class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-6">
          <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">New Assignment</h3>
            <p class="text-slate-500 text-xs font-semibold">Select a student and quiz template, then specify due dates and mandate status.</p>
          </div>

          <form @submit.prevent="createAssignment" class="space-y-4">
            <!-- Selection Mode Tabs -->
            <div class="space-y-3">
              <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Target Audience Mode</label>
              <div class="grid grid-cols-3 gap-1.5 p-1.5 rounded-2xl bg-slate-100/80 border border-slate-200/40 select-none">
                <button
                  type="button"
                  @click="assignmentForm.assignment_mode = 'individual'"
                  :class="assignmentForm.assignment_mode === 'individual' ? 'bg-white text-slate-900 shadow-sm border-slate-200/50' : 'text-slate-500 hover:text-slate-800'"
                  class="py-2 px-2 rounded-xl text-[10px] font-bold transition duration-150 border border-transparent uppercase tracking-wider text-center"
                >
                  👤 By Student
                </button>
                <button
                  type="button"
                  @click="assignmentForm.assignment_mode = 'organization'"
                  :class="assignmentForm.assignment_mode === 'organization' ? 'bg-white text-slate-900 shadow-sm border-slate-200/50' : 'text-slate-500 hover:text-slate-800'"
                  class="py-2 px-2 rounded-xl text-[10px] font-bold transition duration-150 border border-transparent uppercase tracking-wider text-center"
                >
                  🏢 By Organization
                </button>
                <button
                  type="button"
                  @click="assignmentForm.assignment_mode = 'all'"
                  :class="assignmentForm.assignment_mode === 'all' ? 'bg-white text-slate-900 shadow-sm border-slate-200/50' : 'text-slate-500 hover:text-slate-800'"
                  class="py-2 px-2 rounded-xl text-[10px] font-bold transition duration-150 border border-transparent uppercase tracking-wider text-center"
                >
                  👥 All Students
                </button>
              </div>
            </div>

            <!-- Mode: All Students Alert -->
            <div v-show="assignmentForm.assignment_mode === 'all'" class="flex items-center gap-3.5 p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100/35">
              <span class="text-xl">👥</span>
              <div>
                <p class="text-xs font-bold text-indigo-900">Assign to All Active Students</p>
                <p class="text-[10px] font-semibold text-indigo-700/80 mt-0.5">This questionnaire will be assigned to every active student profile within your authorization scope.</p>
              </div>
            </div>

            <!-- Mode: By Organization Selection -->
            <div v-show="assignmentForm.assignment_mode === 'organization'" class="space-y-3">
              <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Select Target Organizations</label>
              
              <!-- Search Box for Organizations -->
              <div class="relative">
                <input 
                  type="text" 
                  v-model="orgSearchQuery" 
                  placeholder="🔍 Search organizations by name..." 
                  class="block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs text-slate-900 focus:border-red-500 focus:outline-none transition duration-150"
                />
                <button 
                  v-if="orgSearchQuery" 
                  @click="orgSearchQuery = ''" 
                  type="button" 
                  class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 hover:text-slate-600 uppercase tracking-wider"
                >
                  Clear
                </button>
              </div>

              <!-- Scrollable Organization Checklist -->
              <div class="border border-slate-200/85 rounded-2xl bg-slate-50/30 p-4 max-h-56 overflow-y-auto space-y-2">
                <div v-if="filteredOrganizations.length === 0" class="text-center py-6 text-slate-400 text-xs font-medium">
                  No organizations found matching your search.
                </div>
                <div 
                  v-for="org in filteredOrganizations" 
                  :key="org.id" 
                  class="flex items-start gap-3 select-none cursor-pointer hover:bg-slate-100/50 p-1.5 rounded-xl transition duration-75"
                >
                  <input 
                    type="checkbox" 
                    :value="org.id" 
                    v-model="assignmentForm.organization_ids" 
                    :id="'org_' + org.id"
                    class="mt-0.5 h-4.5 w-4.5 rounded border-slate-350 text-red-650 focus:ring-red-100 focus:ring-4 transition duration-150 cursor-pointer"
                  />
                  <label :for="'org_' + org.id" class="text-xs font-semibold text-slate-700 cursor-pointer flex-1 leading-tight">
                    {{ org.name }}
                  </label>
                </div>
              </div>

              <div class="flex justify-between items-center text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">
                <span>Selected: {{ assignmentForm.organization_ids.length }} org(s)</span>
                <div class="flex gap-3">
                  <button 
                    type="button" 
                    @click="assignmentForm.organization_ids = (organizations || []).map(o => o.id)" 
                    class="text-indigo-650 hover:underline"
                  >
                    Select All
                  </button>
                  <button 
                    type="button" 
                    @click="assignmentForm.organization_ids = []" 
                    class="text-red-550 hover:underline"
                    :disabled="assignmentForm.organization_ids.length === 0"
                  >
                    Deselect All
                  </button>
                </div>
              </div>
              
              <p v-if="assignmentForm.errors.organization_ids" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ assignmentForm.errors.organization_ids }}</p>
            </div>

            <!-- Specific Students Selection (Search & Checkboxes) -->
            <div v-show="assignmentForm.assignment_mode === 'individual'" class="space-y-3">
              <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Select Student Profiles</label>
              
              <!-- Search Box -->
              <div class="relative">
                <input 
                  type="text" 
                  v-model="searchQuery" 
                  placeholder="🔍 Search by name or email..." 
                  class="block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-xs text-slate-900 focus:border-red-500 focus:outline-none transition duration-150"
                />
                <button 
                  v-if="searchQuery" 
                  @click="searchQuery = ''" 
                  type="button" 
                  class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[10px] font-bold text-slate-400 hover:text-slate-600 uppercase tracking-wider"
                >
                  Clear
                </button>
              </div>

              <!-- Scrollable Checkbox List -->
              <div class="border border-slate-200/85 rounded-2xl bg-slate-50/30 p-4 max-h-56 overflow-y-auto space-y-2">
                <div v-if="filteredStudents.length === 0" class="text-center py-6 text-slate-400 text-xs font-medium">
                  No students found matching your search.
                </div>
                <div 
                  v-for="student in filteredStudents" 
                  :key="student.id" 
                  class="flex items-start gap-3 select-none cursor-pointer hover:bg-slate-100/50 p-1.5 rounded-xl transition duration-75"
                >
                  <input 
                    type="checkbox" 
                    :value="student.id" 
                    v-model="assignmentForm.student_ids" 
                    :id="'student_' + student.id"
                    class="mt-0.5 h-4.5 w-4.5 rounded border-slate-350 text-red-650 focus:ring-red-100 focus:ring-4 transition duration-150 cursor-pointer"
                  />
                  <label :for="'student_' + student.id" class="text-xs font-semibold text-slate-700 cursor-pointer flex-1 leading-tight">
                    {{ student.first_name }} {{ student.last_name }} 
                    <span class="block text-[9px] font-medium text-slate-400 mt-1">{{ student.email }}</span>
                  </label>
                </div>
              </div>

              <div class="flex justify-between items-center text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">
                <span>Selected: {{ assignmentForm.student_ids.length }} student(s)</span>
                <button 
                  type="button" 
                  @click="assignmentForm.student_ids = []" 
                  class="text-red-550 hover:underline"
                  :disabled="assignmentForm.student_ids.length === 0"
                >
                  Deselect All
                </button>
              </div>
              
              <p v-if="assignmentForm.errors.student_ids" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ assignmentForm.errors.student_ids }}</p>
            </div>

            <div>
              <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Questionnaire Pool</label>
              <select v-model="assignmentForm.questionnaire_id" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:outline-none transition duration-150">
                <option value="" disabled>
                  {{ 
                    filteredQuestionnaires.length === 0 
                      ? (assignmentForm.assignment_mode === 'organization' && assignmentForm.organization_ids.length === 0
                          ? 'Select target organization(s) first'
                          : (assignmentForm.assignment_mode === 'individual' && assignmentForm.student_ids.length === 0
                              ? 'Select target student(s) first'
                              : 'No questionnaires available for selected organization(s)'))
                      : 'Select a questionnaire'
                  }}
                </option>
                <option v-for="questionnaire in filteredQuestionnaires" :key="questionnaire.id" :value="questionnaire.id">{{ questionnaire.title }}</option>
              </select>
              <p v-if="assignmentForm.errors.questionnaire_id" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ assignmentForm.errors.questionnaire_id }}</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Due Date & Time</label>
                <input type="datetime-local" v-model="assignmentForm.due_date" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-955 focus:border-red-500 focus:outline-none transition duration-150" />
              </div>
              <div class="flex items-center gap-2.5 mt-6 cursor-pointer select-none">
                <input type="checkbox" v-model="assignmentForm.is_mandatory" class="h-4.5 w-4.5 rounded border-slate-300 text-red-650 focus:ring-red-100 focus:ring-4 transition duration-150 cursor-pointer" />
                <label class="text-xs font-bold text-slate-700 cursor-pointer">Mandatory Attempt</label>
              </div>
            </div>

            <div>
              <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 font-display">Notes & Special Instructions</label>
              <textarea v-model="assignmentForm.notes" rows="3" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-900 focus:border-red-500 focus:ring-4 focus:ring-red-100 focus:outline-none transition duration-150"></textarea>
              <p v-if="assignmentForm.errors.notes" class="mt-1 text-xs font-bold text-rose-600 font-display">{{ assignmentForm.errors.notes }}</p>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100 mt-2">
              <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3.5 text-xs shadow-md shadow-red-500/10 transition disabled:opacity-50 uppercase tracking-wider" :disabled="assignmentForm.processing">
                {{ assignmentForm.processing ? 'Assigning...' : 'Assign Questionnaire' }}
              </button>
            </div>
          </form>
        </section>

        <!-- Active Assignments List Card -->
        <section class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-6">
          <div class="flex items-center justify-between gap-4">
            <div>
              <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest font-display mb-1">Active Dispatches</h3>
              <p class="text-slate-500 text-xs font-semibold">Track currently assigned student questionnaires and revoke permissions if needed.</p>
            </div>
            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-600 border border-slate-200">{{ assignments.length }} dispatches</span>
          </div>

          <div v-if="assignments.length === 0" class="text-center p-12 bg-slate-50 rounded-2xl border border-slate-100 text-slate-400 font-semibold text-xs uppercase tracking-wider">
            No active questionnaire dispatches.
          </div>

          <div v-else class="grid gap-4 overflow-y-auto max-h-[35rem] pr-1">
            <div v-for="assignment in assignments" :key="assignment.id" class="rounded-2xl border border-slate-200/80 bg-slate-50/50 p-5 hover:bg-slate-50 transition duration-150 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
              <div class="space-y-1">
                <span class="inline-flex rounded-full bg-red-50 text-red-700 border border-red-100/30 px-2 py-0.5 text-[8px] font-extrabold uppercase tracking-wider">
                  Dispatch #{{ assignment.id }}
                </span>
                <p class="text-xs font-bold text-slate-800 font-display mt-1.5">{{ assignment.student_name }}</p>
                <p class="text-sm font-extrabold text-slate-900 leading-snug">{{ assignment.questionnaire_title }}</p>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-1">Assigned by {{ assignment.assigned_by }} • {{ formatDate(assignment.assigned_at) }}</p>
                <p v-if="assignment.notes" class="text-[10px] italic text-slate-500 bg-white border border-slate-100 rounded-lg p-2.5 mt-2 max-w-sm">
                  {{ assignment.notes }}
                </p>
              </div>
              <div class="text-left sm:text-right flex flex-col items-start sm:items-end gap-2.5 flex-shrink-0">
                <div>
                  <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Due Date & Time</p>
                  <p class="text-xs font-bold text-slate-700 font-display mt-0.5">{{ formatDateTime(assignment.due_date) }}</p>
                </div>
                <div class="flex items-center gap-2">
                  <span :class="assignment.is_mandatory ? 'bg-red-50 text-red-700 border-red-100' : 'bg-slate-100 text-slate-700 border-slate-200'" class="inline-flex rounded-full border px-2 py-0.5 text-[8px] font-extrabold uppercase tracking-wide">
                    {{ assignment.is_mandatory ? 'Required' : 'Optional' }}
                  </span>
                  <button @click="revokeAssignment(assignment.id)" class="inline-flex rounded-xl border border-rose-200/50 bg-rose-50 text-rose-600 hover:bg-rose-100/60 px-3 py-1.5 text-xs font-bold transition">Revoke</button>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { Link, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object,
  students: Array,
  questionnaires: Array,
  assignments: Array,
  organizations: Array,
})

const searchQuery = ref('')
const orgSearchQuery = ref('')

const filteredStudents = computed(() => {
  if (!searchQuery.value) return props.students || []
  const q = searchQuery.value.toLowerCase()
  return (props.students || []).filter(student => {
    return (
      (student.first_name || '').toLowerCase().includes(q) ||
      (student.last_name || '').toLowerCase().includes(q) ||
      (student.email || '').toLowerCase().includes(q)
    )
  })
})

const filteredOrganizations = computed(() => {
  if (!orgSearchQuery.value) return props.organizations || []
  const q = orgSearchQuery.value.toLowerCase()
  return (props.organizations || []).filter(org => {
    return (org.name || '').toLowerCase().includes(q)
  })
})

const assignmentForm = useForm({
  assignment_mode: 'individual', // 'individual', 'organization', or 'all'
  user_id: '',
  student_ids: [],
  organization_ids: [],
  questionnaire_id: props.questionnaires?.[0]?.id || '',
  due_date: '',
  is_mandatory: false,
  notes: '',
})

const filteredQuestionnaires = computed(() => {
  if (assignmentForm.assignment_mode === 'organization') {
    if (!assignmentForm.organization_ids || assignmentForm.organization_ids.length === 0) {
      return []
    }
    return (props.questionnaires || []).filter(q => 
      q.organization_id && assignmentForm.organization_ids.includes(q.organization_id)
    )
  } else if (assignmentForm.assignment_mode === 'individual') {
    if (!assignmentForm.student_ids || assignmentForm.student_ids.length === 0) {
      return []
    }
    const selectedStudents = (props.students || []).filter(s => 
      assignmentForm.student_ids.includes(s.id)
    )
    const orgIds = selectedStudents.map(s => s.organization_id).filter(Boolean)
    const uniqueOrgIds = [...new Set(orgIds)]
    
    if (uniqueOrgIds.length === 0) {
      return []
    }
    
    return (props.questionnaires || []).filter(q => 
      q.organization_id && uniqueOrgIds.includes(q.organization_id)
    )
  }
  return props.questionnaires || []
})

watch(filteredQuestionnaires, (newQuestionnaires) => {
  if (!newQuestionnaires || newQuestionnaires.length === 0) {
    assignmentForm.questionnaire_id = ''
  } else {
    const exists = newQuestionnaires.some(q => q.id === assignmentForm.questionnaire_id)
    if (!exists) {
      assignmentForm.questionnaire_id = ''
    }
  }
}, { immediate: true })

const createAssignment = () => {
  assignmentForm.clearErrors()

  if (assignmentForm.assignment_mode === 'individual' && assignmentForm.student_ids.length === 0) {
    assignmentForm.setError('student_ids', 'Please select at least one student profile.')
    return
  }

  if (assignmentForm.assignment_mode === 'organization' && assignmentForm.organization_ids.length === 0) {
    assignmentForm.setError('organization_ids', 'Please select at least one organization.')
    return
  }

  assignmentForm
    .transform((data) => ({
      ...data,
      user_id: data.assignment_mode === 'all' ? 'all_students' : '',
      student_ids: data.assignment_mode === 'individual' ? data.student_ids : [],
      organization_ids: data.assignment_mode === 'organization' ? data.organization_ids : [],
    }))
    .post(route('admin.assignments.store'), {
      preserveScroll: true,
      onSuccess: () => {
        assignmentForm.reset()
        searchQuery.value = ''
        orgSearchQuery.value = ''
        router.reload()
      },
    })
}

const revokeAssignment = (assignmentId) => {
  if (!confirm('Revoke this assignment?')) {
    return
  }

  router.post(route('admin.assignments.revoke', assignmentId), {}, {
    preserveScroll: true,
    onSuccess: () => router.reload(),
  })
}

const formatDate = (value) => {
  if (!value) return null
  return new Date(value).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}

const formatDateTime = (value) => {
  if (!value) return 'No Limit'
  return new Date(value).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => {
      router.visit('/')
    },
  })
}
</script>
