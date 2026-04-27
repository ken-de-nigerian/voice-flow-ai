<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import AiPresence from '@/components/AiPresence.vue'

const page = usePage<any>()
const isAuthed = computed(() => Boolean(page.props.auth?.user))
const ctaHref = computed(() => (isAuthed.value ? '/dashboard' : '/register'))

const featureIndex = ref(0)
const demoIndex = ref(0)

const features = [
    {
        title: 'Real-time voice loop',
        body: 'Push-to-talk. Immediate AI responses. No fluff.',
    },
    {
        title: 'Interview-grade feedback',
        body: 'Actionable strengths, weaknesses, and better answers.',
    },
    {
        title: 'Session history',
        body: 'Track your progress across roles and interview types.',
    },
]

const demos = [
    {
        label: 'AI Question',
        body: '“Tell me about a time you handled a difficult stakeholder.”',
    },
    {
        label: 'Candidate Answer',
        body: '“I aligned the team by clarifying goals, constraints, and trade-offs…”',
    },
    {
        label: 'AI Feedback',
        body: '“Strong structure. Add specific metrics and a clearer conflict moment.”',
    },
]
</script>

<template>
    <div class="min-h-screen bg-black text-white">
        <Head title="VoiceFlow AI" />

        <main class="mx-auto flex min-h-screen max-w-6xl flex-col px-6 py-12">
            <section class="flex flex-1 flex-col items-center justify-center gap-10">
                <AiPresence state="idle" />

                <div class="text-center">
                    <h1 class="text-balance text-4xl font-semibold tracking-tight md:text-6xl">
                        Practice real interviews with AI
                    </h1>
                    <p class="mt-4 text-pretty text-sm text-white/60 md:text-base">
                        Train your answers under realistic pressure, then get crisp feedback.
                    </p>
                </div>

                <Link
                    :href="ctaHref"
                    class="inline-flex items-center justify-center rounded-full border border-white/30 px-7 py-3 text-sm font-medium tracking-wide hover:border-white/60"
                >
                    Start Interview
                </Link>
            </section>

            <section class="mt-14">
                <h2 class="text-sm font-medium tracking-widest text-white/70">
                    FEATURES
                </h2>

                <div class="mt-5 flex items-center gap-3">
                    <button
                        class="rounded-full border border-white/20 px-4 py-2 text-xs hover:border-white/50"
                        @click="featureIndex = (featureIndex + features.length - 1) % features.length"
                    >
                        Prev
                    </button>
                    <button
                        class="rounded-full border border-white/20 px-4 py-2 text-xs hover:border-white/50"
                        @click="featureIndex = (featureIndex + 1) % features.length"
                    >
                        Next
                    </button>
                </div>

                <div
                    class="mt-5 overflow-x-auto scroll-smooth"
                    style="scrollbar-color: rgba(255, 255, 255, 0.25) transparent"
                >
                    <div class="flex gap-4">
                        <div
                            v-for="(f, i) in features"
                            :key="f.title"
                            class="min-w-70 rounded-2xl border border-white/15 p-6"
                            :class="i === featureIndex ? 'border-white/40' : ''"
                        >
                            <div class="text-sm font-semibold tracking-tight">
                                {{ f.title }}
                            </div>
                            <div class="mt-2 text-sm text-white/60">
                                {{ f.body }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mt-14 pb-8">
                <h2 class="text-sm font-medium tracking-widest text-white/70">
                    DEMO
                </h2>

                <div class="mt-5 flex items-center gap-3">
                    <button
                        class="rounded-full border border-white/20 px-4 py-2 text-xs hover:border-white/50"
                        @click="demoIndex = (demoIndex + demos.length - 1) % demos.length"
                    >
                        Prev
                    </button>
                    <button
                        class="rounded-full border border-white/20 px-4 py-2 text-xs hover:border-white/50"
                        @click="demoIndex = (demoIndex + 1) % demos.length"
                    >
                        Next
                    </button>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <div class="flex gap-4">
                        <div
                            v-for="(d, i) in demos"
                            :key="d.label"
                            class="min-w-[320px] rounded-2xl border border-white/15 p-6"
                            :class="i === demoIndex ? 'border-white/40' : ''"
                        >
                            <div class="text-xs tracking-widest text-white/60">
                                {{ d.label }}
                            </div>
                            <div class="mt-3 text-sm leading-relaxed">
                                {{ d.body }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>

