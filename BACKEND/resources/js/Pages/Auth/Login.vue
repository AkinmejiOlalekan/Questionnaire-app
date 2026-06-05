<template>
  <div class="min-h-screen bg-gray-100 flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">
      <h2 class="text-3xl font-bold text-center mb-2">Welcome Back</h2>
      <p class="text-center text-gray-500 mb-8">Sign in to continue</p>
      
      <!-- Display success message if any -->
      <div v-if="$page.props.flash?.success" class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        {{ $page.props.flash.success }}
      </div>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <input 
            type="text" 
            v-model="form.login"
            placeholder="Username or Email"
            class="w-full border rounded-xl px-4 py-3 transition-colors duration-200"
            :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-200': form.errors.login, 'border-gray-300 focus:border-indigo-500': !form.errors.login }"
            required
          />
        </div>

        <div class="relative">
          <input 
            :type="showPassword ? 'text' : 'password'" 
            v-model="form.password"
            placeholder="Password"
            class="w-full border rounded-xl px-4 py-3 pr-12 transition-colors duration-200"
            :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-200': form.errors.login || form.errors.password, 'border-gray-300 focus:border-indigo-500': !form.errors.login && !form.errors.password }"
            required
          />
          <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-slate-600 hover:text-slate-800 transition">
            <span v-if="showPassword">Hide</span>
            <span v-else>Show</span>
          </button>
        </div>
        <div v-if="form.errors.login" class="text-red-500 text-sm mt-1">
          {{ form.errors.login }}
        </div>
        <div v-if="form.errors.password" class="text-red-500 text-sm mt-1">
          {{ form.errors.password }}
        </div>

        <div class="flex items-center justify-between">
          <label class="flex items-center">
            <input type="checkbox" v-model="form.remember" class="mr-2">
            <span class="text-sm text-gray-600">Remember me</span>
          </label>
        </div>

        <button 
          type="submit" 
          :disabled="form.processing"
          class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-700 disabled:opacity-50"
        >
          {{ form.processing ? 'Signing in...' : 'Sign In' }}
        </button>

        <div class="text-center">
          <a href="/register" class="text-indigo-600 hover:underline text-sm">
            Don't have an account? Register
          </a>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  login: '',
  password: '',
  remember: false
})

import { ref } from 'vue'
const showPassword = ref(false)

const submit = () => {
  form.post('/login', {
    preserveScroll: true,
    onError: (errors) => {
      console.error('Login errors:', errors)
    },
  })
}
</script>