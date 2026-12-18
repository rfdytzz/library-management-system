import api from "@/lib/api";
import { defineStore } from "pinia";
import { ref } from "vue";

export const useCategory = defineStore('category', () => {
    const categories = ref([])

    const getCategory = async () =>{
        const res = await api.get('categories')
        categories.value = res.data.data
    }

    return {
        categories,
        getCategory
    }
})