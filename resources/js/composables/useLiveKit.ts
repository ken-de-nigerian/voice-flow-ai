import { ref } from 'vue'
import { Room, RoomEvent, Track } from 'livekit-client'
import { useSessionStore } from '@/stores/session'

let room: Room | null = null
const isMicActive = ref(false)

export function useLiveKit() {
    const sessionStore = useSessionStore()

    async function connect(token: string, url: string) {
        room = new Room()
        await room.connect(url, token)
        await room.localParticipant.setMicrophoneEnabled(false)

        room.on(RoomEvent.TrackSubscribed, (track) => {
            if (track.kind === Track.Kind.Audio) {
                track.attach()
            }
        })
    }

    async function disconnect() {
        await room?.disconnect()
        isMicActive.value = false
        room = null
    }

    async function toggleMic() {
        if (!room) {
            return
        }

        isMicActive.value = !isMicActive.value
        await room.localParticipant.setMicrophoneEnabled(isMicActive.value)
        sessionStore.agentState = isMicActive.value ? 'listening' : 'thinking'
    }

    return { connect, disconnect, toggleMic, isMicActive }
}

