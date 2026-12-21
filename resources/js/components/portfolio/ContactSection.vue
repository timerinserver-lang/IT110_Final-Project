<script setup lang="ts">
import type { FormKitNode } from '@formkit/core';
import { FormKit } from '@formkit/vue';
import { router } from '@inertiajs/vue3';
import { CheckCircle2, Globe, Mail, MapPin } from '@lucide/vue';
import { ref } from 'vue';

type ContactFormData = {
    name: string;
    email: string;
    message: string;
};

const submitted = ref(false);
const submitting = ref(false);

function handleSubmit(data: ContactFormData, node?: FormKitNode): void {
    submitting.value = true;
    submitted.value = false;

    router.post('/contact', data, {
        preserveScroll: true,
        onSuccess: () => {
            submitted.value = true;
            node?.reset();
        },
        onError: (errors) => {
            node?.setErrors([], errors);
        },
        onFinish: () => {
            submitting.value = false;
        },
    });
}
</script>

<template>
    <section
        id="contact"
        class="border-t border-[#d8ba7f]/22 bg-[#060a08] py-16 sm:py-24"
    >
        <div
            class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-10"
        >
            <!-- Left editorial CTA, contact metadata & framed JJ crest -->
            <div class="flex flex-col justify-between gap-10 lg:col-span-5">
                <div>
                    <h2
                        class="font-serif text-3xl leading-[1.08] font-normal tracking-[0.04em] text-[#efece6] uppercase sm:text-4xl"
                    >
                        Let's Create
                        <br />
                        <span class="text-[#d8ba7f] italic"
                            >Something Iconic</span
                        >
                    </h2>

                    <p
                        class="mt-4 max-w-md text-sm leading-relaxed text-[#b8bdb5]"
                    >
                        Available for IT collaborations, capstone builds, and
                        full-stack web projects. Messages are stored directly in
                        PostgreSQL and delivered to the owner's private inbox.
                    </p>

                    <ul class="mt-8 space-y-4 text-xs tracking-[0.16em] uppercase">
                        <li class="flex items-center gap-3 text-[#efece6]">
                            <Mail
                                class="h-4 w-4 shrink-0 text-[#d8ba7f]"
                                aria-hidden="true"
                            />
                            <a
                                href="mailto:timerinserver@gmail.com"
                                class="transition hover:text-[#d8ba7f]"
                            >
                                timerinserver@gmail.com
                            </a>
                        </li>
                        <li class="flex items-center gap-3 text-[#efece6]">
                            <MapPin
                                class="h-4 w-4 shrink-0 text-[#d8ba7f]"
                                aria-hidden="true"
                            />
                            <span>Butuan City, Philippines</span>
                        </li>
                        <li class="flex items-center gap-3 text-[#efece6]">
                            <Globe
                                class="h-4 w-4 shrink-0 text-[#d8ba7f]"
                                aria-hidden="true"
                            />
                            <span>Caraga State University · IT 110</span>
                        </li>
                    </ul>
                </div>

                <!-- Framed JJ crest box echoing reference bottom-right logo card -->
                <div
                    class="flex flex-col items-center justify-center rounded-sm border border-[#d8ba7f]/25 bg-[#0c1d16]/70 px-6 py-8 text-center sm:max-w-xs"
                >
                    <div
                        class="flex h-12 w-12 items-center justify-center border border-[#d8ba7f]/45 bg-[#060a08] font-serif text-xl font-semibold tracking-widest text-[#d8ba7f]"
                        aria-hidden="true"
                    >
                        JJ
                    </div>
                    <p
                        class="mt-4 font-serif text-lg tracking-[0.18em] text-[#efece6] uppercase"
                    >
                        Jobert Jan
                    </p>
                    <p
                        class="mt-1 text-[10px] tracking-[0.26em] text-[#d8ba7f] uppercase"
                    >
                        Full-Stack Developer
                    </p>
                </div>
            </div>

            <!-- Right FormKit Contact Form -->
            <div class="lg:col-span-7">
                <div
                    class="rounded-sm border border-[#d8ba7f]/25 bg-[#0c1d16]/85 p-6 shadow-xl sm:p-9"
                >
                    <p
                        class="mb-1 text-[11px] font-semibold tracking-[0.24em] text-[#d8ba7f] uppercase"
                    >
                        Direct Inquiry
                    </p>
                    <h3 class="font-serif text-2xl font-medium text-[#f2e1b9]">
                        Send a Message
                    </h3>

                    <div
                        class="my-5 h-px w-full bg-[#d8ba7f]/18"
                        aria-hidden="true"
                    />

                    <div
                        v-if="submitted"
                        role="status"
                        aria-live="polite"
                        class="mb-5 flex items-center gap-2.5 rounded-sm border border-[#d8ba7f]/40 bg-[#10281e] px-4 py-3 text-sm text-[#f2e1b9]"
                    >
                        <CheckCircle2
                            class="h-4 w-4 shrink-0 text-[#d8ba7f]"
                            aria-hidden="true"
                        />
                        Thank you! Your message has been saved to the owner's
                        inbox.
                    </div>

                    <FormKit
                        type="form"
                        :submit-label="
                            submitting ? 'Sending...' : 'Send Message'
                        "
                        :disabled="submitting"
                        incomplete-message="Please complete all required fields."
                        @submit="handleSubmit"
                    >
                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormKit
                                type="text"
                                name="name"
                                label="Your Name"
                                placeholder="e.g. Maria Santos"
                                validation="required|length:2,120"
                            />

                            <FormKit
                                type="email"
                                name="email"
                                label="Email Address"
                                placeholder="you@example.com"
                                validation="required|email"
                            />
                        </div>

                        <FormKit
                            type="textarea"
                            name="message"
                            label="Message"
                            rows="4"
                            placeholder="Tell me about your project or inquiry..."
                            validation="required|length:10,2000"
                        />
                    </FormKit>
                </div>
            </div>
        </div>
    </section>
</template>
