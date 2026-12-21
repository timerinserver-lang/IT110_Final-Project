<script setup lang="ts">
import { ArrowDownRight, Camera } from '@lucide/vue';
import { ref } from 'vue';

defineProps<{
    projectCount: number;
}>();

const photoMissing = ref(false);

const disciplines = [
    'Full-Stack Development',
    'UI / UX Engineering',
    'Web Systems Architecture',
    'PostgreSQL Databases',
];
</script>

<template>
    <section
        id="about"
        class="relative overflow-hidden bg-[#060a08] pt-24 pb-16 sm:pt-28 sm:pb-24"
    >
        <!-- Full-bleed velvet emerald curtain backdrop spanning from y=0 behind the transparent navbar to the bottom of the hero -->
        <div
            class="pointer-events-none absolute inset-0 z-0"
            aria-hidden="true"
        >
            <img
                src="/images/hero-curtains.jpg"
                alt=""
                class="h-full w-full object-cover object-center"
            />
            <!-- Subtle WCAG readability scrim keeping the emerald folds vivid while guaranteeing crisp contrast for text -->
            <div
                class="absolute inset-0 bg-gradient-to-b from-[#060a08]/65 via-transparent to-[#060a08]"
            />
            <div
                class="absolute inset-0 bg-[radial-gradient(ellipse_48%_60%_at_50%_42%,rgba(6,10,8,0.45)_0%,transparent_78%)]"
            />
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
            <!-- Upper 3-column editorial stage matching the reference image -->
            <div
                class="grid items-center gap-10 lg:grid-cols-12 lg:gap-8"
            >
                <!-- Left column: specialty stack, bio & italic signature -->
                <div class="order-2 lg:order-1 lg:col-span-4">
                    <ul
                        class="space-y-1.5 text-[11px] font-medium tracking-[0.22em] text-[#efece6] uppercase"
                    >
                        <li v-for="item in disciplines" :key="item">
                            {{ item }}
                        </li>
                    </ul>

                    <div
                        class="my-6 h-px w-10 bg-[#d8ba7f]/65"
                        aria-hidden="true"
                    />

                    <p
                        class="max-w-xs text-sm leading-relaxed text-[#b8bdb5] sm:text-[15px]"
                    >
                        I craft resilient, database-driven web applications and
                        refined digital experiences that pair clean Laravel
                        architecture with expressive Vue interfaces.
                    </p>

                    <p
                        class="mt-6 font-serif text-3xl text-[#d8ba7f] italic"
                    >
                        Jobert Jan
                    </p>
                    <p
                        class="mt-1 text-[11px] tracking-[0.2em] text-[#b8bdb5] uppercase"
                    >
                        Caraga State University · IT 110
                    </p>
                </div>

                <!-- Center column: Frameless seamless editorial portrait -->
                <div class="order-1 lg:order-2 lg:col-span-4">
                    <figure class="relative mx-auto w-full max-w-[430px]">
                        <div class="relative aspect-[3/4] w-full overflow-hidden">
                            <!-- Automatically displays your seamless studio portrait from public/images/profile.jpg -->
                            <img
                                v-if="!photoMissing"
                                src="/images/profile.jpg?v=2"
                                alt="Portrait of Jobert Jan"
                                class="h-full w-full object-cover object-top [mask-image:radial-gradient(ellipse_72%_80%_at_50%_46%,#000_48%,transparent_96%)]"
                                @error="photoMissing = true"
                            />

                            <!-- Editorial portrait placeholder shown only if profile.jpg is missing -->
                            <div
                                v-else
                                class="flex h-full w-full flex-col items-center justify-between p-6 text-center"
                            >
                                <span
                                    class="text-[10px] tracking-[0.26em] text-[#d8ba7f]/85 uppercase"
                                >
                                    Portrait Slot
                                </span>

                                <div
                                    class="flex flex-col items-center gap-4"
                                >
                                    <div
                                        class="relative flex h-28 w-28 items-center justify-center rounded-full border border-[#d8ba7f]/35 bg-[#060a08]/60"
                                        aria-hidden="true"
                                    >
                                        <span
                                            class="font-serif text-4xl font-medium tracking-widest text-[#d8ba7f]"
                                        >
                                            JJ
                                        </span>
                                    </div>

                                    <div class="space-y-1.5">
                                        <p
                                            class="inline-flex items-center gap-1.5 text-xs font-medium tracking-[0.16em] text-[#f2e1b9] uppercase"
                                        >
                                            <Camera class="h-3.5 w-3.5 text-[#d8ba7f]" />
                                            Your Photo Here
                                        </p>
                                        <p
                                            class="max-w-[210px] text-xs leading-relaxed text-[#b8bdb5]"
                                        >
                                            Drop your portrait at
                                            <code
                                                class="rounded bg-[#060a08]/80 px-1.5 py-0.5 text-[11px] text-[#f2e1b9]"
                                                >public/images/profile.jpg</code
                                            >
                                            to display it automatically.
                                        </p>
                                    </div>
                                </div>

                                <span
                                    class="text-[10px] tracking-[0.24em] text-[#b8bdb5]/80 uppercase"
                                >
                                    3 : 4 Editorial Frame
                                </span>
                            </div>

                            <!-- Soft perimeter & bottom vignette dissolving portrait cleanly into obsidian hero canvas -->
                            <div
                                class="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-32 bg-gradient-to-t from-[#060a08] via-[#060a08]/65 to-transparent"
                                aria-hidden="true"
                            />
                            <div
                                class="pointer-events-none absolute inset-x-0 top-0 z-10 h-16 bg-gradient-to-b from-[#060a08]/80 to-transparent"
                                aria-hidden="true"
                            />
                        </div>
                    </figure>
                </div>

                <!-- Right column: edition meta + rotating circular gold starburst emblem -->
                <div
                    class="order-3 flex flex-col items-start gap-8 lg:col-span-4 lg:items-end lg:text-right"
                >
                    <div
                        class="text-[11px] font-medium tracking-[0.22em] text-[#efece6] uppercase"
                    >
                        <p class="text-[#d8ba7f]">2026</p>
                        <p class="mt-0.5">Full-Stack Developer</p>
                        <p class="text-[#b8bdb5]">Portfolio</p>
                    </div>

                    <!-- Circular gold starburst badge echoing reference -->
                    <div
                        class="relative flex h-32 w-32 items-center justify-center sm:h-36 sm:w-36"
                        aria-hidden="true"
                    >
                        <svg
                            viewBox="0 0 140 140"
                            class="animate-slow-spin h-full w-full text-[#d8ba7f]"
                        >
                            <defs>
                                <path
                                    id="hero-emblem-circle"
                                    d="M 70, 70 m -50, 0 a 50,50 0 1,1 100,0 a 50,50 0 1,1 -100,0"
                                />
                            </defs>
                            <text
                                fill="currentColor"
                                font-size="9.5"
                                letter-spacing="3.2"
                                font-family="Instrument Sans, sans-serif"
                            >
                                <textPath href="#hero-emblem-circle">
                                    BUILDING SYSTEMS • CRAFTING LEGACY •
                                </textPath>
                            </text>
                        </svg>
                        <svg
                            viewBox="0 0 48 48"
                            class="absolute h-10 w-10 text-[#d8ba7f]"
                            fill="currentColor"
                        >
                            <path
                                d="M24 2 L27.5 18.5 L44 24 L27.5 29.5 L24 46 L20.5 29.5 L4 24 L20.5 18.5 Z"
                            />
                        </svg>
                    </div>

                    <div
                        class="text-xs tracking-[0.18em] text-[#b8bdb5] uppercase"
                    >
                        <span class="font-semibold text-[#f2e1b9]">{{
                            projectCount
                        }}</span>
                        {{
                            projectCount === 1
                                ? 'Published Project'
                                : 'Published Projects'
                        }}
                    </div>
                </div>
            </div>

            <!-- Monumental gold serif PORTFOLIO headline anchored across the bottom -->
            <div class="relative z-20 mt-4 text-center sm:-mt-16">
                <h1
                    class="gold-gradient-text font-serif text-[clamp(3.1rem,11.5vw,8.75rem)] leading-[0.9] font-normal tracking-[0.06em] uppercase select-none"
                >
                    Portfolio
                </h1>

                <p
                    class="mt-4 text-[11px] font-medium tracking-[0.38em] text-[#efece6] uppercase sm:text-xs"
                >
                    Architecture. Design. Impact.
                </p>

                <div
                    class="mt-8 flex flex-wrap items-center justify-center gap-4"
                >
                    <a
                        href="#projects"
                        class="inline-flex items-center gap-2 rounded-sm bg-[#d8ba7f] px-6 py-3 text-xs font-semibold tracking-[0.18em] text-[#060a08] uppercase transition hover:bg-[#e5c78b]"
                    >
                        Explore Selected Work
                        <ArrowDownRight class="h-4 w-4" />
                    </a>
                    <a
                        href="#contact"
                        class="inline-flex items-center gap-2 rounded-sm border border-[#d8ba7f]/45 bg-[#060a08]/50 px-6 py-3 text-xs font-semibold tracking-[0.18em] text-[#f2e1b9] uppercase transition hover:border-[#d8ba7f] hover:bg-[#0c1d16]"
                    >
                        Start a Conversation
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
