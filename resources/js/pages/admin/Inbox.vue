<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { CheckCheck, Inbox as InboxIcon, Mail, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import { dashboard } from '@/routes';
import type { ContactMessage } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Inbox',
                href: '/admin/inbox',
            },
        ],
    },
});

const props = defineProps<{
    messages: ContactMessage[];
}>();

const busyId = ref<number | null>(null);
const filterMode = ref<'all' | 'unread'>('all');

const unreadCount = computed(
    () => props.messages.filter((m) => !m.read_at).length,
);

const filteredMessages = computed(() => {
    if (filterMode.value === 'unread') {
        return props.messages.filter((m) => !m.read_at);
    }

    return props.messages;
});

function formatDateTime(value: string): string {
    return new Date(value).toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    });
}

function markAsRead(message: ContactMessage): void {
    busyId.value = message.id;

    router.patch(
        `/admin/inbox/${message.id}/read`,
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                busyId.value = null;
            },
        },
    );
}

function deleteMessage(message: ContactMessage): void {
    if (!window.confirm(`Delete message from "${message.name}"?`)) {
        return;
    }

    busyId.value = message.id;

    router.delete(`/admin/inbox/${message.id}`, {
        preserveScroll: true,
        onFinish: () => {
            busyId.value = null;
        },
    });
}
</script>

<template>
    <Head title="Inbox" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <div
            class="flex flex-wrap items-end justify-between gap-4 border-b border-border pb-5"
        >
            <div>
                <p
                    class="text-[11px] font-semibold tracking-[0.22em] text-primary uppercase"
                >
                    Private Messages
                </p>
                <h1
                    class="mt-1 font-serif text-3xl font-medium tracking-wide sm:text-4xl"
                >
                    Inbox
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Messages sent through your public portfolio contact form.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    :aria-pressed="filterMode === 'all'"
                    :class="[
                        'rounded-sm px-3.5 py-1.5 text-[11px] font-semibold tracking-[0.16em] uppercase transition',
                        filterMode === 'all'
                            ? 'bg-primary text-primary-foreground'
                            : 'border border-border bg-card text-foreground hover:border-primary',
                    ]"
                    @click="filterMode = 'all'"
                >
                    All ({{ messages.length }})
                </button>
                <button
                    type="button"
                    :aria-pressed="filterMode === 'unread'"
                    :class="[
                        'rounded-sm px-3.5 py-1.5 text-[11px] font-semibold tracking-[0.16em] uppercase transition',
                        filterMode === 'unread'
                            ? 'bg-primary text-primary-foreground'
                            : 'border border-border bg-card text-foreground hover:border-primary',
                    ]"
                    @click="filterMode = 'unread'"
                >
                    Unread ({{ unreadCount }})
                </button>
            </div>
        </div>

        <section class="rounded-sm border border-border bg-card shadow-sm">
            <div
                v-if="filteredMessages.length === 0"
                class="flex flex-col items-center justify-center px-6 py-16 text-center"
            >
                <InboxIcon class="h-10 w-10 text-primary" aria-hidden="true" />
                <p class="mt-3 font-serif text-xl font-medium">
                    {{
                        filterMode === 'unread'
                            ? 'All caught up'
                            : 'Your inbox is empty'
                    }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{
                        filterMode === 'unread'
                            ? 'There are no unread messages right now.'
                            : 'Visitor messages submitted from the public contact form will appear here.'
                    }}
                </p>
            </div>

            <div v-else class="divide-y divide-border">
                <article
                    v-for="message in filteredMessages"
                    :key="message.id"
                    :class="[
                        'flex flex-col gap-4 p-5 transition sm:flex-row sm:items-start sm:justify-between',
                        !message.read_at ? 'bg-secondary/50' : '',
                    ]"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span
                                v-if="!message.read_at"
                                class="inline-flex items-center rounded-sm bg-primary px-2 py-0.5 text-[10px] font-semibold tracking-[0.16em] text-primary-foreground uppercase"
                            >
                                Unread
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center rounded-sm border border-border bg-background px-2 py-0.5 text-[10px] font-semibold tracking-[0.16em] text-muted-foreground uppercase"
                            >
                                Read
                            </span>
                            <h2 class="text-sm font-semibold tracking-wide">
                                {{ message.name }}
                            </h2>
                            <a
                                :href="`mailto:${message.email}`"
                                class="inline-flex items-center gap-1 text-xs text-primary hover:underline"
                            >
                                <Mail class="h-3 w-3" aria-hidden="true" />
                                {{ message.email }}
                            </a>
                        </div>

                        <p
                            class="mt-2.5 whitespace-pre-line text-sm leading-relaxed text-foreground/95"
                        >
                            {{ message.message }}
                        </p>

                        <time
                            :datetime="message.created_at"
                            class="mt-2.5 block text-xs text-muted-foreground"
                        >
                            Received {{ formatDateTime(message.created_at) }}
                        </time>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button
                            v-if="!message.read_at"
                            type="button"
                            :disabled="busyId === message.id"
                            class="inline-flex items-center gap-1.5 rounded-sm border border-primary/45 bg-secondary px-3 py-1.5 text-xs font-semibold tracking-[0.1em] text-primary uppercase transition hover:bg-primary hover:text-primary-foreground disabled:opacity-50"
                            @click="markAsRead(message)"
                        >
                            <CheckCheck class="h-3.5 w-3.5" aria-hidden="true" />
                            Mark as Read
                        </button>
                        <button
                            type="button"
                            :disabled="busyId === message.id"
                            class="inline-flex items-center gap-1.5 rounded-sm border border-destructive/40 bg-destructive/10 px-3 py-1.5 text-xs font-semibold tracking-[0.1em] text-destructive uppercase transition hover:bg-destructive/20 disabled:opacity-50"
                            @click="deleteMessage(message)"
                        >
                            <Trash2 class="h-3.5 w-3.5" aria-hidden="true" />
                            Delete
                        </button>
                    </div>
                </article>
            </div>
        </section>
    </div>
</template>
