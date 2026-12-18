<script setup lang="ts">
import { useAuth } from '@/stores/auth';
import { Eye, LogOut } from '@lucide/vue';
import Sidebar from '../components/Sidebar.vue';
import { storeToRefs } from 'pinia';
import { useUsers } from '@/stores/Users.js';
import { onMounted } from 'vue';

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-Id', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const { users } = storeToRefs(useUsers())
const { getUsers } = useUsers()

onMounted(() => {
    getUsers()
})
</script>

<template>
    <Sidebar />
    <div class="h-fit w-full pl-64">
        <div class="p-10">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-semibold">Pengguna</h1>
                <button class="p-2 bg-blue-700 rounded-md text-sm text-white hover:bg-blue-800 transition duration-100">+ Tambah pengguna</button>
            </div>
            <div class="mt-10 bg-white rounded-md border border-gray-200">
                <div class="flex items-center p-5">
                    <p class="font-medium">Daftar pengguna terdaftar</p>
                </div>
                <table class="w-full">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">ID</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">Nama</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">Dibuat pada</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in users" class="hover:bg-gray-100 transition duration-100">
                            <td class="h-17 px-5 font-medium">{{ item.id }}</td>
                            <td class="h-17 px-5 font-medium">
                                <div class="flex items-center gap-2">
                                    <div class="h-9 w-9 flex items-center justify-center text-white bg-blue-700 rounded-full">{{ item.name.charAt(0) }}</div>
                                    <div class="flex flex-col">
                                        <span class="font-medium text-sm">{{ item.name }}</span>
                                        <span class="font-medium text-xs text-black/70">{{ item.email }}</span>   
                                    </div>
                                </div>
                            </td>
                            <td class="h-17 px-5 font-medium">
                                <span class="font-medium text-sm">{{ formatDate(item.created_at) }}</span>
                            </td>
                            <td class="flex h-17 px-5 items-center justify-end gap-2">
                                <button class="p-1 rounded-md hover:bg-gray-200 transition duration-100">
                                    <Eye class="size-5 text-black/60"/>
                                </button>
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
</template>