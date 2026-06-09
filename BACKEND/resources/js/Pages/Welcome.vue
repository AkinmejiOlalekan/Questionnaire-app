<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 text-slate-900">
    <!-- Header -->
    <header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-center gap-3">
          <div class="h-10 w-10 rounded-2xl bg-indigo-600/10 flex items-center justify-center text-indigo-600 font-bold">Q</div>
          <div>
            <p class="text-xl font-semibold text-indigo-600">QuestionnaireApp</p>
            <p class="text-sm text-slate-500">Assessment, analytics, grading</p>
          </div>
        </div>

        <nav class="flex flex-wrap items-center gap-4 text-sm text-slate-700">
          <a href="#how-it-works" class="hover:text-indigo-600">How It Works</a>
          <a href="#testimonials" class="hover:text-indigo-600">Testimonials</a>
          <button @click="faqOpen = true" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-slate-700 transition hover:border-indigo-300 hover:text-indigo-600">FAQ</button>
          <a href="/login" class="font-medium hover:text-indigo-700">Sign In</a>
          <a href="/register" class="rounded-full bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2 text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-700 hover:to-violet-700">Get Started Free</a>
        </nav>
      </div>
    </header>

    <!-- Hero -->
    <section class="relative overflow-hidden">
      <div class="absolute inset-x-0 top-0 h-56 bg-gradient-to-b from-indigo-100 to-transparent"></div>
      <div class="max-w-7xl mx-auto px-6 py-20 grid gap-16 lg:grid-cols-[1.1fr_0.9fr] items-center">
        <div class="relative">
          <p class="inline-flex rounded-full bg-indigo-100 px-4 py-2 text-sm font-semibold text-indigo-700 mb-6">All-in-one platform for intelligent assessments</p>
          <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-slate-900 leading-tight">Transform Assessment into Insight</h1>
          <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
            The all-in-one platform for creating, managing, and evaluating intelligent questionnaires. Whether you're an educator, trainer, or organization, streamline your entire assessment workflow from question creation to detailed analytics.
          </p>

          <div class="mt-10 flex flex-col gap-4 sm:flex-row">
            <a href="/register" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-8 py-3 text-base font-semibold text-white shadow-lg shadow-indigo-500/20 hover:bg-indigo-700">
              Get Started Free
            </a>
            <a href="#how-it-works" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-8 py-3 text-base font-semibold text-slate-700 hover:border-indigo-300 hover:text-indigo-600">
              See How It Works
            </a>
          </div>

          <div class="mt-12 grid gap-4 sm:grid-cols-2">
            <div class="rounded-3xl bg-white/90 p-6 shadow-xl shadow-slate-200/80 border border-slate-200">
              <p class="text-sm uppercase tracking-[0.24em] text-indigo-600">Trusted by</p>
              <p class="mt-3 text-3xl font-bold text-slate-900">250+</p>
              <p class="mt-2 text-sm text-slate-500">Organizations trust our platform</p>
            </div>
            <div class="rounded-3xl bg-white/90 p-6 shadow-xl shadow-slate-200/80 border border-slate-200">
              <p class="text-sm uppercase tracking-[0.24em] text-indigo-600">Assessments</p>
              <p class="mt-3 text-3xl font-bold text-slate-900">50,000+</p>
              <p class="mt-2 text-sm text-slate-500">Completed with secure delivery</p>
            </div>
          </div>
        </div>

        <div class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_40px_120px_-60px_rgba(79,70,229,0.4)]">
          <img
            src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80"
            alt="Students smiling and preparing for an exam"
            class="h-[520px] w-full object-cover"
          />
          <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent p-6 text-white">
            <p class="text-sm uppercase tracking-[0.24em]">Assessment made human</p>
            <p class="mt-2 text-2xl font-semibold">Real preparation, real confidence.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- How it works -->
    <section id="how-it-works" class="bg-slate-950 text-white">
      <div class="max-w-7xl mx-auto px-6 py-16">
        <div class="text-center mx-auto max-w-3xl">
          <p class="text-sm uppercase tracking-[0.3em] text-indigo-300">How It Works</p>
          <h2 class="mt-4 text-4xl font-extrabold text-white">Four steps to smarter assessment delivery</h2>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-2">
          <div class="rounded-[2rem] bg-slate-900/95 p-8 border border-slate-800 shadow-2xl shadow-black/10">
            <p class="text-sm uppercase tracking-[0.24em] text-indigo-400">Step 1</p>
            <h3 class="mt-4 text-2xl font-semibold text-white">Administrator setup</h3>
            <p class="mt-3 text-slate-300 leading-7">
              Admins create roles, assign access, configure retake rules, and prepare the assessment workflow.
            </p>
          </div>
          <div class="rounded-[2rem] bg-slate-900/95 p-8 border border-slate-800 shadow-2xl shadow-black/10">
            <p class="text-sm uppercase tracking-[0.24em] text-indigo-400">Step 2</p>
            <h3 class="mt-4 text-2xl font-semibold text-white">Examiner creates</h3>
            <p class="mt-3 text-slate-300 leading-7">
              Examiners build questionnaires, upload question banks, set limits, and add grading rules in minutes.
            </p>
          </div>
          <div class="rounded-[2rem] bg-slate-900/95 p-8 border border-slate-800 shadow-2xl shadow-black/10">
            <p class="text-sm uppercase tracking-[0.24em] text-indigo-400">Step 3</p>
            <h3 class="mt-4 text-2xl font-semibold text-white">Students take</h3>
            <p class="mt-3 text-slate-300 leading-7">
              Students start exams with a timer, auto-save protection, and a clean, distraction-free interface.
            </p>
          </div>
          <div class="rounded-[2rem] bg-slate-900/95 p-8 border border-slate-800 shadow-2xl shadow-black/10">
            <p class="text-sm uppercase tracking-[0.24em] text-indigo-400">Step 4</p>
            <h3 class="mt-4 text-2xl font-semibold text-white">Results & insights</h3>
            <p class="mt-3 text-slate-300 leading-7">
              Examiners grade with blind review and students receive detailed reports and actionable feedback.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats bar -->
    <section class="bg-indigo-600 text-white">
      <div class="max-w-7xl mx-auto px-6 py-10 grid gap-6 sm:grid-cols-4 text-center">
        <div>
          <p class="text-4xl font-extrabold">250+</p>
          <p class="mt-2 text-sm uppercase tracking-[0.28em] text-indigo-200">Organizations</p>
        </div>
        <div>
          <p class="text-4xl font-extrabold">50,000+</p>
          <p class="mt-2 text-sm uppercase tracking-[0.28em] text-indigo-200">Assessments Completed</p>
        </div>
        <div>
          <p class="text-4xl font-extrabold">99.9%</p>
          <p class="mt-2 text-sm uppercase tracking-[0.28em] text-indigo-200">Uptime Reliability</p>
        </div>
        <div>
          <p class="text-4xl font-extrabold">3</p>
          <p class="mt-2 text-sm uppercase tracking-[0.28em] text-indigo-200">Role-Based Access Levels</p>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="max-w-7xl mx-auto px-6 py-12">
      <div class="text-center mx-auto max-w-3xl">
        <p class="text-sm uppercase tracking-[0.3em] text-indigo-600">Testimonials</p>
        <h2 class="mt-4 text-4xl font-extrabold text-slate-900">Hear from teams using QuestionnaireApp</h2>
      </div>

      <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <article class="rounded-[2rem] bg-white p-8 shadow-xl shadow-slate-200/70 border border-slate-200">
          <p class="text-slate-600 leading-7">
            "Our examination process went from weeks of manual grading to same-day results. The mixed question format means we can test both knowledge and critical thinking in a single sitting. The blind review feature has strengthened the integrity of our grading process."
          </p>
          <p class="mt-6 font-semibold text-slate-900">— Director of Assessment, National Professional Certification Board</p>
        </article>

        <article class="rounded-[2rem] bg-white p-8 shadow-xl shadow-slate-200/70 border border-slate-200">
          <p class="text-slate-600 leading-7">
            "As a lecturer managing multiple courses with hundreds of students, this platform has been a game-changer. I can create a comprehensive exam in under an hour, and the detailed question performance reports help me identify exactly which concepts need more attention in my lectures."
          </p>
          <p class="mt-6 font-semibold text-slate-900">— Senior Lecturer, Faculty of Business Studies</p>
        </article>

        <article class="rounded-[2rem] bg-white p-8 shadow-xl shadow-slate-200/70 border border-slate-200">
          <p class="text-slate-600 leading-7">
            "The auto-save feature saved me during a power outage mid-exam. When I logged back in, everything was exactly where I left it. The immediate feedback on multiple-choice questions helped me understand my performance right away, and the detailed report after grading showed me exactly where to focus my revision."
          </p>
          <p class="mt-6 font-semibold text-slate-900">— Final Year Student, Engineering Program</p>
        </article>
      </div>
    </section>

    <!-- FAQ trigger -->
    <section class="max-w-7xl mx-auto px-6 py-12">
      <div class="rounded-[2rem] border border-slate-200 bg-slate-950 p-10 shadow-xl shadow-black/10">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
          <div>
            <p class="text-sm uppercase tracking-[0.3em] text-indigo-300">Frequently Asked Questions</p>
            <h2 class="mt-4 text-3xl font-extrabold text-white">Have a question? Get quick answers.</h2>
            <p class="mt-3 max-w-2xl text-slate-400 leading-7">
              Open the FAQ panel to read the most common questions without leaving the page. It’s compact, easy to use, and designed for quick reference.
            </p>
          </div>
          <button @click="faqOpen = true" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-lg shadow-indigo-500/20 hover:bg-indigo-700">
            Open FAQ Panel
          </button>
        </div>
      </div>
    </section>

    <!-- Integration and CTA -->
    <section class="max-w-7xl mx-auto px-6 py-8">
      <div class="rounded-3xl border border-slate-200 bg-gradient-to-r from-indigo-100 via-white to-purple-100 p-6 md:p-8 shadow-md shadow-slate-200/30">
        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr] items-center">
          <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-indigo-600">Built for Modern Workflows</p>
            <h2 class="mt-2 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900 leading-tight">Integrate assessment into your existing systems</h2>
            <p class="mt-3.5 text-xs md:text-sm leading-relaxed text-slate-600">
              Our platform integrates seamlessly with your existing systems. The RESTful API enables connection with learning management systems, student information systems, and custom portals. Export data in standard formats for further analysis or record-keeping. Webhook support allows real-time notifications for key events like test completion and result publication.
            </p>
            <div class="mt-5 flex flex-wrap gap-3">
              <a href="/register" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-4.5 py-2.5 text-xs font-semibold text-white shadow-sm shadow-indigo-500/10 hover:bg-indigo-700">Start Your Free Trial Today</a>
              <a href="/login" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-4.5 py-2.5 text-xs font-semibold text-slate-700 hover:border-indigo-300 hover:text-indigo-600">Sign In</a>
            </div>
          </div>
          <div class="rounded-2xl bg-white p-6 shadow-md shadow-slate-200/50 border border-slate-200">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-indigo-600">Ready to Transform Your Assessments?</p>
            <h3 class="mt-2 text-xl md:text-2xl font-semibold text-slate-900 leading-snug">Stop juggling spreadsheets, manual grading, and disconnected tools.</h3>
            <p class="mt-3 text-xs md:text-sm text-slate-600 leading-relaxed">
              Bring your entire assessment workflow into one intelligent platform built for educators, examiners, and learners alike.
            </p>
            <p class="mt-4 text-xs font-semibold text-slate-900">No credit card required. Set up your first questionnaire in minutes.</p>
            <blockquote class="mt-4 rounded-2xl bg-indigo-50 p-4 text-[11px] font-medium text-slate-700">“Questions measure knowledge. Insights build it.”</blockquote>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white/90 py-10">
      <div class="max-w-7xl mx-auto px-6 grid gap-10 lg:grid-cols-4">
        <div>
          <p class="text-xl font-semibold text-slate-900">QuestionnaireApp</p>
          <p class="mt-3 text-sm text-slate-600">Your assessment platform for secure exams, flexible grading, and detailed reporting.</p>
        </div>
        <div>
          <p class="font-semibold text-slate-900">Resources</p>
          <ul class="mt-4 space-y-2 text-sm text-slate-600">
            <li>Documentation</li>
            <li>API Reference</li>
            <li>Tutorial Videos</li>
            <li>Best Practices Guide</li>
            <li>Sample Questionnaires</li>
          </ul>
        </div>
        <div>
          <p class="font-semibold text-slate-900">Support</p>
          <ul class="mt-4 space-y-2 text-sm text-slate-600">
            <li>Help Center</li>
            <li>Contact Support</li>
            <li>System Status</li>
            <li>Community Forum</li>
            <li>Training Workshops</li>
          </ul>
        </div>
        <div>
          <p class="font-semibold text-slate-900">Company</p>
          <ul class="mt-4 space-y-2 text-sm text-slate-600">
            <li>About Us</li>
            <li>Careers</li>
            <li>Partners</li>
            <li>Press Kit</li>
            <li>Contact</li>
          </ul>
        </div>
      </div>
      <div class="mt-10 border-t border-slate-200 pt-6 text-center text-sm text-slate-500">© 2024 QuestionnaireApp. All rights reserved. Terms of Service | Privacy Policy | Cookie Policy</div>
    </footer>

    <transition name="fade">
      <div v-if="faqOpen" class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm">
        <div class="absolute inset-y-0 right-0 flex w-full max-w-md flex-col overflow-hidden bg-slate-950 text-white shadow-2xl shadow-black/40">
          <div class="flex items-center justify-between border-b border-slate-800 px-6 py-5">
            <div>
              <p class="text-sm uppercase tracking-[0.3em] text-indigo-300">FAQ Panel</p>
              <h2 class="mt-2 text-xl font-semibold">Quick answers</h2>
            </div>
            <button @click="faqOpen = false" class="rounded-full bg-slate-800 px-3 py-2 text-slate-200 hover:bg-slate-700">Close</button>
          </div>
          <div class="overflow-y-auto p-6 space-y-6">
            <article>
              <h3 class="text-lg font-semibold text-white">Can I mix different question types in one questionnaire?</h3>
              <p class="mt-2 text-slate-300 leading-7">Yes. You can combine single-choice, multiple-choice, and free-text questions in the same questionnaire with flexible scoring for each type.</p>
            </article>
            <article>
              <h3 class="text-lg font-semibold text-white">How does the retake policy work?</h3>
              <p class="mt-2 text-slate-300 leading-7">Administrators configure limits, cooling-off periods, and score retention rules on a per-questionnaire basis.</p>
            </article>
            <article>
              <h3 class="text-lg font-semibold text-white">What if a student loses connection?</h3>
              <p class="mt-2 text-slate-300 leading-7">Auto-save keeps progress safe, so students can resume in-progress attempts even after a connection issue.</p>
            </article>
            <article>
              <h3 class="text-lg font-semibold text-white">Can examiners grade anonymously?</h3>
              <p class="mt-2 text-slate-300 leading-7">Yes. Blind review mode hides student identity during free-text grading while preserving fairness.</p>
            </article>
            <article>
              <h3 class="text-lg font-semibold text-white">Are there limits on questionnaires?</h3>
              <p class="mt-2 text-slate-300 leading-7">No. The platform scales with your needs—create as many questionnaires and questions as your assessments require.</p>
            </article>
            <article>
              <h3 class="text-lg font-semibold text-white">Can I import questions from other tools?</h3>
              <p class="mt-2 text-slate-300 leading-7">Yes. The CSV import supports questions, options, answers, and point values for smooth migration.</p>
            </article>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>
<script setup>
import { ref } from 'vue'
const faqOpen = ref(false)
</script>
