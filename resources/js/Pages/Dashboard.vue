<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import { Bar, Pie } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  ArcElement,
} from 'chart.js'
import { computed } from 'vue'

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, ArcElement)

const props = defineProps({
  stats: { type: Object, required: true },
})

const pieData = computed(() => ({
  labels: (props.stats.categoryDistribution || []).map(c => c.name),
  datasets: [
    {
      data: (props.stats.categoryDistribution || []).map(c => c.total),
      backgroundColor: ['#4F46E5', '#9333EA', '#06B6D4', '#F59E0B', '#EF4444', '#10B981'],
      borderWidth: 0,
    },
  ],
}))

const barData = computed(() => ({
  labels: (props.stats.last6Months || []).map(m => m.label),
  datasets: [
    {
      label: 'Total Expenses',
      data: (props.stats.last6Months || []).map(m => m.total),
      backgroundColor: 'rgba(99,102,241,0.9)',
      borderRadius: 12,
      barThickness: 26,
    },
  ],
}))

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { position: 'bottom' } },
  scales: { x: { grid: { display: false } }, y: { grid: { color: '#E5E7EB' } } },
}
</script>

<template>
  <Head title="Dashboard — Soft Gradient" />
  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-end justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
      </div>
    </template>

    <div class="py-10">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
          <div
            class="p-8 rounded-2xl text-white shadow-xl bg-gradient-to-tr from-indigo-500 via-purple-600 to-pink-500"
          >
            <div class="text-sm/5 opacity-90">Total This Month</div>
            <div class="text-4xl font-extrabold mt-2">${{ props.stats.totalThisMonth }}</div>
          </div>

          <div
            v-if="props.stats.totalLastMonth !== undefined"
            class="p-8 rounded-2xl text-white shadow-xl bg-gradient-to-tr from-cyan-500 to-blue-600"
          >
            <div class="text-sm/5 opacity-90">Last Month</div>
            <div class="text-3xl font-bold mt-2">${{ props.stats.totalLastMonth }}</div>
          </div>

          <div
            v-if="props.stats.avgPerDay !== undefined"
            class="p-8 rounded-2xl text-white shadow-xl bg-gradient-to-tr from-emerald-500 to-teal-600"
          >
            <div class="text-sm/5 opacity-90">Avg / Day</div>
            <div class="text-3xl font-bold mt-2">${{ props.stats.avgPerDay }}</div>
          </div>

          <div
            v-if="props.stats.countThisMonth !== undefined"
            class="p-8 rounded-2xl text-white shadow-xl bg-gradient-to-tr from-rose-500 to-orange-500"
          >
            <div class="text-sm/5 opacity-90">Transactions</div>
            <div class="text-3xl font-bold mt-2">{{ props.stats.countThisMonth }}</div>
          </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <div class="bg-white/60 backdrop-blur-sm border border-white/40 rounded-2xl p-6 shadow-lg">
            <h3 class="font-semibold text-gray-800 mb-4 text-center">Expenses by Category (This Month)</h3>
            <div class="h-80">
              <Pie :data="pieData" :options="chartOptions" />
            </div>
          </div>

          <div class="bg-white/60 backdrop-blur-sm border border-white/40 rounded-2xl p-6 shadow-lg">
            <h3 class="font-semibold text-gray-800 mb-4 text-center">Monthly Totals (Last 6 Months)</h3>
            <div class="h-80">
              <Bar :data="barData" :options="chartOptions" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
