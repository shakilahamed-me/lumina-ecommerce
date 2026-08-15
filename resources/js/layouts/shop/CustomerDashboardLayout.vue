<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import ShopLayout from '@/layouts/shop/ShopLayout.vue';
// @ts-ignore
import { LayoutDashboard, User, Settings as SettingsIcon, LogOut } from '@lucide/vue';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const logout = () => {
    router.post('/logout');
};

const isActive = (path: string) => {
    return page.url.startsWith(path) 
        ? 'bg-shop-primary-50 text-shop-primary-700 font-medium' 
        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 font-medium transition-colors';
};
</script>

<template>
    <ShopLayout>
        <div class="bg-gray-50/50 py-10 min-h-[calc(100vh-64px)]">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Sidebar -->
                    <div class="w-full lg:w-64 flex-shrink-0">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden sticky top-24">
                            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 rounded-full bg-shop-primary-100 flex items-center justify-center text-shop-primary-700 font-bold text-xl uppercase">
                                        {{ user?.name.charAt(0) }}
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 truncate max-w-[150px]">{{ user?.name }}</h3>
                                        <p class="text-xs text-gray-500 truncate max-w-[150px]">{{ user?.email }}</p>
                                    </div>
                                </div>
                            </div>
                            <nav class="p-4 space-y-1">
                                <Link href="/customer/dashboard" :class="['flex items-center gap-3 px-3 py-2.5 rounded-lg', isActive('/customer/dashboard')]">
                                    <LayoutDashboard class="h-5 w-5" />
                                    Dashboard
                                </Link>
                                <Link href="/settings/profile" :class="['flex items-center gap-3 px-3 py-2.5 rounded-lg', isActive('/settings/profile')]">
                                    <User class="h-5 w-5" />
                                    My Profile
                                </Link>
                                <Link href="/settings/security" :class="['flex items-center gap-3 px-3 py-2.5 rounded-lg', isActive('/settings/security')]">
                                    <SettingsIcon class="h-5 w-5" />
                                    Security Settings
                                </Link>
                                <button @click="logout" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 hover:bg-red-50 font-medium transition-colors text-left mt-4 border-t border-gray-100 pt-4">
                                    <LogOut class="h-5 w-5" />
                                    Logout
                                </button>
                            </nav>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="flex-1">
                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </ShopLayout>
</template>
