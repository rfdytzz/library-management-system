import api from "@/lib/api";
import { defineStore } from "pinia";
import { ref } from "vue";

export const useUsers = defineStore('users', () => {
    const users = ref({})

    const getUsers = async () => {
        try {
            const res = await api.get('/users')

            users.value = res.data.data
        } catch (error) {
            console.log(error.response?.data?.message)
        }
    }

    return {
        users,
        getUsers
    }
})