<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { index, update } from '@/routes/admin/coupons';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Coupons', href: index() },
            { title: 'Edit', href: '#' },
        ],
    },
});

const props = defineProps<{
    coupon: {
        id: number;
        code: string;
        type: string;
        value: string;
        min_order_amount: string | null;
        usage_limit: number | null;
        expires_at: string | null;
        is_active: boolean;
    };
}>();

const form = useForm({
    code: props.coupon.code,
    type: props.coupon.type,
    value: props.coupon.value,
    min_order_amount: props.coupon.min_order_amount,
    usage_limit: props.coupon.usage_limit,
    expires_at: props.coupon.expires_at ? props.coupon.expires_at.slice(0, 16) : '',
    is_active: props.coupon.is_active,
});

const submit = () => {
    form.put(update(props.coupon.id) as any);
};
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <Head title="Edit Coupon" />
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Edit Coupon</h1>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Code</label>
                    <input v-model="form.code" type="text" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm" required />
                    <div v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Type</label>
                        <select v-model="form.type" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm">
                            <option value="flat">Flat Amount</option>
                            <option value="percentage">Percentage</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Value</label>
                        <input v-model="form.value" type="number" step="0.01" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm" required />
                        <div v-if="form.errors.value" class="mt-1 text-sm text-red-600">{{ form.errors.value }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Min Order Amount <span class="text-gray-400">(Optional)</span></label>
                        <input v-model="form.min_order_amount" type="number" step="0.01" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Usage Limit <span class="text-gray-400">(Optional)</span></label>
                        <input v-model="form.usage_limit" type="number" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Expires At <span class="text-gray-400">(Optional)</span></label>
                        <input v-model="form.expires_at" type="datetime-local" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm" />
                    </div>
                    <div class="flex items-end pb-1">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input v-model="form.is_active" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-teal-600 focus:ring-teal-500" />
                            <span class="text-sm font-medium text-gray-900">Active</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                    <Link :href="index()" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancel</Link>
                    <button type="button" @click="() => form.reset()" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Reset</button>
                    <button type="submit" :disabled="form.processing" class="inline-flex justify-center rounded-md bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-500 disabled:opacity-50">
                        {{ form.processing ? 'Updating…' : 'Update Coupon' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
