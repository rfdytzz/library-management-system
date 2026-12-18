<script setup lang="ts">
import { BookMinus, BookPlus, Check, Edit, Eye, Loader2, LogOut, X } from '@lucide/vue';
import Sidebar from '../components/Sidebar.vue';
import { storeToRefs } from 'pinia';
import { onMounted, ref } from 'vue';
import { useBooks } from '@/stores/books.js';

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-Id', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    })
}

const showStockAdd = ref(false)
const showStockReduce = ref(false)
const showStockId = ref(0)
const stock = ref(0)
const toggleShowStockAdd = (id) => {
    message.value = ''
    errorMessage.value = ''
    showStockId.value = id
    showStockAdd.value = !showStockAdd.value
}
const toggleShowStockReduce = (id) => {
    message.value = ''
    showStockId.value = id
    showStockReduce.value = !showStockReduce.value
}

const qtyAdd = ref(0)
const qtyReduce = ref(0)

const { books, message, errorMessage, loading } = storeToRefs(useBooks())
const { getBooks, addStock, reduceStock } = useBooks()

const handleAdd = async () => {
    const isSuccess = await addStock(showStockId.value, qtyAdd.value)

    if (isSuccess) {
        showStockAdd.value = false
    }
}

const handleReduce = async () => {
    const isSuccess = await reduceStock(showStockId.value, qtyReduce.value)

    if (isSuccess) {
        showStockReduce.value = false
    }
}

const closeMessage = () => {
    message.value = ''
    errorMessage.value = ''
}

onMounted(() => {
    getBooks()
})
</script>

