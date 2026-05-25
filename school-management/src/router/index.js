import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

const routes = [
  {
    path: '/',
    redirect: '/dashboard',
  },
  {
    path: '/auth',
    component: () => import('@/layouts/AuthLayout.vue'),
    children: [
      {
        path: 'login',
        name: 'Login',
        component: () => import('@/pages/auth/LoginView.vue'),
        meta: { guest: true },
      },
      {
        path: 'register',
        name: 'Register',
        component: () => import('@/pages/auth/RegisterView.vue'),
        meta: { guest: true },
      },
      {
        path: 'forgot-password',
        name: 'ForgotPassword',
        component: () => import('@/pages/auth/ForgotPasswordView.vue'),
        meta: { guest: true },
      },
      {
        path: 'reset-password',
        name: 'ResetPassword',
        component: () => import('@/pages/auth/ResetPasswordView.vue'),
        meta: { guest: true },
      },
    ],
  },
  {
    path: '/',
    component: () => import('@/layouts/DefaultLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: () => import('@/pages/dashboard/IndexView.vue'),
        meta: { title: 'Dashboard' },
      },
      {
        path: 'admins',
        name: 'Admins',
        component: () => import('@/pages/admins/AdminList.vue'),
        meta: { title: 'Administrators', roles: ['super_admin'] },
      },
      {
        path: 'students',
        name: 'Students',
        component: () => import('@/pages/students/StudentList.vue'),
        meta: { title: 'Students', roles: ['super_admin', 'school_admin', 'teacher', 'parent'] },
      },
      {
        path: 'students/create',
        name: 'StudentCreate',
        component: () => import('@/pages/students/StudentForm.vue'),
        meta: { title: 'Create Student' },
      },
      {
        path: 'students/:id',
        name: 'StudentDetail',
        component: () => import('@/pages/students/StudentDetail.vue'),
        meta: { title: 'Student Details' },
      },
      {
        path: 'students/:id/edit',
        name: 'StudentEdit',
        component: () => import('@/pages/students/StudentForm.vue'),
        meta: { title: 'Edit Student' },
      },
      {
        path: 'teachers',
        name: 'Teachers',
        component: () => import('@/pages/teachers/TeacherList.vue'),
        meta: { title: 'Teachers', roles: ['super_admin', 'school_admin'] },
      },
      {
        path: 'teachers/create',
        name: 'TeacherCreate',
        component: () => import('@/pages/teachers/TeacherForm.vue'),
        meta: { title: 'Create Teacher' },
      },
      {
        path: 'teachers/:id',
        name: 'TeacherDetail',
        component: () => import('@/pages/teachers/TeacherDetail.vue'),
        meta: { title: 'Teacher Details' },
      },
      {
        path: 'teachers/:id/edit',
        name: 'TeacherEdit',
        component: () => import('@/pages/teachers/TeacherForm.vue'),
        meta: { title: 'Edit Teacher' },
      },
      {
        path: 'parents',
        name: 'Parents',
        component: () => import('@/pages/parents/ParentList.vue'),
        meta: { title: 'Parents', roles: ['super_admin', 'school_admin'] },
      },
      {
        path: 'classes',
        name: 'Classes',
        component: () => import('@/pages/classes/ClassList.vue'),
        meta: { title: 'Classes' },
      },
      {
        path: 'classes/create',
        name: 'ClassCreate',
        component: () => import('@/pages/classes/ClassForm.vue'),
        meta: { title: 'Create Class' },
      },
      {
        path: 'classes/:id',
        name: 'ClassDetail',
        component: () => import('@/pages/classes/ClassDetail.vue'),
        meta: { title: 'Class Details' },
      },
      {
        path: 'classes/:id/edit',
        name: 'ClassEdit',
        component: () => import('@/pages/classes/ClassForm.vue'),
        meta: { title: 'Edit Class' },
      },
      {
        path: 'subjects',
        name: 'Subjects',
        component: () => import('@/pages/subjects/SubjectList.vue'),
        meta: { title: 'Subjects', roles: ['super_admin', 'school_admin'] },
      },
      {
        path: 'subjects/create',
        name: 'SubjectCreate',
        component: () => import('@/pages/subjects/SubjectForm.vue'),
        meta: { title: 'Create Subject' },
      },
      {
        path: 'subjects/:id',
        name: 'SubjectDetail',
        component: () => import('@/pages/subjects/SubjectList.vue'),
        meta: { title: 'Subject Details' },
      },
      {
        path: 'subjects/:id/edit',
        name: 'SubjectEdit',
        component: () => import('@/pages/subjects/SubjectForm.vue'),
        meta: { title: 'Edit Subject' },
      },
      {
        path: 'attendance',
        name: 'Attendance',
        component: () => import('@/pages/attendance/AttendanceView.vue'),
        meta: { title: 'Attendance' },
      },
      {
        path: 'attendance/report',
        name: 'AttendanceReport',
        component: () => import('@/pages/attendance/AttendanceReport.vue'),
        meta: { title: 'Attendance Report' },
      },
      {
        path: 'exams',
        name: 'Exams',
        component: () => import('@/pages/exams/ExamList.vue'),
        meta: { title: 'Exams' },
      },
      {
        path: 'exams/create',
        name: 'ExamCreate',
        component: () => import('@/pages/exams/ExamForm.vue'),
        meta: { title: 'Create Exam' },
      },
      {
        path: 'exams/:id/edit',
        name: 'ExamEdit',
        component: () => import('@/pages/exams/ExamForm.vue'),
        meta: { title: 'Edit Exam' },
      },
      {
        path: 'grades',
        name: 'Grades',
        component: () => import('@/pages/grades/GradeList.vue'),
        meta: { title: 'Grades' },
      },
      {
        path: 'grades/entry',
        name: 'GradeEntry',
        component: () => import('@/pages/grades/GradeForm.vue'),
        meta: { title: 'Grade Entry' },
      },
      {
        path: 'fees',
        name: 'Fees',
        component: () => import('@/pages/fees/FeeList.vue'),
        meta: { title: 'Fees' },
      },
      {
        path: 'fees/create',
        name: 'FeeCreate',
        component: () => import('@/pages/fees/FeeForm.vue'),
        meta: { title: 'Create Fee' },
      },
      {
        path: 'payments',
        name: 'Payments',
        component: () => import('@/pages/payments/PaymentList.vue'),
        meta: { title: 'Payments', roles: ['super_admin', 'school_admin', 'accountant'] },
      },
      {
        path: 'reports',
        name: 'Reports',
        component: () => import('@/pages/reports/ReportList.vue'),
        meta: { title: 'Reports' },
      },
      {
        path: 'timetable',
        name: 'Timetable',
        component: () => import('@/pages/timetable/TimetableView.vue'),
        meta: { title: 'Timetable' },
      },
      {
        path: 'assignments',
        name: 'Assignments',
        component: () => import('@/pages/assignments/AssignmentList.vue'),
        meta: { title: 'Assignments' },
      },
      {
        path: 'assignments/:id',
        name: 'AssignmentDetail',
        component: () => import('@/pages/assignments/AssignmentDetail.vue'),
        meta: { title: 'Assignment Details' },
      },
      {
        path: 'library',
        name: 'Library',
        component: () => import('@/pages/library/LibraryView.vue'),
        meta: { title: 'Library' },
      },
      {
        path: 'library/:id',
        name: 'BookDetail',
        component: () => import('@/pages/library/BookDetail.vue'),
        meta: { title: 'Book Details' },
      },
      {
        path: 'messages',
        name: 'Messages',
        component: () => import('@/pages/messages/MessagesView.vue'),
        meta: { title: 'Messages' },
      },
      {
        path: 'notifications',
        name: 'Notifications',
        component: () => import('@/pages/notifications/NotificationsView.vue'),
        meta: { title: 'Notifications' },
      },
      {
        path: 'settings',
        name: 'Settings',
        component: () => import('@/pages/settings/SettingsView.vue'),
        meta: { title: 'Settings' },
      },
      {
        path: 'profile',
        name: 'Profile',
        component: () => import('@/pages/profile/ProfileView.vue'),
        meta: { title: 'Profile' },
      },
    ],
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: () => import('@/pages/auth/NotFoundView.vue'),
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 }
  },
})

router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    return next({ name: 'Login', query: { redirect: to.fullPath } })
  }

  if (to.meta.guest && authStore.isAuthenticated) {
    return next({ name: 'Dashboard' })
  }

  if (to.meta.roles && !to.meta.roles.includes(authStore.role)) {
    return next({ name: 'Dashboard' })
  }

  document.title = to.meta.title ? `${to.meta.title} | EduNova` : 'EduNova'
  next()
})

export default router
