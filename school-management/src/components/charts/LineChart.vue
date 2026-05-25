<template>
  <div class="relative">
    <canvas ref="canvasRef"></canvas>
    <div v-if="loading" class="absolute inset-0 flex items-center justify-center bg-white/50 dark:bg-surface-900/50 rounded-xl">
      <div class="w-6 h-6 border-2 border-primary-500 border-t-transparent rounded-full animate-spin"></div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, onUnmounted } from 'vue'
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

const props = defineProps({
  data: { type: Object, required: true },
  options: { type: Object, default: () => ({}) },
  height: { type: Number, default: 200 },
  loading: { type: Boolean, default: false },
})

const canvasRef = ref(null)
let chartInstance = null

function createChart() {
  if (!canvasRef.value) return
  if (chartInstance) chartInstance.destroy()

  const ctx = canvasRef.value.getContext('2d')
  const isDark = document.documentElement.classList.contains('dark')
  const gridColor = isDark ? 'rgba(148, 163, 184, 0.1)' : 'rgba(148, 163, 184, 0.2)'
  const textColor = isDark ? '#94a3b8' : '#64748b'

  chartInstance = new Chart(ctx, {
    type: 'line',
    data: {
      ...props.data,
      datasets: props.data.datasets?.map(ds => ({
        ...ds,
        fill: true,
        tension: 0.4,
        backgroundColor: ds.backgroundColor || (isDark ? 'rgba(99, 102, 241, 0.1)' : 'rgba(99, 102, 241, 0.15)'),
        borderColor: ds.borderColor || '#6366f1',
        pointBackgroundColor: ds.pointBackgroundColor || '#6366f1',
        pointBorderColor: '#ffffff',
        pointBorderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6,
        borderWidth: 2,
      })),
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: isDark ? '#1e293b' : '#ffffff',
          titleColor: isDark ? '#f1f5f9' : '#0f172a',
          bodyColor: isDark ? '#cbd5e1' : '#334155',
          borderColor: isDark ? 'rgba(148,163,184,0.2)' : 'rgba(148,163,184,0.3)',
          borderWidth: 1,
          padding: 10,
          cornerRadius: 8,
        },
      },
      scales: {
        y: {
          grid: { color: gridColor },
          ticks: { color: textColor, font: { size: 11 } },
          beginAtZero: true,
        },
        x: {
          grid: { display: false },
          ticks: { color: textColor, font: { size: 11 } },
        },
      },
      ...props.options,
    },
  })
}

onMounted(createChart)

watch(() => props.data, createChart, { deep: true })

watch(() => document.documentElement.classList.contains('dark'), () => {
  setTimeout(createChart, 100)
})

onUnmounted(() => {
  if (chartInstance) chartInstance.destroy()
})
</script>
