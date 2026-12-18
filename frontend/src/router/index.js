import Books from '@/pages/admin/Books.vue'
import Dashboard from '@/pages/admin/Dashboard.vue'
import EditBook from '@/pages/admin/EditBook.vue'
import Loans from '@/pages/admin/Loans.vue'
import Users from '@/pages/admin/Users.vue'
import Login from '@/pages/auth/Login.vue'
import Register from '@/pages/auth/Register.vue'
import Forbidden from '@/pages/Forbidden.vue'
import BookDetail from '@/pages/member/BookDetail.vue'
import Member from '@/pages/member/Member.vue'
import MyLoans from '@/pages/member/MyLoans.vue'
import { useAuth } from '@/stores/auth'
import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/login', component: Login, meta: { guest: true } },
    { path: '/register', component: Register, meta: { guest: true } },

    { path: '/', redirect: '/books' },

    { path: '/myloans', component: MyLoans, meta: { auth: true, role: 'member' } },
    { path: '/admin', component: Dashboard, meta: { auth: true, role: 'admin' } },
    { path: '/admin/books', component: Books, meta: { auth: true, role: 'admin' } },
    { path: '/admin/books/add', component: EditBook, meta: { auth: true, role: 'admin' } },
    { path: '/admin/books/edit/:id', component: EditBook, meta: { auth: true, role: 'admin' } },
    { path: '/admin/users', component: Users, meta: { auth: true, role: 'admin' } },

    { path: '/admin/loans', component: Loans, meta: { auth: true, role: 'admin' } },

    { path: '/books', component: Member, meta: { auth: true, role: 'member' } },
    { path: '/books/:id', component: BookDetail, meta: { auth: true, role: 'member' } },

    { path: '/forbidden', component: Forbidden },
  ],
})

router.beforeEach(async (to) => {
  const token = localStorage.getItem('token')
  const auth = useAuth()

  if (token && !auth.user) {
    await auth.fetchUser()
  }

  if (to.meta.guest && auth.user) {
    if (auth.user.role === 'admin') {
      return '/admin'
    }
    
    return '/'
  }

  if (to.meta.auth && !auth.user) {
    return '/login'
  }

  if (to.meta.role && to.meta.role !== auth?.user?.role) {
    if (auth?.user?.role === 'admin') {
      return '/admin'
    }

    return '/'
  }
})

export default router
