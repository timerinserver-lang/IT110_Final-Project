<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ArrowUp } from '@lucide/vue';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import ContactSection from '@/components/portfolio/ContactSection.vue';
import HeroProfile from '@/components/portfolio/HeroProfile.vue';
import PortfolioNavbar from '@/components/portfolio/PortfolioNavbar.vue';
import ProjectsSection from '@/components/portfolio/ProjectsSection.vue';
import SkillsSection from '@/components/portfolio/SkillsSection.vue';
import TechStripSection from '@/components/portfolio/TechStripSection.vue';
import type { Project } from '@/types';

defineProps<{
    projects: Project[];
}>();

const showBackToTop = ref(false);

function handleScroll(): void {
    showBackToTop.value = window.scrollY > 450;
}

function scrollToTop(): void {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true });
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <Head title="Jobert Jan — Portfolio" />

    <div class="min-h-screen bg-[#060a08] text-[#efece6] antialiased">
        <PortfolioNavbar />

        <main id="main-content" tabindex="-1">
            <HeroProfile :project-count="projects.length" />
            <SkillsSection />
            <ProjectsSection :projects="projects" />
            <TechStripSection :project-count="projects.length" />
            <ContactSection />
        </main>

        <footer class="border-t border-[#d8ba7f]/18 bg-[#050806] py-6">
            <div
                class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 text-center text-[10px] tracking-[0.22em] text-[#b8bdb5] uppercase sm:flex-row sm:px-6 sm:text-left lg:px-10"
            >
                <p>
                    &copy; {{ new Date().getFullYear() }} Jobert Jan. All Rights
                    Reserved.
                </p>
                <p class="text-[#d8ba7f]/85">
                    Building Systems. Crafting Experiences.
                </p>
            </div>
        </footer>

        <button
            v-if="showBackToTop"
            type="button"
            class="fixed right-5 bottom-5 z-30 flex h-11 w-11 items-center justify-center rounded-sm border border-[#d8ba7f]/55 bg-[#0c1d16]/95 text-[#d8ba7f] shadow-lg backdrop-blur-sm transition hover:bg-[#d8ba7f] hover:text-[#060a08]"
            aria-label="Back to top"
            @click="scrollToTop"
        >
            <ArrowUp class="h-4 w-4" />
        </button>
    </div>
</template>
