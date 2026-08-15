<script setup lang="ts">
import { ShieldCheck, Truck, Banknote, BadgeCheck } from '@lucide/vue';
</script>

<template>
    <section
        class="relative overflow-hidden bg-white py-10"
        aria-label="Why shop with us"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                
                <!-- Feature 1 -->
                <div class="group relative flex items-center gap-4 rounded-2xl bg-slate-50 p-5 transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-xl hover:shadow-shop-primary-900/5 dark:bg-slate-900/50 dark:hover:bg-slate-900">
                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-shop-primary-500/5 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                    <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm ring-1 ring-slate-100 transition-transform duration-300 group-hover:scale-110 group-hover:ring-shop-primary-100 dark:bg-slate-800 dark:ring-slate-700">
                        <Truck class="h-6 w-6 text-shop-primary-600 dark:text-shop-primary-400" />
                    </div>
                    <div class="relative">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white transition-colors group-hover:text-shop-primary-700 dark:group-hover:text-shop-primary-400">
                            Nationwide Delivery
                        </h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Fast inside &amp; outside Dhaka
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="group relative flex items-center gap-4 rounded-2xl bg-slate-50 p-5 transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-xl hover:shadow-emerald-900/5 dark:bg-slate-900/50 dark:hover:bg-slate-900">
                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-emerald-500/5 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                    <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm ring-1 ring-slate-100 transition-transform duration-300 group-hover:scale-110 group-hover:ring-emerald-100 dark:bg-slate-800 dark:ring-slate-700">
                        <Banknote class="h-6 w-6 text-emerald-600 dark:text-emerald-400" />
                    </div>
                    <div class="relative">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white transition-colors group-hover:text-emerald-700 dark:group-hover:text-emerald-400">
                            Cash on Delivery
                        </h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Pay when you receive
                        </p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="group relative flex items-center gap-4 rounded-2xl bg-slate-50 p-5 transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-xl hover:shadow-indigo-900/5 dark:bg-slate-900/50 dark:hover:bg-slate-900">
                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-indigo-500/5 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                    <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm ring-1 ring-slate-100 transition-transform duration-300 group-hover:scale-110 group-hover:ring-indigo-100 dark:bg-slate-800 dark:ring-slate-700">
                        <ShieldCheck class="h-6 w-6 text-indigo-600 dark:text-indigo-400" />
                    </div>
                    <div class="relative">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white transition-colors group-hover:text-indigo-700 dark:group-hover:text-indigo-400">
                            Secure Payment
                        </h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            SSLCommerz protected
                        </p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="group relative flex items-center gap-4 rounded-2xl bg-slate-50 p-5 transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-xl hover:shadow-amber-900/5 dark:bg-slate-900/50 dark:hover:bg-slate-900">
                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-amber-500/5 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                    <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm ring-1 ring-slate-100 transition-transform duration-300 group-hover:scale-110 group-hover:ring-amber-100 dark:bg-slate-800 dark:ring-slate-700">
                        <BadgeCheck class="h-6 w-6 text-amber-600 dark:text-amber-400" />
                    </div>
                    <div class="relative">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white transition-colors group-hover:text-amber-700 dark:group-hover:text-amber-400">
                            Genuine Products
                        </h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            100% Quality guaranteed
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
</template>
