<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    FolderKanban,
    Globe,
    Mail,
    MessageSquare,
    ShieldAlert,
} from '@lucide/vue';
import { dashboard, home } from '@/routes';
import type { DashboardStats, Project } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

defineProps<{
    stats: DashboardStats | null;
    recentProjects: Project[];
}>();
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div v-if="stats" class="flex flex-col gap-6">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-border pb-5">
                <div>
                    <p
                        class="text-[11px] font-semibold tracking-[0.22em] text-primary uppercase"
                    >
                        Owner Studio
                    </p>
                    <h1
                        class="mt-1 font-serif text-3xl font-medium tracking-wide text-foreground sm:text-4xl"
                    >
                        Portfolio Owner Dashboard
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Manage your published projects and review visitor
                        messages from one place.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <Link
                        :href="home()"
                        class="inline-flex items-center gap-2 rounded-sm border border-border bg-card px-4 py-2.5 text-xs font-semibold tracking-[0.14em] uppercase transition hover:border-primary"
                    >
                        <Globe class="h-4 w-4 text-primary" aria-hidden="true" />
                        Public Portfolio
                    </Link>
                    <Link
                        href="/admin/projects"
                        class="inline-flex items-center gap-2 rounded-sm bg-primary px-4 py-2.5 text-xs font-semibold tracking-[0.14em] text-primary-foreground uppercase transition hover:opacity-90"
                    >
                        <FolderKanban class="h-4 w-4" aria-hidden="true" />
                        Manage Projects
                    </Link>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div
                    class="rounded-sm border border-border bg-card p-6 shadow-sm transition hover:border-primary/50"
                >
                    <div class="flex items-center justify-between">
                        <span
                            class="text-[11px] font-semibold tracking-[0.2em] text-muted-foreground uppercase"
                        >
                            Saved Projects
                        </span>
                        <FolderKanban
                            class="h-4 w-4 text-primary"
                            aria-hidden="true"
                        />
                    </div>
                    <p class="mt-4 font-serif text-4xl font-medium text-primary">
                        {{ stats.projectsCount }}
                    </p>
                    <Link
                        href="/admin/projects"
                        class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium tracking-[0.12em] text-foreground uppercase transition hover:text-primary"
                    >
                        Open Manage Projects
                        <ArrowRight class="h-3.5 w-3.5" aria-hidden="true" />
                    </Link>
                </div>

                <div
                    class="rounded-sm border border-border bg-card p-6 shadow-sm transition hover:border-primary/50"
                >
                    <div class="flex items-center justify-between">
                        <span
                            class="text-[11px] font-semibold tracking-[0.2em] text-muted-foreground uppercase"
                        >
                            Unread Messages
                        </span>
                        <Mail class="h-4 w-4 text-primary" aria-hidden="true" />
                    </div>
                    <p class="mt-4 font-serif text-4xl font-medium text-primary">
                        {{ stats.unreadMessagesCount }}
                    </p>
                    <Link
                        href="/admin/inbox"
                        class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium tracking-[0.12em] text-foreground uppercase transition hover:text-primary"
                    >
                        Open Inbox
                        <ArrowRight class="h-3.5 w-3.5" aria-hidden="true" />
                    </Link>
                </div>

                <div
                    class="rounded-sm border border-border bg-card p-6 shadow-sm transition hover:border-primary/50"
                >
                    <div class="flex items-center justify-between">
                        <span
                            class="text-[11px] font-semibold tracking-[0.2em] text-muted-foreground uppercase"
                        >
                            Total Inquiries
                        </span>
                        <MessageSquare
                            class="h-4 w-4 text-primary"
                            aria-hidden="true"
                        />
                    </div>
                    <p class="mt-4 font-serif text-4xl font-medium text-foreground">
                        {{ stats.totalMessagesCount }}
                    </p>
                    <span
                        class="mt-4 block text-xs tracking-[0.12em] text-muted-foreground uppercase"
                    >
                        Stored in PostgreSQL
                    </span>
                </div>
            </div>

            <div class="rounded-sm border border-border bg-card p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2 border-b border-border pb-4">
                    <h2 class="font-serif text-2xl font-medium">
                        Recent Projects
                    </h2>
                    <Link
                        href="/admin/projects"
                        class="text-xs font-semibold tracking-[0.14em] text-primary uppercase hover:underline"
                    >
                        View all
                    </Link>
                </div>

                <div
                    v-if="recentProjects.length === 0"
                    class="mt-5 rounded-sm border border-dashed border-border p-8 text-center text-sm text-muted-foreground"
                >
                    No projects saved yet. Open Manage Projects to add your
                    first project.
                </div>

                <div v-else class="divide-y divide-border">
                    <div
                        v-for="project in recentProjects"
                        :key="project.id"
                        class="flex flex-col justify-between gap-3 py-4 sm:flex-row sm:items-center"
                    >
                        <div class="min-w-0">
                            <p class="text-sm font-semibold tracking-wide">
                                {{ project.title }}
                            </p>
                            <p class="mt-0.5 line-clamp-1 text-xs text-muted-foreground">
                                {{ project.description }}
                            </p>
                        </div>
                        <span
                            class="w-fit shrink-0 rounded-sm border border-primary/35 bg-secondary px-2.5 py-1 text-[10px] font-semibold tracking-[0.16em] text-primary uppercase"
                        >
                            {{ project.category }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div
            v-else
            class="mx-auto flex max-w-xl flex-col items-center rounded-sm border border-primary/35 bg-card p-10 text-center shadow-lg"
        >
            <div
                class="flex h-12 w-12 items-center justify-center rounded-sm border border-primary/40 bg-secondary text-primary"
            >
                <ShieldAlert class="h-6 w-6" aria-hidden="true" />
            </div>
            <h1 class="mt-5 font-serif text-3xl font-medium">
                Visitor Account — No Admin Access
            </h1>
            <p class="mt-3 text-sm leading-relaxed text-muted-foreground">
                You are signed in as a standard non-owner account. Only the
                portfolio owner can access Manage Projects and the private
                Inbox.
            </p>
            <Link
                :href="home()"
                class="mt-7 inline-flex items-center gap-2 rounded-sm bg-primary px-5 py-2.5 text-xs font-semibold tracking-[0.16em] text-primary-foreground uppercase transition hover:opacity-90"
            >
                <Globe class="h-4 w-4" aria-hidden="true" />
                Back to Public Portfolio
            </Link>
        </div>
    </div>
</template>
