<template>
    <div class="font-bold text-red-600">
        {{ formattedTime }}
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    seconds: {
        type: Number,
        default: 0
    }
});

const timeLeft = ref(props.seconds);
let interval = null;

const formattedTime = computed(() => {
    const minutes = Math.floor(timeLeft.value / 60);
    const seconds = timeLeft.value % 60;
    return `${minutes}:${String(seconds).padStart(2, '0')}`;
});

onMounted(() => {
    interval = setInterval(() => {
        if (timeLeft.value > 0) {
            timeLeft.value--;
        }
    }, 1000);
});

onUnmounted(() => {
    clearInterval(interval);
});
</script>