<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AiPresence from '@/components/AiPresence.vue'
import { useSessionStore } from '@/stores/session'
import { useLiveKit } from '@/composables/useLiveKit'
import { useReverb } from '@/composables/useReverb'

const props = defineProps<{
    session: any
    livekitToken: string | null
    roomName: string
}>()

const sessionStore = useSessionStore()
const { connect, disconnect, toggleMic, isMicActive } = useLiveKit()
const { subscribeToSession, unsubscribe } = useReverb()

const isConnecting = ref(false)

const transcriptOverlay = computed(() => {
    const question =
        sessionStore.turns.length > 0
            ? sessionStore.turns[sessionStore.turns.length - 1].ai_question
            : ''

    const partial = sessionStore.transcript
    const lines = []
    if (question) lines.push(`AI: ${question}`)
    if (partial) lines.push(`You: ${partial}`)
    return lines.join('\n')
})

function confirmLeave(message = 'Leave this interview? Your session will end.') {
    return window.confirm(message)
}

async function endInterview() {
    if (!confirmLeave('End the interview now?')) {
        return
    }
    router.delete('/sessions/' + props.session.id)
}

function beforeUnloadHandler(e: BeforeUnloadEvent) {
    e.preventDefault()
    e.returnValue = ''
}

const inertiaBeforeHandler = (event: any) => {
    if (!confirmLeave('Leave the interview page?')) {
        event.preventDefault()
    }
}

onMounted(async () => {
    sessionStore.currentSession = props.session

    window.addEventListener('beforeunload', beforeUnloadHandler)
    router.on('before', inertiaBeforeHandler)

    subscribeToSession(props.session.id)

    if (!props.livekitToken) {
        return
    }

    isConnecting.value = true
    try {
        await connect(props.livekitToken, import.meta.env.VITE_LIVEKIT_URL)
    } finally {
        isConnecting.value = false
    }
})

onBeforeUnmount(async () => {
    window.removeEventListener('beforeunload', beforeUnloadHandler)
    // Inertia v3 doesn't currently expose an "off" helper; safe to re-register once per mount.
    unsubscribe(props.session.id)
    await disconnect()
    sessionStore.reset()
})
</script>

<template>
    <div class="relative min-h-screen bg-black text-white">
        <Head title="Interview" />

        <button
            class="absolute right-4 top-4 z-20 rounded-full border border-white/25 px-4 py-2 text-xs hover:border-white/60"
            @click="endInterview"
        >
            End Interview
        </button>

        <div class="flex min-h-screen flex-col">
            <div class="relative flex flex-1 items-center justify-center pt-14">
                <AiPresence :state="sessionStore.agentState" />

                <pre
                    class="pointer-events-none absolute inset-x-6 bottom-6 top-6 overflow-hidden whitespace-pre-wrap break-words text-xs text-white/20 md:inset-x-12 md:text-sm"
                >{{ transcriptOverlay }}</pre>

                <div
                    v-if="isConnecting"
                    class="absolute bottom-8 left-1/2 -translate-x-1/2 text-xs text-white/60"
                >
                    Connecting…
                </div>
            </div>

            <div class="pb-10 pt-6">
                <div class="flex items-center justify-center">
                    <button
                        class="flex h-20 w-20 items-center justify-center rounded-full border border-white/25 text-sm transition"
                        :class="
                            isMicActive
                                ? 'bg-white text-black'
                                : 'bg-black text-white hover:border-white/60'
                        "
                        @mousedown.prevent="toggleMic"
                        @mouseup.prevent="toggleMic"
                        @touchstart.prevent="toggleMic"
                        @touchend.prevent="toggleMic"
                        aria-label="Push to talk"
                    >
                        <span class="select-none">
                            {{ isMicActive ? 'ON' : 'MIC' }}
                        </span>
                    </button>
                </div>

                <div
                    v-if="!livekitToken"
                    class="mt-4 text-center text-xs text-white/60"
                >
                    Refresh detected. A new LiveKit token is required to reconnect.
                </div>
            </div>
        </div>
    </div>
</template>

