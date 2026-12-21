<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { FolderKanban, Globe, LayoutGrid, Mail } from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard, home } from '@/routes';
import type { NavItem } from '@/types';

const page = usePage();

const isOwner = computed(() => Boolean(page.props.auth?.user?.is_owner));
const unreadCount = computed(() =>
    Number(page.props.unreadMessagesCount ?? 0),
);

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
            icon: LayoutGrid,
        },
    ];

    if (isOwner.value) {
        items.push(
            {
                title: 'Manage Projects',
                href: '/admin/projects',
                icon: FolderKanban,
            },
            {
                title:
                    unreadCount.value > 0
                        ? `Inbox (${unreadCount.value})`
                        : 'Inbox',
                href: '/admin/inbox',
                icon: Mail,
            },
        );
    }

    return items;
});

const footerNavItems: NavItem[] = [
    {
        title: 'Public Portfolio',
        href: home(),
        icon: Globe,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
