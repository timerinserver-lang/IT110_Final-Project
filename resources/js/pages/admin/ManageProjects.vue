<script setup lang="ts">
import type { FormKitNode } from '@formkit/core';
import { FormKit } from '@formkit/vue';
import { Head, router } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    FolderOpen,
    Pencil,
    Plus,
    Search,
    Trash2,
    X,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import { dashboard } from '@/routes';
import type { Project } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Manage Projects',
                href: '/admin/projects',
            },
        ],
    },
});

const props = defineProps<{
    projects: Project[];
}>();

type ProjectFormValues = {
    title: string;
    category: string;
    description: string;
    project_url?: string | null;
};

const categoryOptions = [
    { label: 'Web App', value: 'Web App' },
    { label: 'Full-Stack', value: 'Full-Stack' },
    { label: 'UI & Frontend', value: 'UI & Frontend' },
    { label: 'API', value: 'API' },
    { label: 'Mobile App', value: 'Mobile App' },
    { label: 'Other', value: 'Other' },
];

const showCreateForm = ref(false);
const createSubmitting = ref(false);
const searchQuery = ref('');
const editingProject = ref<Project | null>(null);
const updating = ref(false);
const deletingId = ref<number | null>(null);

function openCreateForm(): void {
    editingProject.value = null;
    showCreateForm.value = true;
}

function cancelCreate(): void {
    showCreateForm.value = false;
}

function handleCreateProject(
    data: ProjectFormValues,
    node?: FormKitNode,
): void {
    createSubmitting.value = true;

    router.post(
        '/admin/projects',
        {
            title: data.title,
            category: data.category,
            description: data.description,
            project_url: data.project_url || null,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                node?.reset();
                showCreateForm.value = false;
            },
            onError: (errors) => {
                node?.setErrors([], errors);
            },
            onFinish: () => {
                createSubmitting.value = false;
            },
        },
    );
}

const filteredProjects = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();
    if (!query) {
        return props.projects;
    }

    return props.projects.filter(
        (project) =>
            project.title.toLowerCase().includes(query) ||
            project.category.toLowerCase().includes(query) ||
            project.description.toLowerCase().includes(query),
    );
});

function startEdit(project: Project): void {
    showCreateForm.value = false;
    editingProject.value = project;
}

function cancelEdit(): void {
    editingProject.value = null;
}

function handleUpdateProject(
    data: ProjectFormValues,
    node?: FormKitNode,
): void {
    if (!editingProject.value) {
        return;
    }

    updating.value = true;

    router.put(
        `/admin/projects/${editingProject.value.id}`,
        {
            title: data.title,
            category: data.category,
            description: data.description,
            project_url: data.project_url || null,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                editingProject.value = null;
            },
            onError: (errors) => {
                node?.setErrors([], errors);
            },
            onFinish: () => {
                updating.value = false;
            },
        },
    );
}

