<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { home } from '@/routes';
import ShopLogo from '@/components/shop/ShopLogo.vue';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="flex min-h-svh flex-col md:flex-row bg-background">
        <!-- Left Side: Image / Brand -->
        <div class="hidden md:flex flex-1 relative bg-muted items-center justify-center overflow-hidden">
            <img src="/images/auth-bg.jpg" alt="Lumina Authentication" class="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0 bg-primary/30 backdrop-blur-sm"></div>
            
            <div class="relative z-10 flex flex-col items-center justify-center p-12 text-center text-white">
                <div class="bg-white/10 p-8 rounded-2xl backdrop-blur-md shadow-2xl border border-white/20">
                    <ShopLogo variant="dark" class="mb-6 scale-125 origin-center justify-center" />
                    <h2 class="text-3xl font-bold tracking-tight mb-2 text-white">Welcome to Lumina</h2>
                    <p class="text-lg text-white/90 max-w-sm">Experience the premium way to shop online. Discover curated products with a seamless experience.</p>
                </div>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="flex flex-1 items-center justify-center p-6 md:p-10">
            <div class="w-full max-w-sm">
                <div class="flex flex-col gap-8">
                    <!-- Mobile Logo -->
                    <div class="flex md:hidden justify-center mb-4">
                        <ShopLogo variant="light" />
                    </div>

                    <div class="space-y-2 text-center">
                        <h1 class="text-2xl font-bold tracking-tight">{{ title }}</h1>
                        <p class="text-sm text-muted-foreground">
                            {{ description }}
                        </p>
                    </div>
                    
                    <div class="bg-card p-8 rounded-xl shadow-sm border border-border">
                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
