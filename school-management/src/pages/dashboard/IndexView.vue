<template>
  <div>
    <component :is="dashboardComponent" />
  </div>
</template>

<script setup>
import { computed, shallowRef, onMounted } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import { useDashboardStore } from '@/stores/dashboardStore'
import SuperAdminDashboard from './SuperAdminDashboard.vue'
import SchoolAdminDashboard from './SchoolAdminDashboard.vue'
import TeacherDashboard from './TeacherDashboard.vue'
import StudentDashboard from './StudentDashboard.vue'
import ParentDashboard from './ParentDashboard.vue'
import AccountantDashboard from './AccountantDashboard.vue'
import LibrarianDashboard from './LibrarianDashboard.vue'

const authStore = useAuthStore()
const dashboardStore = useDashboardStore()
const role = computed(() => authStore.role)

const map = {
  super_admin: SuperAdminDashboard,
  school_admin: SchoolAdminDashboard,
  teacher: TeacherDashboard,
  student: StudentDashboard,
  parent: ParentDashboard,
  accountant: AccountantDashboard,
  librarian: LibrarianDashboard,
}

const dashboardComponent = computed(() => map[role.value] || SchoolAdminDashboard)

onMounted(() => {
  dashboardStore.fetchStats(role.value)
})
</script>