<template>
    <Sidebar />
    <div class="h-fit w-full pl-64">
        <div class="p-10">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-semibold">Daftar buku</h1>
                <router-link to="/admin/books/add"
                    class="p-2 bg-blue-700 rounded-md text-sm text-white hover:bg-blue-800 transition duration-100">+
                    Tambah pengguna</router-link>
            </div>
            <div class="grid mt-5 grid-cols-3 gap-5">
                <div class="bg-white border border-gray-200 rounded-md p-4 flex flex-col">
                    <span class="text-black/60">Total peminjaman</span>
                    <span class="text-4xl mt-3 font-semibold">0</span>
                </div>
                <div class="bg-white border border-gray-200 rounded-md p-4 flex flex-col">
                    <span class="text-black/60">Selesai</span>
                    <span class="text-4xl mt-3 font-semibold">0</span>
                </div>
                <div class="bg-white border border-gray-200 rounded-md p-4 flex flex-col">
                    <span class="text-black/60">Ditolak</span>
                    <span class="text-4xl mt-3 font-semibold">0</span>
                </div>
                <div v-if="message"
                    class="bg-green-200 text-green-700 col-span-3 rounded-md py-2 px-3 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <Check class="size-5" /> {{ message }}
                    </div>
                    <X @click="closeMessage" class="size-5 cursor-pointer" />
                </div>
            </div>
            <div class="mt-5 bg-white rounded-md border border-gray-200">
                <div class="flex items-center p-5">
                    <p class="font-medium">Daftar pengguna terdaftar</p>
                </div>
                <table class="w-full">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">ID</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">Nama</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">Ditambahkan pada</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">Stock</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in books" class="hover:bg-gray-100 transition duration-100">
                            <td class="h-17 px-5 font-medium">{{ item.id }}</td>
                            <td class="h-17 px-5 font-medium">
                                <div class="flex items-center gap-2">
                                    <img :src="`http://localhost:8000/storage/${item.photo}`"
                                        class="h-9 w-9 flex items-center justify-center object-cover text-white bg-blue-700 rounded-sm"></img>
                                    <div class="flex flex-col">
                                        <span class="font-medium text-sm">{{ item.title }}</span>
                                        <span class="font-medium text-xs text-black/70">{{ item.author }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="h-17 px-5 font-medium">
                                <span class="font-medium text-sm">{{ formatDate(item.created_at) }}</span>
                            </td>
                            <td class="h-17 px-5 font-medium">
                                <span class="font-medium text-sm text-center">{{ item.stock }}</span>
                            </td>
                            <td class="flex h-17 px-5 items-center justify-end gap-2">
                                <button @click="toggleShowStockAdd(item.id)" :disabled="loading"
                                    class="px-2 py-1 rounded-md flex items-center gap-1 text-xs text-black transition duration-100 cursor-pointer p-1 hover:bg-gray-200">
                                    <div v-if="loading" class="flex items-cemter gap-1">
                                        <Loader2 class="size-4 animate-spin" />
                                    </div>
                                    <div v-else class="flex items-cemter gap-1">
                                        <BookPlus class="size-5 text-black/60" />
                                    </div>
                                </button>
                                <button @click="toggleShowStockReduce(item.id)" :disabled="loading"
                                    class="px-2 py-1 rounded-md flex items-center gap-1 text-xs text-black transition duration-100 cursor-pointer p-1 hover:bg-gray-200">
                                    <div v-if="loading" class="flex items-cemter gap-1">
                                        <Loader2 class="size-4 animate-spin" />
                                    </div>
                                    <div v-else class="flex items-cemter gap-1">
                                        <BookMinus class="size-5 text-black/60" />
                                    </div>
                                </button>
                                <router-link :to="`/admin/books/edit/${item.id}`"
                                    class="p-1 rounded-md hover:bg-gray-200 transition duration-100">
                                    <Edit class="size-5 text-black/60" />
                                </router-link>
                                <!-- <button class="p-1 rounded-md hover:bg-gray-200 transition duration-100">
                                    <Eye class="size-5"/>
                                </button> -->
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div v-if="showStockAdd" class="w-full h-screen fixed inset-0 flex items-center justify-center bg-black/50">
        <div class="bg-white p-4 border max-w-md w-sm border-gray-200 rounded-md">
            <p>Tambah stok buku ini? (id: {{ showStockId }})</p>
            <form @submit.prevent="handleAdd" class="flex flex-col w-full col gap-3">
                <div v-if="errorMessage" class="flex flex-col w-full col gap-3">
                    <div class="flex w-full items-center mt-3 bg-red-200 p-2 text-red-700 rounded-md">
                        {{ errorMessage }}
                    </div>
                </div>
                <div class="flex mt-2 flex-col gap-2">
                    <label for="" class="text-sm font-medium text-black/60">Qty</label>
                    <input minlength="0" type="number" name="" id="" v-model="qtyAdd"
                        class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex hover:bg-blue-800 items-center flex-1 justify-center px-2 py-1 text-white bg-blue-700 cursor-pointer rounded-md">Tambah
                        stok</button>
                    <button @click="toggleShowStockAdd"
                        class="flex hover:bg-red-800 items-center flex-1 justify-center px-2 py-1 text-white bg-red-500 cursor-pointer rounded-md">Batal</button>
                </div>
            </form>
        </div>
    </div>
    <div v-if="showStockReduce" class="w-full h-screen fixed inset-0 flex items-center justify-center bg-black/50">
        <div class="bg-white p-4 border max-w-md w-sm border-gray-200 rounded-md">
            <p>Kurangi stok buku ini? (id: {{ showStockId }})</p>
            <form @submit.prevent="handleReduce" class="flex flex-col w-full col gap-3">
                <div v-if="errorMessage" class="flex flex-col w-full col gap-3">
                    <div class="flex w-full items-center mt-3 bg-red-200 p-2 text-red-700 rounded-md">
                        {{ errorMessage }}
                    </div>
                </div>
                <div class="flex mt-2 flex-col gap-2">
                    <label for="" class="text-sm font-medium text-black/60">Qty</label>
                    <input minlength="0" type="number" name="" id="" v-model="qtyReduce"
                        class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex hover:bg-blue-800 items-center flex-1 justify-center px-2 py-1 text-white bg-blue-700 cursor-pointer rounded-md">Kurangi
                        stok</button>
                    <button @click="toggleShowStockReduce"
                        class="flex hover:bg-red-800 items-center flex-1 justify-center px-2 py-1 text-white bg-red-500 cursor-pointer rounded-md">Batal</button>
                </div>
            </form>
        </div>
    </div>
</template>