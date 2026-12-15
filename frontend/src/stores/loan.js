import api from "@/pages/lib/api";
import { defineStore, storeToRefs } from "pinia";
import { ref } from "vue";
import { useBooks } from "./books";

export const useLoan = defineStore('loan', () => {
    const bookStore = useBooks()
    const message = ref('')
    const errorMessage = ref('')
    const loading = ref(false)

    const loan = async (book_id) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.post('/loans', {
                book_id: book_id
            })

            message.value = res.data.message

            bookStore.getShowBook(book_id)
        } catch (error) {
            console.log(error?.response?.data?.message)
            errorMessage.value = error?.response?.data?.message
        } finally {
            loading.value = false
        }
    }

    return {
        message,
        errorMessage,
        loading,
        loan
    }
})