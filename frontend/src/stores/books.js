import api from "@/lib/api";
import { defineStore } from "pinia";
import { ref } from "vue";
import { useRouter } from "vue-router";

export const useBooks = defineStore('books', () => {
    const router = useRouter()
    const books = ref({})
    const book = ref({})
    const current_page = ref(1)
    const loading = ref(false)
    const message = ref('')
    const errorMessage = ref('')

    const getBooks = async () => {
        try {
            const res = await api.get('/books')

            books.value = res.data.data.data
            current_page.value = res.data.current_page
        } catch (error) {
            console.log(error?.response?.data?.message)
        }
    }

    const getShowBook = async (id) => {
        book.value = null
        try {
            const res = await api.get(`/books/${id}`)

            book.value = res.data.data
        } catch (error) {
            console.log(error?.response?.data?.message)
        }
    }

    const addStock = async (id, qty) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.put(`/book/${id}/addstock`, {
                qty: qty
            })

            message.value = res.data.message

            getBooks()
            return true
        } catch (error) {
            errorMessage.value = error.response?.data?.message
            console.log(error.response?.data?.message)

            return false
        } finally {
            loading.value = false
        }
    }

    const reduceStock = async (id, qty) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.put(`/book/${id}/reducestock`, {
                qty: qty
            })

            message.value = res.data.message

            getBooks()
            return true
        } catch (error) {
            errorMessage.value = error.response?.data?.message
            console.log(error.response?.data?.message)

            return false
        } finally {
            loading.value = false
        }
    }
    
    const createBook = async (formData) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.post('/books', formData)
            message.value = res.data.message
            router.push('/admin/books')
        } catch (error) {
            console.log(error?.response?.data?.message)
            errorMessage.value = error?.response?.data?.message
        } finally {
            loading.value = false
        }
    }

    const editBook = async (id, formData) => {
        try {
            loading.value = true
            message.value = ''
            errorMessage.value = ''

            const res = await api.put(`/books/${id}`, formData)
            message.value = res.data.message
            router.push('/admin/books')
            // await getBooks()
        } catch (error) {
            console.log(error?.response?.data?.message)
            errorMessage.value = error?.response?.data?.message
        } finally {
            loading.value = false
        }
    }

    return {
        books,
        book,
        current_page,
        message,
        errorMessage,
        loading,
        getBooks,
        getShowBook,
        addStock,
        reduceStock,
        createBook,
        editBook
    }
})