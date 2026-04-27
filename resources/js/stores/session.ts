import { defineStore } from 'pinia'
import { ref } from 'vue'

interface Turn {
    turn_index: number
    user_transcript: string
    ai_question: string
}

export const useSessionStore = defineStore('session', () => {
    const agentState = ref<'idle' | 'listening' | 'thinking' | 'speaking'>(
        'idle',
    )
    const transcript = ref('')
    const turns = ref<Turn[]>([])
    const currentSession = ref<any>(null)

    function reset() {
        agentState.value = 'idle'
        transcript.value = ''
        turns.value = []
        currentSession.value = null
    }

    return { agentState, transcript, turns, currentSession, reset }
})
