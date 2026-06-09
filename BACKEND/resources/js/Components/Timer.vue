<template>
  <div 
    :class="timeLeft < 300 ? 'bg-rose-50 border border-rose-200 text-rose-600 shadow-rose-100/40 animate-pulse' : 'bg-blue-50 border border-blue-100 text-blue-700 shadow-blue-100/40'" 
    class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold font-display shadow-sm"
  >
    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
    </svg>
    <span>Time Remaining: {{ formattedTime }}</span>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';

const props = defineProps({
    seconds: {
        type: Number,
        default: 0
    }
});

const emit = defineEmits(['timeout'])

const timeLeft = ref(props.seconds ?? 0);
let interval = null;

watch(() => props.seconds, (newVal) => {
    timeLeft.value = newVal;
});

const formattedTime = computed(() => {
    const minutes = Math.floor(timeLeft.value / 60);
    const seconds = timeLeft.value % 60;
    return `${minutes}:${String(seconds).padStart(2, '0')}`;
});

onMounted(() => {
    interval = setInterval(() => {
        if (timeLeft.value > 0) {
            timeLeft.value--;
            if (timeLeft.value === 0) {
                emit('timeout')
            }
        }
    }, 1000);
});

onUnmounted(() => {
    if (interval) clearInterval(interval);
});
</script>