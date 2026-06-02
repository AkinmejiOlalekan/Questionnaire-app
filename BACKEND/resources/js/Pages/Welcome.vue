<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50">
    <!-- Header -->
    <header class="bg-white/80 backdrop-blur border-b sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-indigo-600">Questionnaire App</h1>

        <div class="space-x-4">
          <a href="/login" class="text-gray-700 hover:text-indigo-600">Login</a>
          <a
            href="/register"
            class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700"
          >
            Get Started
          </a>
        </div>
      </div>
    </header>

    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-6 py-24 grid lg:grid-cols-2 gap-12 items-center">
      <div>
        <p class="text-indigo-600 font-semibold mb-3">Online Assessment Platform</p>
        <h2 class="text-5xl font-extrabold text-gray-900 leading-tight mb-6">
          Create, Assign and Take Questionnaires Effortlessly
        </h2>
        <p class="text-lg text-gray-600 mb-8">
          Designed for Students, Examiners and Administrators.
          Manage assessments from one beautiful dashboard.
        </p>

        <div class="flex gap-4">
          <a
            href="/register"
            class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-indigo-700"
          >
            Start Free
          </a>

          <a
            href="/login"
            class="border border-gray-300 px-8 py-3 rounded-xl font-semibold hover:bg-gray-100"
          >
            Sign In
          </a>
        </div>
      </div>

      <div class="bg-white rounded-3xl shadow-2xl p-10 border">
        <div class="grid grid-cols-2 gap-6">
          <div class="bg-indigo-50 p-6 rounded-2xl">
            <p class="text-sm text-gray-500">Students</p>
            <p class="text-3xl font-bold text-indigo-600">1,250+</p>
          </div>
          <div class="bg-green-50 p-6 rounded-2xl">
            <p class="text-sm text-gray-500">Assessments</p>
            <p class="text-3xl font-bold text-green-600">340+</p>
          </div>
          <div class="bg-yellow-50 p-6 rounded-2xl">
            <p class="text-sm text-gray-500">Questions</p>
            <p class="text-3xl font-bold text-yellow-600">12,000+</p>
          </div>
          <div class="bg-purple-50 p-6 rounded-2xl">
            <p class="text-sm text-gray-500">Success Rate</p>
            <p class="text-3xl font-bold text-purple-600">99.9%</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>