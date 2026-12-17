import api from "@/pages/lib/api";
import { defineStore } from "pinia";
import { ref } from "vue";

export const useAdminLoans = defineStore('adminLoans', () => {
    const loans = ref({})
    const loan = ref({})
    const total = ref({})
    const message = ref('')
    const errorMessage = ref('')
    const loading = ref(false)

    const getAdminLoans = async () => {
        try {
            const res = await api.get('/loans')

            loans.value = res.data.data
            total.value = res.data.total
        } catch (error) {
            console.log(error.response?.data)
        }
    }

    const getShowAdminLoans = async (id) => {
        try {
            const res = await api.get(`/loans/${id}`)

            loan.value = res.data.data
        } catch (error) {
            console.log(error.response?.data)
        }
    }

    const handleApprove = async (id, date) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.put(`/loans/${id}/approve`, date)

            message.value = res.data.message
            getAdminLoans()

            return true
        } catch (error) {
            console.log(error.response?.data?.message)
            errorMessage.value = error.response?.data?.message

            return false
        } finally {
            loading.value = false
        }
    }

    const handleCancel = async (id) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.put(`/loans/${id}/reject`)

            message.value = res.data.message
            getAdminLoans()

            return true
        } catch (error) {
            console.log(error.response?.data?.message)
            errorMessage.value = error.response?.data?.message

            return false
        } finally {
            loading.value = false
        }
    }

    const handleComplete = async (id, returned_at) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.put(`/loans/${id}/complete`, {
                returned_at: returned_at
            })
            message.value = res.data.message

            getAdminLoans()
            return true
        } catch (error) {
            console.log(error?.response?.data?.message)
            errorMessage.value = error?.response?.data?.message

            return false
        } finally {
            loading.value = false
        }
    }

    return {
        loans,
        loan,
        total,
        message,
        errorMessage,
        loading,
        getAdminLoans,
        getShowAdminLoans,
        handleApprove,
        handleCancel,
        handleComplete
    }
})