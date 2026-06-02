<template>
  <div class="min-h-screen bg-gray-100 flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-lg bg-white shadow-xl rounded-2xl p-8">
      <h1 class="text-3xl font-bold text-center mb-2">Create Account</h1>
      <p class="text-center text-gray-500 mb-8">
        Join the Questionnaire App platform
      </p>

      <!-- Display general error message -->
      <div v-if="form.errors.error" class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg">
        {{ form.errors.error }}
      </div>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <input
            v-model="form.username"
            type="text"
            placeholder="Username"
            class="w-full border rounded-xl px-4 py-3"
            :class="{ 'border-red-500': form.errors.username }"
            required
          />
          <div v-if="form.errors.username" class="text-red-500 text-sm mt-1">
            {{ form.errors.username }}
          </div>
        </div>

        <div>
          <input
            v-model="form.first_name"
            type="text"
            placeholder="First Name"
            class="w-full border rounded-xl px-4 py-3"
            :class="{ 'border-red-500': form.errors.first_name }"
            required
          />
          <div v-if="form.errors.first_name" class="text-red-500 text-sm mt-1">
            {{ form.errors.first_name }}
          </div>
        </div>

        <div>
          <input
            v-model="form.last_name"
            type="text"
            placeholder="Last Name"
            class="w-full border rounded-xl px-4 py-3"
            :class="{ 'border-red-500': form.errors.last_name }"
            required
          />
          <div v-if="form.errors.last_name" class="text-red-500 text-sm mt-1">
            {{ form.errors.last_name }}
          </div>
        </div>

        <div>
          <input
            v-model="form.email"
            type="email"
            placeholder="Email Address"
            class="w-full border rounded-xl px-4 py-3"
            :class="{ 'border-red-500': form.errors.email }"
            required
          />
          <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">
            {{ form.errors.email }}
          </div>
        </div>

        <div>
          <input
            v-model="form.password"
            type="password"
            placeholder="Password"
            class="w-full border rounded-xl px-4 py-3"
            :class="{ 'border-red-500': form.errors.password }"
            required
          />
          <div v-if="form.errors.password" class="text-red-500 text-sm mt-1">
            {{ form.errors.password }}
          </div>
        </div>

        <div>
          <input
            v-model="form.password_confirmation"
            type="password"
            placeholder="Confirm Password"
            class="w-full border rounded-xl px-4 py-3"
            :class="{ 'border-red-500': form.errors.password_confirmation }"
            required
          />
          <div v-if="form.errors.password_confirmation" class="text-red-500 text-sm mt-1">
            {{ form.errors.password_confirmation }}
          </div>
        </div>

        <button
          type="submit"
          :disabled="form.processing"
          class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-700 disabled:opacity-50"
        >
          {{ form.processing ? 'Creating Account...' : 'Register' }}
        </button>
      </form>

      <p class="text-center text-sm text-gray-500 mt-6">
        Already have an account?
        <a href="/login" class="text-indigo-600 font-semibold">Login</a>
      </p>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  username: '',
  first_name: '',
  last_name: '',
  email: '',
  password: '',
  password_confirmation: '',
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