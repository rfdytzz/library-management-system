import api from "@/pages/lib/api";
import { defineStore } from "pinia";
import { ref } from "vue";
import { useRouter } from "vue-router";

export const useAuth = defineStore('auth', () => {
    const router = useRouter()
    const user = ref(null)
    const message = ref('')
    const errorMessage = ref('')
    const loading = ref(false)

    const fetchUser = async () => {
        try {
            user.value = null
            const res = await api.get('/auth/me')
            user.value = res.data
        } catch (error) {
            console.log(error?.response?.data?.message)
        }
    }

    const login = async (data) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.post('/auth/login', data)

            user.value = res.data.data
            localStorage.setItem('token', res.data.data.token)
            message.value = res.data.message

            if (res.data.data.role === 'admin'){
                router.push('/admin')
            } else {
                router.push('/')
            }
        } catch (error) {
            console.log(error?.response?.data?.message)
            errorMessage.value = error?.response?.data?.message
        } finally {
            loading.value = false
        }
    }

    const logout = async () => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.post('/auth/logout')
            user.value = null
            message.value = res.data.message

            localStorage.removeItem('token')
            await fetchUser()
            router.push('/login')
        } catch (error) {
            console.log(error?.response?.data?.message)
            errorMessage.value = error?.response?.data?.message
        } finally {
            loading.value = false
        }
    }

    const register = async (data) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.post('/auth/register', data)

            message.value = res.data.message
            router.push('/login')
        } catch (error) {
            console.log(error?.response?.data?.message)
            errorMessage.value = error?.response?.data?.message
        } finally {
            loading.value = false
        }
    }

    return {
        user,
        message,
        errorMessage,
        loading,
        login,
        logout,
        register,
        fetchUser
    }
})