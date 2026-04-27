import Echo from 'laravel-echo'
import Pusher from 'pusher-js'
import { useSessionStore } from '@/stores/session'
import { router } from '@inertiajs/vue3'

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

export function useReverb() {
    const sessionStore = useSessionStore()

    function subscribeToSession(sessionId: string) {
        getEcho()
            .private(`session.${sessionId}`)
            .listen('.agent.state.changed', (e: { state: string }) => {
                sessionStore.agentState = e.state as any
            })
            .listen('.transcript.partial', (e: { partial: string }) => {
                sessionStore.transcript = e.partial
            })
            .listen('.turn.completed', (e: any) => {
                sessionStore.turns.push(e)
            })
            .listen('.feedback.report.ready', (e: { session_id: string }) => {
                router.visit(`/feedback/${e.session_id}`)
            })
    }

    function unsubscribe(sessionId: string) {
        getEcho().leave(`session.${sessionId}`)
    }

    return { subscribeToSession, unsubscribe }
}

