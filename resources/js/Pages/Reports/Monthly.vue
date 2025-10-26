<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    reportData: Object,
    filters: Object,
});

const filterForm = ref({
    year: props.filters.year,
    month: props.filters.month,
});

const years = computed(() => {
    const currentYear = new Date().getFullYear();
    return Array.from({ length: 5 }, (_, i) => currentYear - i);
});

const months = [
    { value: 1, name: 'January' }, { value: 2, name: 'February' },
    { value: 3, name: 'March' }, { value: 4, name: 'April' },
    { value: 5, name: 'May' }, { value: 6, name: 'June' },
    { value: 7, name: 'July' }, { value: 8, name: 'August' },
    { value: 9, name: 'September' }, { value: 10, name: 'October' },
    { value: 11, name: 'November' }, { value: 12, name: 'December' }
];

const applyFilters = () => {
    router.get(route('reports.monthly.index'), filterForm.value, {
        preserveState: true,
        replace: true,
    });
};

const exportUrl = computed(() => {
    return `${route('reports.monthly.export')}?year=${filterForm.value.year}&month=${filterForm.value.month}`;
});
</script>
<template>
    <Head title="Monthly Report" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Monthly Report</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="flex items-end space-x-4">
                        <div>
                            <label for="year" class="block text-sm font-medium text-gray-700">Year</label>
                            <select v-model="filterForm.year" id="year" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
                            </select>
                        </div>
                        <div>
                            <label for="month" class="block text-sm font-medium text-gray-700">Month</label>
                            <select v-model="filterForm.month" id="month" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option v-for="m in months" :key="m.value" :value="m.value">{{ m.name }}</option>
                            </select>
                        </div>
                        <PrimaryButton @click="applyFilters">View Report</PrimaryButton>
                        <a :href="exportUrl" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Export PDF
                        </a>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-blue-800">TOTAL EXPENSES</h3>
                            <p class="text-3xl font-bold text-blue-900">${{ reportData.total.toFixed(2) }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-green-800">TRANSACTIONS</h3>
                            <p class="text-3xl font-bold text-green-900">{{ reportData.transactions_count }}</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-yellow-800">AVERAGE EXPENSE</h3>
                            <p class="text-3xl font-bold text-yellow-900">${{ reportData.average.toFixed(2) }}</p>
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-semibold mb-4">Summary by Category</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transactions</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">% of Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="item in reportData.summary" :key="item.category_name">
                                    <td class="px-6 py-4 whitespace-nowrap">{{ item.category_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ item.count }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">${{ item.total.toFixed(2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ item.percentage }}%</td>
                                </tr>
                                 <tr v-if="!reportData.summary.length">
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No data for this period.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>