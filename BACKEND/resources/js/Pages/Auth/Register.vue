<template>
  <div class="min-h-screen bg-gray-100 flex items-center justify-center px-4 py-6">
    <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-6">
      <h1 class="text-2xl font-bold text-center mb-1">Create Account</h1>
      <p class="text-center text-gray-500 text-xs mb-6">
        Join the Questionnaire App platform
      </p>

      <!-- Display general error message -->
      <div v-if="form.errors.error" class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-xs">
        {{ form.errors.error }}
      </div>

      <form @submit.prevent="submit" class="space-y-3.5">
        <div>
          <input
            v-model="form.first_name"
            type="text"
            placeholder="First Name"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
            :class="{ 'border-red-500': form.errors.first_name }"
            required
          />
          <div v-if="form.errors.first_name" class="text-red-500 text-xs mt-1">
            {{ form.errors.first_name }}
          </div>
        </div>

        <div>
          <input
            v-model="form.last_name"
            type="text"
            placeholder="Last Name"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
            :class="{ 'border-red-500': form.errors.last_name }"
            required
          />
          <div v-if="form.errors.last_name" class="text-red-500 text-xs mt-1">
            {{ form.errors.last_name }}
          </div>
        </div>

        <div>
          <input
            v-model="form.email"
            type="email"
            placeholder="Email Address"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
            :class="{ 'border-red-500': form.errors.email }"
            required
          />
          <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">
            {{ form.errors.email }}
          </div>
        </div>

        <div>
          <select
            v-model="form.role_id"
            class="w-full border rounded-xl px-4 py-2.5 bg-white text-sm focus:border-indigo-500 focus:outline-none"
            :class="{ 'border-red-500': form.errors.role_id }"
            required
          >
            <option :value="3">Student</option>
            <option :value="2">Examiner</option>
          </select>
          <div v-if="form.errors.role_id" class="text-red-500 text-xs mt-1">
            {{ form.errors.role_id }}
          </div>
        </div>

        <!-- Conditional Organization Selection -->
        <div v-if="form.role_id === 3">
          <select
            v-model="form.organization_name"
            class="w-full border rounded-xl px-4 py-2.5 bg-white text-sm focus:border-indigo-500 focus:outline-none"
            :class="{ 'border-red-500': form.errors.organization_name }"
            required
          >
            <option value="" disabled>Select your organization...</option>
            <option v-for="org in organizations" :key="org.id" :value="org.name">
              {{ org.name }}
            </option>
          </select>
          <div v-if="form.errors.organization_name" class="text-red-500 text-xs mt-1">
            {{ form.errors.organization_name }}
          </div>
        </div>

        <div v-else>
          <input
            v-model="form.organization_name"
            type="text"
            placeholder="Type Organization Name"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
            :class="{ 'border-red-500': form.errors.organization_name }"
            required
          />
          <div v-if="form.errors.organization_name" class="text-red-500 text-xs mt-1">
            {{ form.errors.organization_name }}
          </div>
        </div>

        <div>
          <input
            v-model="form.password"
            type="password"
            placeholder="Password"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
            :class="{ 'border-red-500': form.errors.password }"
            required
          />
          <div v-if="form.errors.password" class="text-red-500 text-xs mt-1">
            {{ form.errors.password }}
          </div>
        </div>

        <div>
          <input
            v-model="form.password_confirmation"
            type="password"
            placeholder="Confirm Password"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
            :class="{ 'border-red-500': form.errors.password_confirmation }"
            required
          />
          <div v-if="form.errors.password_confirmation" class="text-red-500 text-xs mt-1">
            {{ form.errors.password_confirmation }}
          </div>
        </div>

        <button
          type="submit"
          :disabled="form.processing"
          class="w-full bg-indigo-600 text-white py-2.5 rounded-xl font-semibold hover:bg-indigo-700 disabled:opacity-50 text-sm mt-2"
        >
          {{ form.processing ? 'Creating Account...' : 'Register' }}
        </button>
      </form>

      <p class="text-center text-xs text-gray-500 mt-4">
        Already have an account?
        <a href="/login" class="text-indigo-600 font-semibold">Login</a>
      </p>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  organizations: {
    type: Array,
    default: () => []
  }
})

const form = useForm({
  first_name: '',
  last_name: '',
  email: '',
  password: '',
  password_confirmation: '',
  role_id: 3,
  organization_name: '',
})

const submit = () => {
  form.post('/register', {
    onSuccess: () => {
      console.log('Registration successful')
    },
    onError: (errors) => {
      console.error('Registration errors:', errors)
    },
  })
}
</script>