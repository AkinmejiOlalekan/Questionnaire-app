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

const emit = defineEmits(['timeout'])

const timeLeft = ref(props.seconds ?? 0);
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