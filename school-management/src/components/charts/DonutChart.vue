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
  centerText: { type: String, default: '' },
})

const canvasRef = ref(null)
let chartInstance = null

const centerTextPlugin = {
  id: 'centerText',
  beforeDraw(chart) {
    const { ctx, width, height } = chart
    const text = props.centerText
    if (!text) return
    ctx.save()
    const isDark = document.documentElement.classList.contains('dark')
    const centerX = width / 2
    const centerY = height / 2
    ctx.textAlign = 'center'
    ctx.textBaseline = 'middle'
    ctx.font = 'bold 18px Inter, system-ui, sans-serif'
    ctx.fillStyle = isDark ? '#f1f5f9' : '#0f172a'
    ctx.fillText(text, centerX, centerY)
    ctx.restore()
  },
}

Chart.register(centerTextPlugin)

function createChart() {
  if (!canvasRef.value) return
  if (chartInstance) chartInstance.destroy()

  const ctx = canvasRef.value.getContext('2d')
  const isDark = document.documentElement.classList.contains('dark')

  const defaultColors = [
    '#6366f1', '#10b981', '#f59e0b', '#ef4444', '#3b82f6',
    '#8b5cf6', '#ec4899', '#14b8a6', '#f97316', '#06b6d4',
  ]

  chartInstance = new Chart(ctx, {
    type: 'doughnut',
    data: {
      ...props.data,
      datasets: props.data.datasets?.map(ds => ({
        ...ds,
        backgroundColor: ds.backgroundColor || defaultColors,
        borderColor: ds.borderColor || (isDark ? '#1e293b' : '#ffffff'),
        borderWidth: ds.borderWidth || 3,
        hoverOffset: 8,
      })),
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '70%',
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            color: isDark ? '#94a3b8' : '#64748b',
            padding: 16,
            usePointStyle: true,
            pointStyle: 'circle',
            font: { size: 11 },
          },
        },
        tooltip: {
          backgroundColor: isDark ? '#1e293b' : '#ffffff',
          titleColor: isDark ? '#f1f5f9' : '#0f172a',
          bodyColor: isDark ? '#cbd5e1' : '#334155',
          borderColor: isDark ? 'rgba(148,163,184,0.2)' : 'rgba(148,163,184,0.3)',
          borderWidth: 1,
          padding: 10,
          cornerRadius: 8,
          callbacks: {
            label: (ctx) => {
              const total = ctx.dataset.data.reduce((a, b) => a + b, 0)
              const pct = ((ctx.parsed / total) * 100).toFixed(1)
              return ` ${ctx.label}: ${ctx.parsed} (${pct}%)`
            },
          },
        },
      },
      ...props.options,
    },
    plugins: props.centerText ? [centerTextPlugin] : [],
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
