<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { index, create, edit, destroy } from '@/routes/admin/coupons';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Coupons',
                href: index(),
            },
        ],
    },
});

defineProps<{
    coupons: Array<{
        id: number;
        code: string;
        type: string;
        value: string;
        used_count: number;
        usage_limit: number | null;
        is_active: boolean;
    }>;
}>();

const deleteCoupon = (id: number) => {
    const url = destroy(id);
    if (confirm('Are you sure you want to delete this coupon?')) {
        router.delete(url as any);
    }
};
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <Head title="Coupons" />
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Manage Coupons</h1>
            <Link :href="create()" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                Create Coupon
            </Link>
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow ring-1 ring-black ring-opacity-5">
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Discount</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Usage</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <tr v-for="coupon in coupons" :key="coupon.id">
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ coupon.code }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            {{ coupon.type === 'flat' ? '৳' + coupon.value : coupon.value + '%' }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            {{ coupon.used_count }} / {{ coupon.usage_limit || '∞' }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            <span :class="[coupon.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700', 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium']">
                                {{ coupon.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <Link :href="edit(coupon.id)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</Link>
                            <button @click="deleteCoupon(coupon.id)" class="text-red-600 hover:text-red-900">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
