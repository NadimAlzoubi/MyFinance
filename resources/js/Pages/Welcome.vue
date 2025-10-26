<script setup>
import { Head, Link } from "@inertiajs/vue3";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Welcome" />
    
    <div class="min-h-screen bg-[#eef1f6] text-[#2a2e37] flex flex-col overflow-hidden">

        <!-- subtle soft gradient glow -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-[-120px] left-1/2 -translate-x-1/2 w-[700px] h-[700px] rounded-full 
                bg-[#8BA3F8]/40 blur-[120px]"></div>
        </div>

        <!-- Header -->
        <header class="flex items-center justify-between px-10 py-6 backdrop-blur-sm">
            <div class="flex items-center gap-3">
                <ApplicationLogo class="h-9 w-auto text-[#5865F2]" />
                <span class="text-2xl font-semibold tracking-tight">MyFinance</span>
            </div>

            <nav v-if="canLogin" class="flex items-center gap-4 text-sm font-medium">
                <template v-if="$page.props.auth.user">
                    <Link
                        :href="route('dashboard')"
                        class="px-5 py-2 rounded-lg bg-[#5865F2] text-white hover:bg-[#4f58d6] transition"
                    >
                        Dashboard
                    </Link>
                </template>

                <template v-else>
                    <Link
                        :href="route('login')"
                        class="px-5 py-2 rounded-lg border border-[#5865F2]/30 text-[#5865F2] hover:bg-white transition"
                    >
                        Log In
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-5 py-2 rounded-lg bg-[#5865F2] text-white hover:bg-[#4f58d6] transition"
                    >
                        Create Account
                    </Link>
                </template>
            </nav>
        </header>

        <!-- HERO -->
        <main class="flex flex-col items-center text-center pt-24 pb-28 px-6">
            <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-[#2a2e37] leading-snug">
                Understand Your Spending.<br />
                <span class="text-[#5865F2]">Effortlessly.</span>
            </h1>

            <p class="mt-5 text-lg text-[#5c6273] max-w-2xl">
                A refined and modern tool to track your expenses with clarity, comfort, and simplicity.
            </p>

            <div class="mt-10 flex gap-4">
                <Link
                    :href="route('register')"
                    class="px-8 py-3 rounded-xl bg-[#5865F2] text-white text-lg font-medium hover:bg-[#4f58d6] transition shadow-sm"
                >
                    Get Started
                </Link>

                <Link
                    :href="route('login')"
                    class="px-8 py-3 rounded-xl bg-white/60 backdrop-blur-sm border border-[#5865F2]/20 text-[#2a2e37] text-lg hover:bg-white/80 transition shadow-sm"
                >
                    Sign In
                </Link>
            </div>
        </main>

        <!-- FEATURES -->
        <section class="px-10 pb-24 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <div class="bg-white/60 backdrop-blur-lg border border-white/50 rounded-2xl p-7 shadow-sm">
                <h3 class="text-xl font-semibold mb-2">Minimal & Clean</h3>
                <p class="text-[#5c6273] text-sm leading-relaxed">
                    Designed to be visually calm, easy to focus on, and pleasant to use daily.
                </p>
            </div>

            <div class="bg-white/60 backdrop-blur-lg border border-white/50 rounded-2xl p-7 shadow-sm">
                <h3 class="text-xl font-semibold mb-2">Insightful Analytics</h3>
                <p class="text-[#5c6273] text-sm leading-relaxed">
                    Understand where your money goes with elegant charts & summaries.
                </p>
            </div>

            <div class="bg-white/60 backdrop-blur-lg border border-white/50 rounded-2xl p-7 shadow-sm">
                <h3 class="text-xl font-semibold mb-2">Fast & Lightweight</h3>
                <p class="text-[#5c6273] text-sm leading-relaxed">
                    A smooth experience with no clutter or distractions.
                </p>
            </div>
        </section>

        <!-- Footer -->
        <footer class="text-center py-6 text-sm text-[#777c8b]">
            © {{ new Date().getFullYear() }} MyFinance — Designed for clarity.
        </footer>

    </div>
</template>
