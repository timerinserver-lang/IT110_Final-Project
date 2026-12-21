<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown, Menu, ShieldCheck, User, X } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { dashboard, home } from '@/routes';

const page = usePage();
const isAuthenticated = computed(() => Boolean(page.props.auth?.user));
const mobileOpen = ref(false);
const signInMenuOpen = ref(false);
const signInMenuRef = ref<HTMLElement | null>(null);
const activeSection = ref('about');
const isScrolled = ref(false);

const navLinks = [
    { id: 'about', label: 'About', href: '#about' },
    { id: 'skills', label: 'Skills', href: '#skills' },
    { id: 'projects', label: 'Projects', href: '#projects' },
    { id: 'contact', label: 'Contact', href: '#contact' },
];

let observer: IntersectionObserver | null = null;

function handleKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape') {
        if (mobileOpen.value) {
            mobileOpen.value = false;
        }
        if (signInMenuOpen.value) {
            signInMenuOpen.value = false;
        }
    }
}

function handleClickOutside(event: MouseEvent): void {
    if (
        signInMenuOpen.value &&
        signInMenuRef.value &&
        !signInMenuRef.value.contains(event.target as Node)
    ) {
        signInMenuOpen.value = false;
    }
}

function handleScroll(): void {
    isScrolled.value = window.scrollY > 32;
}

onMounted(() => {
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('keydown', handleKeydown);
    document.addEventListener('click', handleClickOutside);

    if (typeof IntersectionObserver !== 'undefined') {
        observer = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

                if (visible[0]?.target?.id) {
                    activeSection.value = visible[0].target.id;
                }
            },
            {
                rootMargin: '-30% 0px -55% 0px',
                threshold: [0.1, 0.25, 0.5],
            },
        );

        navLinks.forEach((link) => {
            const el = document.getElementById(link.id);
            if (el) {
                observer?.observe(el);
            }
        });
    }
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', handleScroll);
    window.removeEventListener('keydown', handleKeydown);
    document.removeEventListener('click', handleClickOutside);
    observer?.disconnect();
});
</script>

