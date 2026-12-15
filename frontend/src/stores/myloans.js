import api from "@/pages/lib/api";
import { defineStore } from "pinia";
import { ref } from "vue";

export const useMyLoans = defineStore('myLoans', () => {
    const myloans = ref({})
    const loading = ref(false)
    const message = ref('')

    const getMyLoans = async () => {
        try {
            const res = await api.get('/myloans')

            myloans.value = res.data.data
        } catch (error) {
            console.log(error?.response?.data?.message)
        }
    }

    const cancel = async (id) => {
        try {
            loading.value = true
            const res = await api.put(`/loans/${id}/cancel`)

            message.value = res.data.message
            getMyLoans()
        } catch (error) {
            console.log(error?.response?.data?.message)
        } finally {
            loading.value = false
        }
    }

    return {
        myloans,
        message,
        loading,
        getMyLoans,
        cancel
    }
})