function handleDeleteProject(project: Project): void {
    if (
        !window.confirm(
            `Delete "${project.title}"? This will remove it from your public portfolio.`,
        )
    ) {
        return;
    }

    deletingId.value = project.id;

    router.delete(`/admin/projects/${project.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deletingId.value = null;
            if (editingProject.value?.id === project.id) {
                editingProject.value = null;
            }
        },
    });
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-border pb-5">
            <div>
                <p
                    class="text-[11px] font-semibold tracking-[0.22em] text-primary uppercase"
                >
                    Portfolio Management
                </p>
                <h1 class="mt-1 font-serif text-3xl font-medium tracking-wide sm:text-4xl">
                    Manage Projects
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Changes saved here immediately reflect on your public
                    portfolio after refreshing.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <span
                    class="rounded-sm border border-primary/35 bg-card px-3 py-1.5 text-[11px] font-semibold tracking-[0.16em] text-primary uppercase"
                    aria-live="polite"
                >
                    {{ projects.length }}
                    {{ projects.length === 1 ? 'project' : 'projects' }}
                </span>
                <button
                    type="button"
                    :aria-expanded="showCreateForm"
                    class="inline-flex items-center gap-2 rounded-sm bg-primary px-4 py-2 text-xs font-semibold tracking-[0.14em] text-primary-foreground uppercase transition hover:opacity-90"
                    @click="showCreateForm ? cancelCreate() : openCreateForm()"
                >
                    <X
                        v-if="showCreateForm"
                        class="h-4 w-4"
                        aria-hidden="true"
                    />
                    <Plus v-else class="h-4 w-4" aria-hidden="true" />
                    {{ showCreateForm ? 'Close Form' : 'Add Project' }}
                </button>
            </div>
        </div>

        <!-- Add New Project Form (FormKit + StoreProjectRequest) -->
        <section
            v-if="showCreateForm"
            class="rounded-sm border border-primary/35 bg-card p-6 shadow-md"
        >
            <div class="mb-5 flex items-center justify-between gap-3 border-b border-border pb-4">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-sm border border-primary/40 bg-secondary text-primary"
                    >
                        <Plus class="h-4 w-4" aria-hidden="true" />
                    </div>
                    <div>
                        <p
                            class="text-[10px] font-semibold tracking-[0.22em] text-primary uppercase"
                        >
                            New Portfolio Entry
                        </p>
                        <h2 class="mt-0.5 font-serif text-2xl font-medium">
                            Add Project
                        </h2>
                        <p class="text-xs text-muted-foreground">
                            Validated on the server by Laravel Form Request
                            (StoreProjectRequest).
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-sm border border-border text-muted-foreground transition hover:border-primary hover:text-foreground"
                    aria-label="Close Add Project form"
                    @click="cancelCreate"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>

            <FormKit
                type="form"
                :value="{
                    title: '',
                    category: 'Web App',
                    description: '',
                    project_url: '',
                }"
                :submit-label="createSubmitting ? 'Adding...' : 'Add Project'"
                :disabled="createSubmitting"
                :incomplete-message="false"
                novalidate
                @submit="handleCreateProject"
            >
                <div class="grid gap-4 md:grid-cols-2">
                    <FormKit
                        type="text"
                        name="title"
                        label="Project Title"
                        placeholder="e.g. CSU Library Finder"
                    />

                    <FormKit
                        type="select"
                        name="category"
                        label="Category"
                        :options="categoryOptions"
                    />
                </div>

                <FormKit
                    type="textarea"
                    name="description"
                    label="Description"
                    rows="3"
                    placeholder="Briefly describe what this project does and the technologies used."
                />

                <FormKit
                    type="url"
                    name="project_url"
                    label="Project URL (Optional)"
                    placeholder="https://github.com/username/project"
                />
            </FormKit>
        </section>

        <!-- Edit Project Form (FormKit + UpdateProjectRequest) -->
        <section
            v-if="editingProject"
            class="rounded-sm border border-primary/45 bg-card p-6 shadow-md"
        >
            <div class="mb-5 flex items-center justify-between gap-2 border-b border-border pb-4">
                <div>
                    <p
                        class="text-[10px] font-semibold tracking-[0.22em] text-primary uppercase"
                    >
                        Editing Record
                    </p>
                    <h2 class="mt-0.5 font-serif text-2xl font-medium">
                        {{ editingProject.title }}
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        Validated on the server by Laravel Form Request
                        (UpdateProjectRequest).
                    </p>
                </div>
                <button
                    type="button"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-sm border border-border text-muted-foreground transition hover:border-primary hover:text-foreground"
                    aria-label="Cancel editing"
                    @click="cancelEdit"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>

            <FormKit
                :key="editingProject.id"
                type="form"
                :value="{
                    title: editingProject.title,
                    category: editingProject.category,
                    description: editingProject.description,
                    project_url: editingProject.project_url ?? '',
                }"
                :submit-label="updating ? 'Saving...' : 'Save Changes'"
                :disabled="updating"
                :config="{ validationVisibility: 'live' }"
                :incomplete-message="false"
                novalidate
                @submit="handleUpdateProject"
            >
                <div class="grid gap-4 md:grid-cols-2">
                    <FormKit
                        type="text"
                        name="title"
                        label="Project Title"
                        placeholder="e.g. Campus Event Portal"
                        help="Required. Try clearing this and submitting to see server validation."
                    />

                    <FormKit
                        type="select"
                        name="category"
                        label="Category"
                        :options="categoryOptions"
                    />
                </div>

                <FormKit
                    type="textarea"
                    name="description"
                    label="Description"
                    rows="3"
                    placeholder="Briefly describe what this project does and the technologies used."
                />

                <FormKit
                    type="url"
                    name="project_url"
                    label="Project URL (Optional)"
                    placeholder="https://github.com/username/project"
                />
            </FormKit>
        </section>

        <!-- Saved Projects List -->
        <section class="rounded-sm border border-border bg-card shadow-sm">
            <div
                class="flex flex-col gap-3 border-b border-border px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="font-serif text-xl font-medium">
                        Saved Projects
                    </h2>
                    <p
                        v-if="projects.length > 0 && searchQuery.trim()"
                        class="text-xs text-muted-foreground"
                        aria-live="polite"
                    >
                        Showing {{ filteredProjects.length }} of
                        {{ projects.length }}
                    </p>
                </div>

                <div v-if="projects.length > 0" class="relative w-full sm:w-64">
                    <label for="admin-project-search" class="sr-only">
                        Filter saved projects
                    </label>
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <input
                        id="admin-project-search"
                        v-model="searchQuery"
                        type="search"
                        placeholder="Filter projects..."
                        class="w-full rounded-sm border border-input bg-background py-1.5 pr-3 pl-9 text-sm text-foreground placeholder:text-muted-foreground dark:text-white dark:placeholder:text-white/75 focus:border-primary"
                    />
                </div>
            </div>

            <div
                v-if="filteredProjects.length === 0"
                class="flex flex-col items-center justify-center px-6 py-14 text-center"
            >
                <FolderOpen
                    class="h-9 w-9 text-primary"
                    aria-hidden="true"
                />
                <p class="mt-3 font-serif text-xl font-medium">
                    {{
                        searchQuery.trim()
                            ? 'No matching projects'
                            : 'No projects saved yet'
                    }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{
                        searchQuery.trim()
                            ? 'Try clearing your search filter.'
                            : 'Add your first project to showcase it on the public portfolio.'
                    }}
                </p>
            </div>

            <div v-else class="divide-y divide-border">
                <article
                    v-for="project in filteredProjects"
                    :key="project.id"
                    class="flex flex-col justify-between gap-4 p-5 transition hover:bg-secondary/35 sm:flex-row sm:items-start"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h3 class="text-base font-semibold tracking-wide">
                                {{ project.title }}
                            </h3>
                            <span
                                class="rounded-sm border border-primary/35 bg-secondary px-2 py-0.5 text-[10px] font-semibold tracking-[0.16em] text-primary uppercase"
                            >
                                {{ project.category }}
                            </span>
                        </div>
                        <p class="mt-1.5 text-sm leading-relaxed text-muted-foreground">
                            {{ project.description }}
                        </p>
                        <a
                            v-if="project.project_url"
                            :href="project.project_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-primary hover:underline"
                        >
                            {{ project.project_url }}
                            <ArrowUpRight class="h-3.5 w-3.5" aria-hidden="true" />
                        </a>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-sm border border-border bg-background px-3 py-1.5 text-xs font-semibold tracking-[0.1em] uppercase transition hover:border-primary hover:text-primary"
                            @click="startEdit(project)"
                        >
                            <Pencil class="h-3.5 w-3.5" aria-hidden="true" />
                            Edit
                        </button>
                        <button
                            type="button"
                            :disabled="deletingId === project.id"
                            class="inline-flex items-center gap-1.5 rounded-sm border border-destructive/40 bg-destructive/10 px-3 py-1.5 text-xs font-semibold tracking-[0.1em] text-destructive uppercase transition hover:bg-destructive/20 disabled:opacity-50"
                            @click="handleDeleteProject(project)"
                        >
                            <Trash2 class="h-3.5 w-3.5" aria-hidden="true" />
                            {{
                                deletingId === project.id
                                    ? 'Deleting...'
                                    : 'Delete'
                            }}
                        </button>
                    </div>
                </article>
            </div>
        </section>
    </div>
</template>
