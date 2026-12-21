<script setup lang="ts">
import { Pause, Play } from '@lucide/vue';
import { ref } from 'vue';

defineProps<{
    projectCount: number;
}>();

const isPaused = ref(false);

const stackLogos = [
    { name: 'Laravel', style: 'font-serif text-2xl tracking-[0.06em]' },
    { name: 'VUE.JS', style: 'font-sans text-lg font-semibold tracking-[0.22em]' },
    { name: 'Inertia', style: 'font-serif text-2xl italic tracking-[0.05em]' },
    { name: 'POSTGRESQL', style: 'font-sans text-sm font-semibold tracking-[0.22em]' },
    { name: 'TypeScript', style: 'font-serif text-2xl tracking-[0.04em]' },
    { name: 'TAILWIND', style: 'font-sans text-sm font-semibold tracking-[0.24em]' },
    { name: 'FormKit', style: 'font-serif text-2xl italic tracking-[0.04em]' },
    { name: 'PHP 8.5', style: 'font-sans text-sm font-semibold tracking-[0.24em]' },
    { name: 'VITE', style: 'font-sans text-base font-semibold tracking-[0.28em]' },
];
</script>

<template>
    <section
        aria-label="Core technology stack and engineering statement"
        class="bg-[#060a08] pb-16 sm:pb-24"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
            <!-- Framed technology marquee echoing "TRUSTED BY VISIONARY BRANDS" -->
            <div class="border border-[#d8ba7f]/22 bg-[#08120e]/80 px-6 py-10">
                <div class="relative flex items-center justify-center">
                    <p
                        class="text-center text-[11px] font-medium tracking-[0.28em] text-[#b8bdb5] uppercase"
                    >
                        Built With Proven Technologies
                    </p>

                    <button
                        type="button"
                        class="absolute right-0 inline-flex h-8 w-8 items-center justify-center rounded-sm border border-[#d8ba7f]/30 text-[#d8ba7f] transition hover:border-[#d8ba7f] hover:bg-[#10281e]"
                        :aria-pressed="isPaused"
                        :aria-label="
                            isPaused
                                ? 'Resume technology carousel'
                                : 'Pause technology carousel'
                        "
                        @click="isPaused = !isPaused"
                    >
                        <Play v-if="isPaused" class="h-3.5 w-3.5" />
                        <Pause v-else class="h-3.5 w-3.5" />
                    </button>
                </div>

                <div
                    :class="[
                        'tech-marquee-container mt-8 overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_8%,black_92%,transparent)]',
                        isPaused ? 'tech-marquee-paused' : '',
                    ]"
                >
                    <div class="animate-tech-marquee items-center">
                        <!-- Primary accessible track -->
                        <ul class="flex shrink-0 items-center">
                            <li
                                v-for="tech in stackLogos"
                                :key="tech.name"
                                class="flex shrink-0 items-center"
                            >
                                <span
                                    :class="[
                                        'px-7 whitespace-nowrap text-[#f2e1b9]/90 transition hover:text-[#d8ba7f]',
                                        tech.style,
                                    ]"
                                >
                                    {{ tech.name }}
                                </span>
                                <span
                                    class="text-[10px] text-[#d8ba7f]/45"
                                    aria-hidden="true"
                                >
                                    &#9670;
                                </span>
                            </li>
                        </ul>

                        <!-- Seamless duplicate track (hidden from screen readers & reduced-motion users) -->
                        <ul
                            class="tech-marquee-duplicate flex shrink-0 items-center"
                            aria-hidden="true"
                        >
                            <li
                                v-for="tech in stackLogos"
                                :key="`dup-${tech.name}`"
                                class="flex shrink-0 items-center"
                            >
                                <span
                                    :class="[
                                        'px-7 whitespace-nowrap text-[#f2e1b9]/90 transition hover:text-[#d8ba7f]',
                                        tech.style,
                                    ]"
                                >
                                    {{ tech.name }}
                                </span>
                                <span class="text-[10px] text-[#d8ba7f]/45">
                                    &#9670;
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Split editorial quote & highlights panel echoing reference quote card -->
            <div
                class="grid border-x border-b border-[#d8ba7f]/22 lg:grid-cols-12"
            >
                <div
                    class="velvet-band-bg flex flex-col justify-center p-8 sm:p-10 lg:col-span-7"
                >
                    <blockquote class="space-y-4">
                        <span
                            class="block font-serif text-5xl leading-none text-[#d8ba7f]"
                            aria-hidden="true"
                        >
                            &ldquo;
                        </span>
                        <p
                            class="max-w-xl font-serif text-xl leading-relaxed text-[#efece6] sm:text-2xl"
                        >
                            Every web system should pair rock-solid backend
                            architecture with an interface that feels
                            effortless, accessible, and unmistakable.
                        </p>
                        <footer
                            class="pt-2 text-[11px] font-medium tracking-[0.2em] text-[#d8ba7f] uppercase"
                        >
                            &mdash; Jobert Jan, BS Information Technology · CSU
                        </footer>
                    </blockquote>
                </div>

                <div
                    class="grid grid-cols-3 divide-x divide-[#d8ba7f]/20 border-t border-[#d8ba7f]/22 bg-[#08120e] lg:col-span-5 lg:border-t-0 lg:border-l"
                >
                    <div
                        class="flex flex-col items-center justify-center p-6 text-center"
                    >
                        <span
                            class="font-serif text-3xl font-medium text-[#d8ba7f] sm:text-4xl"
                        >
                            {{ projectCount }}
                        </span>
                        <span
                            class="mt-2 text-[10px] tracking-[0.2em] text-[#b8bdb5] uppercase"
                        >
                            Projects
                        </span>
                    </div>

                    <div
                        class="flex flex-col items-center justify-center p-6 text-center"
                    >
                        <span
                            class="font-serif text-3xl font-medium text-[#d8ba7f] sm:text-4xl"
                        >
                            PG18
                        </span>
                        <span
                            class="mt-2 text-[10px] tracking-[0.2em] text-[#b8bdb5] uppercase"
                        >
                            Database
                        </span>
                    </div>

                    <div
                        class="flex flex-col items-center justify-center p-6 text-center"
                    >
                        <span
                            class="font-serif text-3xl font-medium text-[#d8ba7f] sm:text-4xl"
                        >
                            AA
                        </span>
                        <span
                            class="mt-2 text-[10px] tracking-[0.2em] text-[#b8bdb5] uppercase"
                        >
                            WCAG 2.0
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
