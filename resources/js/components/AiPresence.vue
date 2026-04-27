<script setup lang="ts">
defineProps<{ state: 'idle' | 'listening' | 'thinking' | 'speaking' }>()
</script>

<template>
    <div
        class="ai-presence"
        :class="`state-${state}`"
        role="status"
        :aria-label="`AI is ${state}`"
    >
        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <circle
                cx="100"
                cy="100"
                r="80"
                fill="none"
                stroke="white"
                stroke-width="1.5"
            />
            <circle
                cx="100"
                cy="100"
                r="60"
                fill="none"
                stroke="white"
                stroke-width="0.5"
                opacity="0.4"
            />
            <circle cx="100" cy="100" r="40" fill="white" opacity="0.06" />
        </svg>
    </div>
</template>

<style scoped>
.ai-presence {
    width: clamp(120px, 30vw, 480px);
    aspect-ratio: 1;
}
.ai-presence svg {
    width: 100%;
    height: 100%;
    transition: all 300ms ease-in-out;
}

.state-idle svg {
    animation: breathe 6s ease-in-out infinite;
}
.state-listening svg {
    animation: pulse 1.5s ease-in-out infinite;
}
.state-thinking svg {
    animation: think 2s linear infinite;
}
.state-speaking svg {
    animation: pulse 0.8s ease-in-out infinite;
}

@keyframes breathe {
    0%,
    100% {
        transform: scale(1);
        opacity: 0.8;
    }
    50% {
        transform: scale(1.04);
        opacity: 1;
    }
}
@keyframes pulse {
    0%,
    100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.09);
    }
}
@keyframes think {
    0% {
        transform: rotate(0deg) scale(1);
    }
    50% {
        transform: rotate(180deg) scale(0.96);
    }
    100% {
        transform: rotate(360deg) scale(1);
    }
}

@media (prefers-reduced-motion: reduce) {
    .ai-presence svg {
        animation: none !important;
    }
}
</style>

