<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';

const name = usePage().props.name;
</script>

<template>
    <div
        class="flex aspect-square size-8 shrink-0 items-center justify-center rounded-md border border-primary/40 bg-secondary font-serif text-sm font-semibold tracking-wider text-primary"
        aria-hidden="true"
    >
        JJ
    </div>
    <div class="ml-1.5 grid flex-1 text-left text-sm">
        <span class="truncate font-serif text-base leading-tight font-semibold tracking-wide text-sidebar-foreground">{{
            name
        }}</span>
        <span class="truncate text-[10px] tracking-[0.18em] text-muted-foreground uppercase">
            Owner Studio
        </span>
    </div>
</template>
