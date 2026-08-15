<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import CustomerDashboardLayout from '@/layouts/shop/CustomerDashboardLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const { breadcrumbs = [] } = defineProps<{
    breadcrumbs?: BreadcrumbItem[];
}>();

const page = usePage();
const isAdmin = computed(() => page.props.auth?.user?.role === 'admin');
</script>

<template>
    <AppLayout v-if="isAdmin" :breadcrumbs="breadcrumbs">
        <slot />
    </AppLayout>
    <CustomerDashboardLayout v-else>
        <slot />
    </CustomerDashboardLayout>
</template>
