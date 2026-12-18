<script setup lang="ts">
import { Book, LogOut } from '@lucide/vue';
import Navbar from '../components/Navbar.vue';
import { useBooks } from '@/stores/books.js';
import { storeToRefs } from 'pinia';
import { onMounted } from 'vue';

const { books, current_page } = storeToRefs(useBooks())
const { getBooks } = useBooks()

onMounted(() => {
    getBooks()
})
</script>

<template>
    <Navbar />
    <div class="h-fit pt-25 px-5 w-full ">
        <div class="w-full h-fit p-5 grid gap-5 grid-cols-5">
            <div v-for="item in books" class="bg-white flex flex-col border border-gray-200 rounded-md overflow-hidden">
                <div class="flex items-center relative">
                    <img :src="`http://localhost:8000/storage/${item.photo}`" alt="">
                    <div class="flex flex-col items-end gap-2 top-4 right-4 absolute">
                        <div class="flex text-sm items-center bg-white gap-1 py-1 px-2 rounded-md">
                            <span class="font-bold">{{ item.category.name }}</span>
                        </div>
                        <div class="flex text-sm items-center bg-white gap-1 p-1 rounded-md">
                            <Book class="size-5" /><span class="font-bold">{{ item.stock }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col justify-between p-4 h-full">
                    <div class="flex flex-col">
                        <span class="font-medium">{{ item.title }}</span>
                        <span class="font-medium text-sm text-black/60">{{ item.author }}</span>
                    </div>
                    <div class="flex mt-auto pt-5 items-center gap-2 w-full">
                        <router-link :to="`/books/${item.id}`"
                            class="px-2 py-1 text-white flex-1 flex justify-center hover:bg-blue-800 transition duration-100 rounded-md bg-blue-700">Detail</router-link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>