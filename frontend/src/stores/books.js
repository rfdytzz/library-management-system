import api from "@/pages/lib/api";
import { defineStore } from "pinia";
import { ref } from "vue";

export const useBooks = defineStore('books', () => {
    const books = ref({})
    const book = ref({})
    const current_page = ref(1)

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
        try {
            const res = await api.get(`/books/${id}`)

            book.value = res.data.data
        } catch (error) {
            console.log(error?.response?.data?.message)
        }
    }

    return {
        books,
        book,
        current_page,
        getBooks,
        getShowBook
    }
})