<script setup lang="ts">
import { Database, LayoutTemplate, Server, Sparkles } from '@lucide/vue';

const pillars = [
    {
        title: 'Frontend',
        icon: LayoutTemplate,
        description:
            'Accessible, responsive interfaces crafted with Vue 3, Inertia.js, TypeScript, Tailwind CSS, and FormKit.',
    },
    {
        title: 'Backend',
        icon: Server,
        description:
            'Structured Laravel 13 MVC architecture, owner authorization middleware, and strict Form Request validation.',
    },
    {
        title: 'Database',
        icon: Database,
        description:
            'Normalized PostgreSQL 18 schemas with proper indexing, timezone-aware timestamps, and Eloquent relations.',
    },
    {
        title: 'Engineering',
        icon: Sparkles,
        description:
            'Quality-first workflows powered by Laravel Herd, Vite, Git, PHPUnit feature tests, and PHPStan level 7.',
    },
];
</script>

<template>
    <section
        id="skills"
        class="velvet-band-bg border-y border-[#d8ba7f]/22 py-16 sm:py-20"
    >
        <div
            class="mx-auto grid max-w-7xl items-start gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-10"
        >
            <div class="lg:col-span-4">
                <h2
                    class="font-serif text-3xl leading-[1.08] font-normal tracking-[0.04em] text-[#efece6] uppercase sm:text-4xl"
                >
                    Skills
                    <br />
                    That Drive
                    <br />
                    <span class="text-[#d8ba7f] italic">Excellence</span>
                </h2>
            </div>

            <div class="grid gap-8 sm:grid-cols-2 lg:col-span-8 lg:grid-cols-4">
                <article
                    v-for="pillar in pillars"
                    :key="pillar.title"
                    class="flex flex-col"
                >
                    <component
                        :is="pillar.icon"
                        class="h-6 w-6 stroke-[1.4] text-[#d8ba7f]"
                        aria-hidden="true"
                    />
                    <h3
                        class="mt-4 text-xs font-semibold tracking-[0.18em] text-[#efece6] uppercase"
                    >
                        {{ pillar.title }}
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#b8bdb5]">
                        {{ pillar.description }}
                    </p>
                </article>
            </div>
        </div>
    </section>
</template>
