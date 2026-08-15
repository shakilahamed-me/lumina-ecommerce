<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
// @ts-ignore
import { Package, Clock, CheckCircle, ShoppingBag } from '@lucide/vue';
import { formatTaka } from '@/lib/shop/currency';
import { computed } from 'vue';

defineOptions({ layout: AppLayout });

type CustomerOrder = {
    id: number;
    order_number: string;
    total: number;
    status: string;
    payment_status: string;
    placed_at: string;
    item_count: number;
};

const props = defineProps<{
    orders: CustomerOrder[];
}>();

const getStatusColor = (status: string) => {
    switch (status) {
        case 'delivered':
            return 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400';
        case 'cancelled':
            return 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400';
        case 'processing':
            return 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400';
        case 'shipped':
            return 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400';
        default:
            return 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300';
    }
};

const getPaymentStatusColor = (status: string) => {
    switch (status) {
        case 'paid':
            return 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400';
        case 'failed':
            return 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400';
        default:
            return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400';
    }
};

const totalOrders = computed(() => props.orders.length);
const totalSpent = computed(() => props.orders.filter(o => o.status !== 'cancelled').reduce((sum, o) => sum + o.total, 0));
const pendingOrders = computed(() => props.orders.filter(o => o.status === 'pending' || o.status === 'processing').length);
</script>

<template>
    <Head title="My Dashboard" />

    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                Dashboard Overview
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Welcome back! Here is a summary of your account activity.
            </p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-4">
                <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                    <ShoppingBag class="h-6 w-6" />
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ totalOrders }}</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-4">
                <div class="h-12 w-12 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">
                    <Clock class="h-6 w-6" />
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Pending Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ pendingOrders }}</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-4">
                <div class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                    <CheckCircle class="h-6 w-6" />
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Spent</p>
                    <p class="text-2xl font-bold text-gray-900">{{ formatTaka(totalSpent) }}</p>
                </div>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Orders</h3>
                    <p class="mt-1 text-sm text-gray-500">Your latest transactions and their status.</p>
                </div>
            </div>
            
            <div v-if="orders.length === 0" class="text-center py-16">
                <Package class="mx-auto h-12 w-12 text-gray-300" />
                <h3 class="mt-2 text-sm font-semibold text-gray-900">No orders</h3>
                <p class="mt-1 text-sm text-gray-500">You haven't placed any orders yet.</p>
                <div class="mt-6">
                    <Link href="/shop" class="inline-flex items-center justify-center rounded-lg bg-shop-primary-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-shop-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-shop-primary-600 transition-colors">
                        Start Shopping
                    </Link>
                </div>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead>
                        <tr>
                            <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-sm font-semibold text-gray-900">Order ID</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Date</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Items</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Total</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Payment</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <tr v-for="order in orders" :key="order.id" class="hover:bg-gray-50 transition-colors">
                            <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-medium text-gray-900">
                                {{ order.order_number }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                {{ order.placed_at }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                {{ order.item_count }} item(s)
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900 font-medium">
                                {{ formatTaka(order.total) }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <span :class="['inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset ring-white/10', getPaymentStatusColor(order.payment_status)]">
                                    {{ order.payment_status }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <span :class="['inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset ring-white/10', getStatusColor(order.status)]">
                                    {{ order.status }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
