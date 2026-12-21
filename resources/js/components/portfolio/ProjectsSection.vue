<script setup lang="ts">
import {
    ArrowUpRight,
    FolderOpen,
    Plus,
    Search,
    X,
} from '@lucide/vue';
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import type { Project } from '@/types';

const props = defineProps<{
    projects: Project[];
}>();

const selectedCategory = ref('All');
const searchQuery = ref('');
const activeProject = ref<Project | null>(null);
const closeButtonRef = ref<HTMLButtonElement | null>(null);
let lastTriggerEl: HTMLElement | null = null;

const categories = computed(() => {
    const unique = new Set(props.projects.map((p) => p.category));
    return ['All', ...Array.from(unique)];
});

const hasActiveFilter = computed(
    () =>
        selectedCategory.value !== 'All' ||
        searchQuery.value.trim().length > 0,
);

const filteredProjects = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();

    return props.projects.filter((project) => {
        const matchesCategory =
            selectedCategory.value === 'All' ||
            project.category === selectedCategory.value;

        if (!matchesCategory) {
            return false;
        }

        if (!query) {
            return true;
        }

        return (
            project.title.toLowerCase().includes(query) ||
            project.description.toLowerCase().includes(query) ||
            project.category.toLowerCase().includes(query)
        );
    });
});

function clearFilters(): void {
    selectedCategory.value = 'All';
    searchQuery.value = '';
}

function getMonogram(title: string): string {
    const words = title.trim().split(/\s+/).filter(Boolean);
    if (words.length >= 2) {
        return (words[0][0] + words[1][0]).toUpperCase();
    }
    return title.slice(0, 2).toUpperCase();
}

function formatDate(dateString: string): string {
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
}

async function openQuickView(
    project: Project,
    event?: Event,
): Promise<void> {
    lastTriggerEl =
        event?.currentTarget instanceof HTMLElement
            ? event.currentTarget
            : null;
    activeProject.value = project;
    document.body.style.overflow = 'hidden';
    await nextTick();
    closeButtonRef.value?.focus();
}

function closeQuickView(): void {
    activeProject.value = null;
    document.body.style.overflow = '';
    lastTriggerEl?.focus();
    lastTriggerEl = null;
}

function handleKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape' && activeProject.value) {
        closeQuickView();
    }
}

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <section
        id="projects"
        class="bg-[#060a08] py-16 sm:py-24"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">
            <!-- Reference header row: FEATURED WORK / SELECTED PROJECTS -->
            <div
                class="flex flex-wrap items-center justify-between gap-2 border-b border-[#d8ba7f]/22 pb-4"
            >
                <h2
                    class="text-xs font-semibold tracking-[0.26em] text-[#efece6] uppercase"
                >
                    Featured Work
                </h2>
                <span
                    class="text-[11px] font-medium tracking-[0.24em] text-[#d8ba7f] uppercase"
                >
                    Selected Projects
                </span>
            </div>

            <!-- UX Controls: search, category pills, clear filters & live result count -->
            <div
                v-if="projects.length > 0"
                class="mt-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between"
            >
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        v-for="category in categories"
                        :key="category"
                        type="button"
                        :aria-pressed="selectedCategory === category"
                        :class="[
                            'rounded-sm px-3.5 py-2 text-[11px] font-semibold tracking-[0.16em] uppercase transition',
                            selectedCategory === category
                                ? 'bg-[#d8ba7f] text-[#060a08]'
                                : 'border border-[#d8ba7f]/28 bg-[#0c1d16]/70 text-[#efece6] hover:border-[#d8ba7f] hover:text-[#f2e1b9]',
                        ]"
                        @click="selectedCategory = category"
                    >
                        {{ category }}
                    </button>

                    <button
                        v-if="hasActiveFilter"
                        type="button"
                        class="rounded-sm px-3 py-2 text-[11px] font-medium tracking-[0.14em] text-[#d8ba7f] uppercase underline underline-offset-4 transition hover:text-[#f2e1b9]"
                        @click="clearFilters"
                    >
                        Clear
                    </button>
                </div>

                <div class="flex items-center gap-3">
                    <div class="relative w-full sm:w-72">
                        <label for="project-search" class="sr-only">
                            Search projects
                        </label>
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-[#b8bdb5]"
                            aria-hidden="true"
                        />
                        <input
                            id="project-search"
                            v-model="searchQuery"
                            type="search"
                            placeholder="Search projects..."
                            class="w-full rounded-sm border border-[#d8ba7f]/28 bg-[#0c1d16] py-2 pr-3 pl-9 text-sm text-white placeholder:text-white/75 focus:border-[#d8ba7f]"
                        />
                    </div>
                </div>
            </div>

            <p
                v-if="projects.length > 0"
                class="mt-4 text-xs tracking-[0.14em] text-[#b8bdb5] uppercase"
                aria-live="polite"
            >
                Showing {{ filteredProjects.length }} of {{ projects.length }}
                {{ projects.length === 1 ? 'project' : 'projects' }}
            </p>

            <!-- Empty state (no projects or no filter matches) -->
            <div
                v-if="filteredProjects.length === 0"
                class="mt-10 flex flex-col items-center justify-center rounded-sm border border-dashed border-[#d8ba7f]/30 bg-[#0c1d16]/50 px-6 py-20 text-center"
            >
                <FolderOpen class="h-10 w-10 text-[#d8ba7f]" aria-hidden="true" />
                <h3
                    class="mt-4 font-serif text-2xl font-medium text-[#f2e1b9]"
                >
                    {{
                        hasActiveFilter
                            ? 'No matching projects'
                            : 'No projects to display yet'
                    }}
                </h3>
                <p class="mt-2 max-w-md text-sm text-[#b8bdb5]">
                    {{
                        hasActiveFilter
                            ? 'Try another search term or clear your category filter to view all saved projects.'
                            : 'Sign in as the portfolio owner and add your first project from Manage Projects.'
                    }}
                </p>
                <button
                    v-if="hasActiveFilter"
                    type="button"
                    class="mt-5 rounded-sm bg-[#d8ba7f] px-5 py-2.5 text-xs font-semibold tracking-[0.18em] text-[#060a08] uppercase transition hover:bg-[#e5c78b]"
                    @click="clearFilters"
                >
                    Clear Filters
                </button>
            </div>

            <!-- Editorial 4-column showcase grid matching reference -->
            <div
                v-else
                class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4"
            >
                <article
                    v-for="project in filteredProjects"
                    :key="project.id"
                    class="group flex flex-col"
                >
                    <!-- Dark emerald visual showcase tile -->
                    <button
                        type="button"
                        class="relative flex aspect-square w-full flex-col items-center justify-center overflow-hidden border border-[#d8ba7f]/22 bg-gradient-to-br from-[#102c20] via-[#091912] to-[#050907] p-6 text-center transition duration-300 hover:border-[#d8ba7f]/65"
                        :aria-label="`Inspect project: ${project.title}`"
                        @click="openQuickView(project, $event)"
                    >
                        <div
                            class="pointer-events-none absolute inset-3 border border-[#d8ba7f]/12 transition duration-300 group-hover:border-[#d8ba7f]/35"
                            aria-hidden="true"
                        />

                        <span
                            class="font-serif text-4xl font-normal tracking-[0.14em] text-[#d8ba7f]/85 transition duration-300 group-hover:scale-105 group-hover:text-[#f2e1b9]"
                            aria-hidden="true"
                        >
                            {{ getMonogram(project.title) }}
                        </span>

                        <span
                            class="mt-3 line-clamp-2 max-w-[85%] font-serif text-base tracking-[0.12em] text-[#efece6]/90 uppercase"
                        >
                            {{ project.title }}
                        </span>

                        <span
                            class="mt-2 text-[10px] tracking-[0.22em] text-[#b8bdb5] uppercase"
                        >
                            {{ project.category }}
                        </span>
                    </button>

                    <!-- Meta footer row matching reference title / subtitle + '+' icon -->
                    <div
                        class="mt-4 flex items-start justify-between gap-3 border-b border-[#d8ba7f]/18 pb-4"
                    >
                        <div class="min-w-0">
                            <h3
                                class="truncate text-sm font-semibold tracking-[0.06em] text-[#efece6] uppercase"
                            >
                                {{ project.title }}
                            </h3>
                            <p
                                class="mt-0.5 text-[11px] tracking-[0.18em] text-[#d8ba7f] uppercase"
                            >
                                {{ project.category }}
                            </p>
                            <p
                                class="mt-2 line-clamp-2 text-xs leading-relaxed text-[#b8bdb5]"
                            >
                                {{ project.description }}
                            </p>
                        </div>

                        <button
                            type="button"
                            class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-sm border border-[#d8ba7f]/30 text-[#d8ba7f] transition hover:border-[#d8ba7f] hover:bg-[#d8ba7f] hover:text-[#060a08]"
                            :aria-label="`View details for ${project.title}`"
                            @click="openQuickView(project, $event)"
                        >
                            <Plus class="h-4 w-4" />
                        </button>
                    </div>
                </article>
            </div>
        </div>

        <!-- Accessible Project Quick-View Modal -->
        <Teleport to="body">
            <div
                v-if="activeProject"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#060a08]/85 p-4 backdrop-blur-sm"
                role="dialog"
                aria-modal="true"
                :aria-labelledby="`project-modal-title-${activeProject.id}`"
                @click.self="closeQuickView"
            >
                <div
                    class="relative w-full max-w-xl rounded-sm border border-[#d8ba7f]/35 bg-[#0c1d16] p-6 shadow-2xl sm:p-8"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p
                                class="text-[11px] font-semibold tracking-[0.22em] text-[#d8ba7f] uppercase"
                            >
                                {{ activeProject.category }}
                            </p>
                            <h3
                                :id="`project-modal-title-${activeProject.id}`"
                                class="mt-2 font-serif text-3xl font-medium text-[#f2e1b9]"
                            >
                                {{ activeProject.title }}
                            </h3>
                        </div>

                        <button
                            ref="closeButtonRef"
                            type="button"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-sm border border-[#d8ba7f]/35 text-[#efece6] transition hover:border-[#d8ba7f] hover:bg-[#10281e]"
                            aria-label="Close project details"
                            @click="closeQuickView"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>

                    <div
                        class="my-5 h-px w-full bg-[#d8ba7f]/20"
                        aria-hidden="true"
                    />

                    <p
                        class="whitespace-pre-line text-sm leading-relaxed text-[#efece6] sm:text-base"
                    >
                        {{ activeProject.description }}
                    </p>

                    <div
                        class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-[#d8ba7f]/20 pt-5"
                    >
                        <time
                            :datetime="activeProject.created_at"
                            class="text-xs tracking-[0.16em] text-[#b8bdb5] uppercase"
                        >
                            Added {{ formatDate(activeProject.created_at) }}
                        </time>

                        <a
                            v-if="activeProject.project_url"
                            :href="activeProject.project_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-sm bg-[#d8ba7f] px-5 py-2.5 text-xs font-semibold tracking-[0.18em] text-[#060a08] uppercase transition hover:bg-[#e5c78b]"
                        >
                            Visit Project
                            <ArrowUpRight class="h-4 w-4" />
                        </a>
                        <span
                            v-else
                            class="text-xs tracking-[0.16em] text-[#b8bdb5] uppercase"
                        >
                            Local / Internal System
                        </span>
                    </div>
                </div>
            </div>
        </Teleport>
    </section>
</template>
