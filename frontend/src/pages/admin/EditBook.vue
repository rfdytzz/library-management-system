<script setup lang="ts">
import { useRoute } from 'vue-router';
import Sidebar from '../components/Sidebar.vue';
import { useBooks } from '@/stores/books.js';
import { storeToRefs } from 'pinia';
import { onMounted, ref, watch } from 'vue';
import { useCategory } from '@/stores/Category.js';
import { Info, Loader2 } from '@lucide/vue';
const route = useRoute()

const { loading, message, errorMessage, book } = storeToRefs(useBooks())
const { getShowBook, createBook, editBook } = useBooks()
const { categories } = storeToRefs(useCategory())
const { getCategory } = useCategory()

const image = ref(null)
const preview = ref(null)
const handleFile = (e) => {
    const file = e.target.files[0]
    if (file) {
        image.value = file
        preview.value = URL.createObjectURL(file)
    }
}

const data = ref({
    title: '',
    author: '',
    isbn: '',
    category_id: '',
})

const handleSubmit = async () => {
    const formData = new FormData()

    formData.append('title', data.value.title)
    formData.append('author', data.value.author)
    formData.append('isbn', data.value.isbn)
    formData.append('category_id', data.value.category_id)

    if (image.value) {
        formData.append('photo', image.value)
    }

    await editBook(route.params.id, formData)
}

const closeMessage = () => {
    message.value= ''
    errorMessage.value = ''
}

onMounted(async () => {
    await getShowBook(route.params.id)
    await getCategory()

    if (!book.value) return
    data.value = {
        title: book?.value?.title,
        author: book?.value?.author,
        isbn: book?.value?.isbn,
        category_id: book?.value?.category_id,
    }
})
</script>

<template>
    <Sidebar />
    <div class="h-fit w-full pl-64">
        <div class="p-10">
            <div class="flex items-center justify-between">
                <h1 v-if="book" class="text-3xl font-semibold">{{ book.title }}</h1>
                <button :disabled="loading" type="submit" form="book-form"
                    class="p-2 bg-blue-700 rounded-md text-sm text-white hover:bg-blue-800 transition duration-100">
                    <div v-if="loading" class="flex items-center gap-2">
                        <Loader2 class="size-5 animate-spin" />
                        Tambah Buku
                    </div>
                    <div v-else class="flex items-center gap-2">
                        Tambah Buku
                    </div>
                </button>
            </div>

            <div class="mt-10 grid grid-cols-3 gap-5">
                <div class="bg-white p-5 border col-span-2 rounded-md border-gray-200">
                    <form @submit.prevent="handleSubmit" id="book-form" action="" class="flex flex-col gap-5">
                        <div v-if="errorMessage"
                            class="bg-red-200 text-red-700 col-span-3 rounded-md py-2 px-3 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <Info class="size-5" /> {{ errorMessage }}
                            </div>
                            <X @click="closeMessage" class="size-5 cursor-pointer" />
                        </div>
                        <div class="flex items-start gap-2 flex-col w-full">
                            <label for="" class="font-medium text-sm">Title</label>
                            <input type="text" name="" id="" v-model="data.title"
                                class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100"
                                placeholder="Book title">
                        </div>
                        <div class="flex items-start gap-2 flex-col w-full">
                            <label for="" class="font-medium text-sm">Author</label>
                            <input type="text" name="" id="" v-model="data.author" value="book.author"
                                class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100"
                                placeholder="Author">
                        </div>
                        <div class="flex items-start gap-2 flex-col w-full">
                            <label for="" class="font-medium text-sm">ISBN</label>
                            <input type="text" name="" id="" v-model="data.isbn"
                                class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100"
                                placeholder="Book isbn">
                        </div>
                        <div class="flex items-start gap-2 flex-col w-full">
                            <label for="" class="font-medium text-sm">Category</label>
                            <select type="text" name="" id="" v-model="data.category_id"
                                class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100"
                                placeholder="Book isbn">
                                <option value="">Pilih Kategori</option>
                                <option v-for="item in categories" :value="item.id">{{ item.name }}</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="bg-white p-5 border rounded-md border-gray-200 flex flex-col">
                    <div class="flex items-start gap-2 flex-col w-full">
                        <label for="" class="font-medium text-sm">Photo</label>
                        <input type="file" name="" id="" form="book-form"
                            class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100"
                            @change="handleFile" accept="image/*">
                        <img :src="preview" width="w-full" alt="">
                        <img :src="`http://localhost:8000/storage/${book.photo}`" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>