<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import Echo from 'laravel-echo'
import Pusher from 'pusher-js'
import AiPresence from '@/components/AiPresence.vue'

const props = defineProps<{
    session: any
    report: any | null
}>()

const isWaiting = computed(() => props.report === null)
const startedAt = computed(() =>
    props.session?.started_at ? new Date(props.session.started_at) : null,
)
const endedAt = computed(() =>
    props.session?.ended_at ? new Date(props.session.ended_at) : null,
)
const durationText = computed(() => {
    if (!startedAt.value || !endedAt.value) return '—'
    const ms = endedAt.value.getTime() - startedAt.value.getTime()
    const mins = Math.max(0, Math.round(ms / 60000))
    return `${mins} min`
})

declare global {
    interface Window {
        Pusher: typeof Pusher
    }
}
window.Pusher = Pusher

let echo: Echo<any> | null = null

function getEcho(): Echo<any> {
    if (!echo) {
        echo = new Echo({
            broadcaster: 'reverb',
            key: import.meta.env.VITE_REVERB_APP_KEY,
            wsHost: import.meta.env.VITE_REVERB_HOST,
            wsPort: Number(import.meta.env.VITE_REVERB_PORT),
            wssPort: Number(import.meta.env.VITE_REVERB_PORT),
            forceTLS: import.meta.env.VITE_REVERB_SCHEME === 'https',
            enabledTransports: ['ws', 'wss'],
        })
    }
    return echo
}

onMounted(() => {
    if (isWaiting.value) {
        getEcho()
            .private(`session.${props.session.id}`)
            .listen('.feedback.report.ready', () => {
                router.reload({ only: ['report'] })
            })
    }
})

onBeforeUnmount(() => {
    if (isWaiting.value) {
        getEcho().leave(`session.${props.session.id}`)
    }
})
</script>

<template>
    <div class="min-h-screen bg-black text-white">
        <Head title="Feedback" />

        <div class="mx-auto max-w-6xl px-6 py-12">
            <div v-if="report === null" class="flex flex-col items-center gap-8">
                <AiPresence state="thinking" />
                <div class="text-center">
                    <div class="text-lg font-semibold">
                        Generating your report…
                    </div>
                    <div class="mt-2 text-sm text-white/60">
                        This usually takes under a minute.
                    </div>
                </div>
            </div>

            <div v-else>
                <div class="flex flex-col gap-10">
                    <div class="text-center">
                        <div class="text-7xl font-semibold leading-none tabular-nums">
                            {{ report.overall_score }}
                        </div>
                        <div class="mt-3 text-sm text-white/60">
                            Overall score
                        </div>
                    </div>

                    <div class="mx-auto max-w-3xl text-center text-sm text-white/70">
                        {{ report.summary }}
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div class="rounded-2xl border border-white/15 p-6">
                            <div class="text-sm font-semibold">
                                Strengths
                            </div>
                            <ul class="mt-4 list-disc space-y-2 pl-5 text-sm text-white/70">
                                <li v-for="s in report.strengths" :key="s">
                                    {{ s }}
                                </li>
                            </ul>
                        </div>

                        <div class="rounded-2xl border border-white/15 p-6">
                            <div class="text-sm font-semibold">
                                Weaknesses
                            </div>
                            <ul class="mt-4 list-disc space-y-2 pl-5 text-sm text-white/70">
                                <li v-for="w in report.weaknesses" :key="w">
                                    {{ w }}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div>
                        <div class="text-sm font-semibold">
                            Improved Answers
                        </div>
                        <div class="mt-4 overflow-x-auto">
                            <div class="flex gap-4 pb-2">
                                <div
                                    v-for="(a, i) in report.improved_answers"
                                    :key="i"
                                    class="min-w-[320px] rounded-2xl border border-white/15 p-6"
                                >
                                    <div class="text-xs text-white/50">
                                        Turn {{ a.turn }}
                                    </div>
                                    <div class="mt-3 text-sm">
                                        {{ a.question }}
                                    </div>

                                    <div class="mt-4 text-xs text-white/50">
                                        Original
                                    </div>
                                    <div class="mt-2 text-sm text-white/60">
                                        {{ a.original_answer }}
                                    </div>

                                    <div class="mt-4 text-xs text-white/50">
                                        Improved
                                    </div>
                                    <div class="mt-2 text-sm">
                                        {{ a.improved_answer }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-4 text-xs text-white/60">
                        <div>
                            Date:
                            {{
                                session.started_at
                                    ? new Date(session.started_at).toLocaleDateString()
                                    : '—'
                            }}
                        </div>
                        <div>Duration: {{ durationText }}</div>
                        <div>Type: {{ session.interview_type }}</div>
                    </div>

                    <div class="flex justify-center">
                        <button
                            class="rounded-full border border-white/25 px-6 py-3 text-sm hover:border-white/60"
                            @click="router.visit('/dashboard')"
                        >
                            Start New Interview
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

