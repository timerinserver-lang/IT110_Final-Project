<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="velvet-hero-bg flex min-h-svh flex-col items-center justify-center gap-6 px-4 py-10 sm:p-10"
    >
        <div class="w-full max-w-md">
            <div class="mb-6 flex justify-center">
                <Link
                    :href="home()"
                    class="inline-flex items-center gap-2 text-xs font-medium tracking-[0.18em] text-[#b8bdb5] uppercase transition hover:text-[#d8ba7f]"
                >
                    <ArrowLeft class="h-3.5 w-3.5" />
                    Back to Portfolio
                </Link>
            </div>

            <div
                class="rounded-2xl border border-[#d8ba7f]/25 bg-[#0c1d16]/90 p-7 shadow-2xl backdrop-blur-sm sm:p-9"
            >
                <div class="mb-8 flex flex-col items-center gap-4 text-center">
                    <Link
                        :href="home()"
                        class="flex h-12 w-12 items-center justify-center rounded-md border border-[#d8ba7f]/45 bg-[#060a08] font-serif text-xl font-semibold tracking-widest text-[#d8ba7f] transition hover:border-[#e5c78b]"
                        aria-label="Jobert Jan Portfolio Home"
                    >
                        JJ
                    </Link>

                    <div class="space-y-1.5">
                        <h1
                            class="font-serif text-3xl font-medium tracking-wide text-[#f2e1b9]"
                        >
                            {{ title }}
                        </h1>
                        <p class="text-sm text-[#b8bdb5]">
                            {{ description }}
                        </p>
                    </div>
                </div>

                <slot />
            </div>

            <p
                class="mt-6 text-center text-[11px] tracking-[0.2em] text-[#b8bdb5]/80 uppercase"
            >
                Jobert Jan · IT 110 Portfolio
            </p>
        </div>
    </div>
</template>