<template>
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:rounded-md focus:bg-[#d8ba7f] focus:px-4 focus:py-2 focus:text-xs focus:font-semibold focus:tracking-widest focus:text-[#060a08] focus:uppercase"
    >
        Skip to main content
    </a>

    <header
        :class="[
            'fixed inset-x-0 top-0 z-40 border-b transition-colors duration-300',
            isScrolled || mobileOpen
                ? 'border-[#d8ba7f]/18 bg-[#060a08]/92 backdrop-blur-md'
                : 'border-transparent bg-transparent',
        ]"
    >
        <div
            class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-10"
        >
            <!-- Top-left editorial serif monogram -->
            <Link
                :href="home()"
                class="flex items-center gap-3 text-[#f2e1b9] transition hover:text-[#d8ba7f]"
                aria-label="Jobert Jan — Portfolio Home"
            >
                <span
                    class="flex h-9 w-9 items-center justify-center rounded-sm border border-[#d8ba7f]/40 bg-[#0c1d16] font-serif text-lg font-semibold tracking-wider text-[#d8ba7f]"
                    aria-hidden="true"
                >
                    JJ
                </span>
                <span class="hidden flex-col leading-tight sm:flex">
                    <span
                        class="font-serif text-base font-medium tracking-wider text-[#efece6]"
                    >
                        Jobert Jan
                    </span>
                    <span
                        class="text-[10px] tracking-[0.22em] text-[#b8bdb5] uppercase"
                    >
                        2026 Portfolio
                    </span>
                </span>
            </Link>

            <!-- Center tracked uppercase links with active scroll spy -->
            <nav
                aria-label="Primary navigation"
                class="hidden items-center gap-8 md:flex"
            >
                <a
                    v-for="link in navLinks"
                    :key="link.id"
                    :href="link.href"
                    :aria-current="
                        activeSection === link.id ? 'location' : undefined
                    "
                    :class="[
                        'relative py-1 text-[11px] font-medium tracking-[0.22em] uppercase transition',
                        activeSection === link.id
                            ? 'text-[#d8ba7f]'
                            : 'text-[#b8bdb5] hover:text-[#f2e1b9]',
                    ]"
                >
                    {{ link.label }}
                    <span
                        v-if="activeSection === link.id"
                        class="absolute right-0 -bottom-1 left-0 h-px bg-[#d8ba7f]"
                        aria-hidden="true"
                    />
                </a>
            </nav>

            <!-- Right actions -->
            <div class="hidden items-center gap-4 md:flex">
                <span
                    class="hidden text-[10px] tracking-[0.2em] text-[#b8bdb5] uppercase xl:inline"
                >
                    BSIT · CSU
                </span>
                <Link
                    v-if="isAuthenticated"
                    :href="dashboard()"
                    class="rounded-sm bg-[#d8ba7f] px-4 py-2 text-[11px] font-semibold tracking-[0.18em] text-[#060a08] uppercase transition hover:bg-[#e5c78b]"
                >
                    Dashboard
                </Link>

                <!-- Owner / Visitor Sign In Dropdown -->
                <div v-else ref="signInMenuRef" class="relative">
                    <button
                        type="button"
                        aria-haspopup="menu"
                        :aria-expanded="signInMenuOpen"
                        class="inline-flex items-center gap-2 rounded-sm border border-[#d8ba7f]/45 bg-transparent px-4 py-2 text-[11px] font-semibold tracking-[0.18em] text-[#f2e1b9] uppercase transition hover:border-[#d8ba7f] hover:bg-[#0c1d16]"
                        @click="signInMenuOpen = !signInMenuOpen"
                    >
                        Sign In
                        <ChevronDown
                            :class="[
                                'h-3.5 w-3.5 text-[#d8ba7f] transition-transform duration-200',
                                signInMenuOpen ? 'rotate-180' : '',
                            ]"
                            aria-hidden="true"
                        />
                    </button>

                    <div
                        v-if="signInMenuOpen"
                        role="menu"
                        aria-label="Choose account role"
                        class="absolute right-0 mt-2 w-64 rounded-sm border border-[#d8ba7f]/35 bg-[#0c1d16] p-1.5 shadow-2xl backdrop-blur-md"
                    >
                        <Link
                            href="/login?role=owner"
                            role="menuitem"
                            class="flex items-start gap-3 rounded-sm px-3 py-2.5 transition hover:bg-[#143225]"
                            @click="signInMenuOpen = false"
                        >
                            <ShieldCheck
                                class="mt-0.5 h-4 w-4 shrink-0 text-[#d8ba7f]"
                                aria-hidden="true"
                            />
                            <div class="min-w-0">
                                <p
                                    class="text-xs font-semibold tracking-[0.1em] text-[#f2e1b9] uppercase"
                                >
                                    Portfolio Owner
                                </p>
                                <p class="truncate text-[11px] text-[#b8bdb5]">
                                    owner@portfolio.test · Admin access
                                </p>
                            </div>
                        </Link>

                        <Link
                            href="/login?role=visitor"
                            role="menuitem"
                            class="mt-0.5 flex items-start gap-3 rounded-sm px-3 py-2.5 transition hover:bg-[#143225]"
                            @click="signInMenuOpen = false"
                        >
                            <User
                                class="mt-0.5 h-4 w-4 shrink-0 text-[#b8bdb5]"
                                aria-hidden="true"
                            />
                            <div class="min-w-0">
                                <p
                                    class="text-xs font-semibold tracking-[0.1em] text-[#efece6] uppercase"
                                >
                                    Demo Visitor
                                </p>
                                <p class="truncate text-[11px] text-[#b8bdb5]">
                                    visitor@portfolio.test · Restricted
                                </p>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Mobile menu toggle -->
            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-sm border border-[#d8ba7f]/35 text-[#f2e1b9] transition hover:border-[#d8ba7f] md:hidden"
                :aria-expanded="mobileOpen"
                aria-controls="mobile-nav-menu"
                :aria-label="
                    mobileOpen ? 'Close navigation menu' : 'Open navigation menu'
                "
                @click="mobileOpen = !mobileOpen"
            >
                <X v-if="mobileOpen" class="h-5 w-5" />
                <Menu v-else class="h-5 w-5" />
            </button>
        </div>

        <!-- Mobile navigation drawer -->
        <nav
            v-if="mobileOpen"
            id="mobile-nav-menu"
            aria-label="Mobile navigation"
            class="border-t border-[#d8ba7f]/20 bg-[#08120e] px-4 py-5 md:hidden"
        >
            <div class="flex flex-col gap-2">
                <a
                    v-for="link in navLinks"
                    :key="link.id"
                    :href="link.href"
                    :aria-current="
                        activeSection === link.id ? 'location' : undefined
                    "
                    :class="[
                        'rounded-sm px-3 py-2.5 text-xs font-medium tracking-[0.22em] uppercase transition',
                        activeSection === link.id
                            ? 'bg-[#10281e] text-[#d8ba7f]'
                            : 'text-[#efece6] hover:bg-[#0c1d16] hover:text-[#d8ba7f]',
                    ]"
                    @click="mobileOpen = false"
                >
                    {{ link.label }}
                </a>

                <div class="mt-3 border-t border-[#d8ba7f]/15 pt-3">
                    <Link
                        v-if="isAuthenticated"
                        :href="dashboard()"
                        class="block rounded-sm bg-[#d8ba7f] px-4 py-3 text-center text-xs font-semibold tracking-[0.18em] text-[#060a08] uppercase transition hover:bg-[#e5c78b]"
                        @click="mobileOpen = false"
                    >
                        Dashboard
                    </Link>
                    <div v-else class="flex flex-col gap-2">
                        <Link
                            href="/login?role=owner"
                            class="flex items-center justify-center gap-2 rounded-sm bg-[#d8ba7f] px-4 py-3 text-xs font-semibold tracking-[0.16em] text-[#060a08] uppercase transition hover:bg-[#e5c78b]"
                            @click="mobileOpen = false"
                        >
                            <ShieldCheck class="h-4 w-4" aria-hidden="true" />
                            Sign In as Owner
                        </Link>
                        <Link
                            href="/login?role=visitor"
                            class="flex items-center justify-center gap-2 rounded-sm border border-[#d8ba7f]/50 px-4 py-3 text-xs font-semibold tracking-[0.16em] text-[#f2e1b9] uppercase transition hover:bg-[#10281e]"
                            @click="mobileOpen = false"
                        >
                            <User class="h-4 w-4" aria-hidden="true" />
                            Sign In as Visitor
                        </Link>
                    </div>
                </div>
            </div>
        </nav>
    </header>
</template>
