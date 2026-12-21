<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ShieldCheck, User } from '@lucide/vue';
import { onMounted, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */
import { store } from '@/routes/login';
import { request } from '@/routes/password';
/* @chisel-passkeys */
import PasskeyVerify from '@/components/PasskeyVerify.vue';
/* @end-chisel-passkeys */

defineOptions({
    layout: {
        title: 'Log in to your account',
        description: 'Enter your email and password below to log in',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const selectedRole = ref<'owner' | 'visitor' | null>(null);
const email = ref('');
const password = ref('');

function selectRole(role: 'owner' | 'visitor'): void {
    selectedRole.value = role;

    if (role === 'owner') {
        email.value = 'owner@portfolio.test';
        password.value = 'password';
    } else {
        email.value = 'visitor@portfolio.test';
        password.value = 'password';
    }
}

onMounted(() => {
    const role = new URLSearchParams(window.location.search).get('role');
    if (role === 'owner' || role === 'visitor') {
        selectRole(role);
    }
});
</script>

<template>
    <Head title="Log in" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-green-600"
    >
        {{ status }}
    </div>

    <!-- @chisel-passkeys -->
    <PasskeyVerify />
    <!-- @end-chisel-passkeys -->

    <!-- Quick Demo Role Selector (Seeded Accounts) -->
    <div
        role="group"
        aria-label="Choose seeded account role"
        class="mb-6"
    >
        <p
            class="mb-2 text-center text-[10px] font-semibold tracking-[0.2em] text-muted-foreground uppercase"
        >
            Quick Fill Demo Account
        </p>
        <div class="grid grid-cols-2 gap-2.5">
            <button
                type="button"
                :aria-pressed="selectedRole === 'owner'"
                :class="[
                    'flex flex-col items-center gap-1 rounded-sm border px-3 py-2.5 text-center transition',
                    selectedRole === 'owner'
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border bg-background/60 text-foreground hover:border-primary',
                ]"
                @click="selectRole('owner')"
            >
                <ShieldCheck class="h-4 w-4" aria-hidden="true" />
                <span class="text-[11px] font-semibold tracking-[0.12em] uppercase">
                    Owner
                </span>
                <span
                    :class="[
                        'text-[10px]',
                        selectedRole === 'owner'
                            ? 'text-primary-foreground/85'
                            : 'text-muted-foreground',
                    ]"
                >
                    Full Admin Access
                </span>
            </button>

            <button
                type="button"
                :aria-pressed="selectedRole === 'visitor'"
                :class="[
                    'flex flex-col items-center gap-1 rounded-sm border px-3 py-2.5 text-center transition',
                    selectedRole === 'visitor'
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border bg-background/60 text-foreground hover:border-primary',
                ]"
                @click="selectRole('visitor')"
            >
                <User class="h-4 w-4" aria-hidden="true" />
                <span class="text-[11px] font-semibold tracking-[0.12em] uppercase">
                    Visitor
                </span>
                <span
                    :class="[
                        'text-[10px]',
                        selectedRole === 'visitor'
                            ? 'text-primary-foreground/85'
                            : 'text-muted-foreground',
                    ]"
                >
                    Restricted Non-Owner
                </span>
            </button>
        </div>
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="email">Email address</Label>
                <Input
                    id="email"
                    v-model="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label for="password">Password</Label>
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-sm"
                        :tabindex="5"
                    >
                        Forgot your password?
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    v-model="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Password"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <Label for="remember" class="flex items-center space-x-3">
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>Remember me</span>
                </Label>
            </div>

            <Button
                type="submit"
                class="mt-4 w-full"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                Log in
            </Button>
        </div>

        <!-- @chisel-registration -->
        <div class="text-center text-sm text-muted-foreground">
            Don't have an account?
            <TextLink :href="register()" :tabindex="5">Sign up</TextLink>
        </div>
        <!-- @end-chisel-registration -->
    </Form>
</template>
