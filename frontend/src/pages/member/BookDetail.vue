<script setup lang="ts">
import { useAuth } from '@/stores/auth';
import { Book, Loader2, LogOut } from '@lucide/vue';
import Navbar from '../components/Navbar.vue';
import { onMounted, ref } from 'vue';
import { useLoan } from '@/stores/loan.js';
import { storeToRefs } from 'pinia';
import { useRoute } from 'vue-router';
import { useBooks } from '@/stores/books.js';

const route = useRoute()

const showModal = ref(false)
const toggleShow = () => {
    showModal.value = !showModal.value
    message.value = ''
    errorMessage.value = ''
}

const { loading, message, errorMessage } = storeToRefs(useLoan())
const { loan } = useLoan()

const handleSubmit = () => {
    loan(route.params.id)
}

const { book } = storeToRefs(useBooks())
const { getShowBook } = useBooks()

onMounted(() => {
    getShowBook(route.params.id)
})
</script>

<template>
    <Navbar />
    <div class="h-fit pt-25 px-5 w-full ">
        <div class="w-full h-fit p-5 grid gap-5 grid-cols-4">
            <div class="flex flex-col gap-2">
                <img :src="`http://localhost:8000/storage/${book.photo}`" class="rounded-md" alt="">
                <div class="flex flex-col">
                    <button @click="toggleShow"
                        class="bg-blue-700 flex items-center justify-center py-2 rounded-md font-medium text-white hover:bg-blue-800 transition duration-100 cursor-pointer">Ajukan
                        Pinjam</button>
                </div>
            </div>
            <div class="col-span-3 p-3">
                <table class="w-md border border-gray-300">
                    <tr class="border-b border-gray-300">
                        <th class="text-start p-2">Judul</th>
                        <td>{{ book.title }}</td>
                    </tr>
                    <tr class="border-b border-gray-300">
                        <th class="text-start p-2">Kategori</th>
                        <td>{{ book?.category?.name }}</td>
                    </tr>
                    <tr class="border-b border-gray-300">
                        <th class="text-start p-2">Penulis/Pengarang</th>
                        <td>{{ book.author }}</td>
                    </tr>
                    <tr class="border-b border-gray-300">
                        <th class="text-start p-2">Penerbit</th>
                        <td>{{ }}-</td>
                    </tr>
                    <tr class="border-b border-gray-300">
                        <th class="text-start p-2">ISBN</th>
                        <td>{{ book.isbn }}</td>
                    </tr>
                    <tr class="border-b border-gray-300">
                        <th class="text-start p-2">Stok</th>
                        <td>{{ book.stock }}</td>
                    </tr>
                </table>
                <div class="flex flex-col gap-2 mt-5">
                    <span class="font-medium">Deskripsi</span>
                    <p>Laskar Pelangi adalah novel pertama karya Andrea Hirata yang terbit pada tahun 2005
                        melalui penerbit Bentang Pustaka, mengisahkan perjuangan sepuluh anak dari keluarga kurang mampu
                        di Desa Gantung, Belitung, dalam menempuh pendidikan di SD Muhammadiyah yang serba terbatas.</p>
                </div>
            </div>
        </div>
    </div>

    <div v-if="showModal" class="w-full h-screen fixed inset-0 flex items-center justify-center bg-black/50">
        <div class="bg-white p-4 border max-w-md border-gray-200 rounded-md">
            <p>Ajukan Pinjam buku Laskar Pelangi?</p>
            <div v-if="errorMessage" class="flex flex-col w-full col gap-3">
                <div class="flex w-full items-center mt-3 bg-red-200 p-2 text-red-700 rounded-md">
                    {{ errorMessage }}
                </div>
                <button @click="toggleShow"
                    class="flex hover:bg-red-800 items-center flex-1 justify-center px-2 py-1 text-white bg-red-500 cursor-pointer rounded-md">Tutup</button>
            </div>
            <div v-else-if="message" class="flex flex-col w-full col gap-3">
                <div class="flex w-full items-center mt-3 bg-green-200 p-2 text-green-700 rounded-md">
                    {{ message }}
                </div>
                <button @click="toggleShow"
                    class="flex hover:bg-red-800 items-center flex-1 justify-center px-2 py-1 text-white bg-red-500 cursor-pointer rounded-md">Tutup</button>
            </div>
            <div v-else class="flex items-center gap-2 mt-3">
                <button @click="handleSubmit" :disabled="loading" :class="loading ? 'bg-blue-800' : ''"
                    class="flex gap-2 items-center hover:bg-blue-800 flex-1 justify-center px-2 py-1 text-white bg-blue-700 cursor-pointer rounded-md">
                    <div v-if="loading" class="flex items-center gap-2">
                        <Loader2 class="size-6 animate-spin" />
                    </div>
                    <div v-else class="flex items-center gap-2">
                        Ya
                    </div>
                </button>
                <button @click="toggleShow"
                    class="flex hover:bg-red-800 items-center flex-1 justify-center px-2 py-1 text-white bg-red-500 cursor-pointer rounded-md">Batal</button>
            </div>
        </div>
    </div>
</template>