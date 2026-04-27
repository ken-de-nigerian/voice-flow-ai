<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3'
import { computed, ref, watch } from 'vue'

const props = defineProps<{
    sessions: Array<any>
}>()

const isModalOpen = ref(false)
const isLoading = computed(() => props.sessions === undefined || props.sessions === null)

const form = useForm({
    interview_type: 'behavioral',
    job_role: '',
})

function openModal() {
    isModalOpen.value = true
}

function closeModal() {
    isModalOpen.value = false
}

function submit() {
    form.post('/sessions', {
        onSuccess: () => {
            form.reset('job_role')
            closeModal()
        },
    })
}

watch(isModalOpen, (open) => {
    if (!open) {
        form.clearErrors()
    }
})

function formatDate(iso?: string) {
    if (!iso) {
        return ''
    }

    try {
        return new Date(iso).toLocaleDateString()
    } catch {
        return iso
    }
}
</script>

<template>
    <div class="min-h-full">
        <Head title="Dashboard" />

        <div class="mx-auto flex max-w-6xl flex-col gap-6 p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <div class="text-lg font-semibold tracking-tight">
                        Your interviews
                    </div>
                    <div class="text-sm text-muted-foreground">
                        Start a new session or review past feedback.
                    </div>
                </div>

                <button
                    class="rounded-full bg-black px-5 py-2 text-sm font-medium text-white hover:bg-black/90 dark:bg-white dark:text-black dark:hover:bg-white/90"
                    @click="openModal"
                >
                    Start New Interview
                </button>
            </div>

            <div v-if="isLoading" class="flex gap-4 overflow-x-auto">
                <div
                    v-for="i in 4"
                    :key="i"
                    class="min-w-[280px] animate-pulse rounded-2xl border border-border p-5"
                >
                    <div class="h-4 w-2/3 rounded bg-muted"></div>
                    <div class="mt-3 h-3 w-1/3 rounded bg-muted"></div>
                    <div class="mt-6 h-8 w-20 rounded bg-muted"></div>
                </div>
            </div>

            <div v-else>
                <div
                    v-if="sessions.length === 0"
                    class="rounded-2xl border border-border p-8 text-center"
                >
                    <div class="text-base font-semibold">
                        No sessions yet
                    </div>
                    <div class="mt-2 text-sm text-muted-foreground">
                        Start your first interview to get feedback and a score.
                    </div>
                    <button
                        class="mt-6 rounded-full bg-black px-5 py-2 text-sm font-medium text-white hover:bg-black/90 dark:bg-white dark:text-black dark:hover:bg-white/90"
                        @click="openModal"
                    >
                        Start Interview
                    </button>
                </div>

                <div v-else class="overflow-x-auto">
                    <div class="flex gap-4 pb-2">
                        <button
                            v-for="s in sessions"
                            :key="s.id"
                            class="min-w-[280px] rounded-2xl border border-border p-5 text-left hover:border-foreground/30"
                            @click="router.visit('/feedback/' + s.id)"
                        >
                            <div class="text-sm font-semibold tracking-tight">
                                {{ s.job_role }}
                            </div>
                            <div class="mt-1 text-xs text-muted-foreground">
                                {{ s.interview_type }} • {{ formatDate(s.started_at) }}
                            </div>

                            <div class="mt-6 flex items-center justify-between">
                                <div class="text-xs text-muted-foreground">
                                    Score
                                </div>
                                <div class="text-lg font-semibold tabular-nums">
                                    {{ s.feedback_report?.overall_score ?? '—' }}
                                </div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div
            v-if="isModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-6"
            @click.self="closeModal"
        >
            <div class="w-full max-w-md rounded-2xl bg-background p-6 shadow-xl">
                <div class="text-base font-semibold">
                    Start a new interview
                </div>
                <div class="mt-1 text-sm text-muted-foreground">
                    Choose an interview type and your target role.
                </div>

                <form class="mt-6 space-y-4" @submit.prevent="submit">
                    <div class="space-y-2">
                        <label class="text-xs font-medium">Interview type</label>
                        <select
                            v-model="form.interview_type"
                            class="w-full rounded-xl border border-border bg-background px-3 py-2 text-sm"
                        >
                            <option value="behavioral">Behavioral</option>
                            <option value="technical">Technical</option>
                            <option value="role_specific">Role Specific</option>
                        </select>
                        <div v-if="form.errors.interview_type" class="text-xs text-red-500">
                            {{ form.errors.interview_type }}
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-medium">Job role</label>
                        <input
                            v-model="form.job_role"
                            type="text"
                            placeholder="e.g. Frontend Engineer"
                            class="w-full rounded-xl border border-border bg-background px-3 py-2 text-sm"
                        />
                        <div v-if="form.errors.job_role" class="text-xs text-red-500">
                            {{ form.errors.job_role }}
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button
                            type="button"
                            class="rounded-full border border-border px-4 py-2 text-sm hover:bg-muted"
                            @click="closeModal"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="rounded-full bg-black px-4 py-2 text-sm font-medium text-white hover:bg-black/90 dark:bg-white dark:text-black dark:hover:bg-white/90"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Starting…' : 'Start' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
