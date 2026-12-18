<script setup lang="ts">
import { useAuth } from '@/stores/auth';
import { Book, BookUser, LayoutDashboard, Library, Loader2, LogOut, Users } from '@lucide/vue';
import { storeToRefs } from 'pinia';
import { ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute()

const { loading } = storeToRefs(useAuth())
const { logout } = useAuth()
</script>

<template>
    <div class="w-64 h-screen fixed bg-white border-r border-gray-200">
        <div class="flex flex-col gap-5">
            <div class="flex items-center w-full gap-2 border-b p-4 border-gray-200">
                <Book class=""/>
                <h1 class="text-md font-medium">Admin Panel</h1>
            </div>
            <nav class="flex flex-col gap-1 px-4">
                <router-link to="/admin" :class="route.path === '/admin' ? 'text-blue-700 bg-gray-200' : ''" class="p-2 flex hover:bg-gray-200 transition duration-100 ease-in-out items-center gap-2 rounded-md text-black/60"><LayoutDashboard class="size-5"/>Dashboard</router-link>
                <router-link to="/admin/users" :class="route.path === '/admin/users' ? 'text-blue-700 bg-gray-200' : ''" class="p-2 flex hover:bg-gray-200 transition duration-100 ease-in-out items-center gap-2 rounded-md text-black/60"><Users class="size-5"/>Pengguna</router-link>
                <router-link to="/admin/books" :class="route.path.startsWith('/admin/books') ? 'text-blue-700 bg-gray-200' : ''" class="p-2 flex hover:bg-gray-200 transition duration-100 ease-in-out items-center gap-2 rounded-md text-black/60"><Book class="size-5"/>Buku</router-link>
                <router-link to="/admin/loans" :class="route.path === '/admin/loans' ? 'text-blue-700 bg-gray-200' : ''" class="p-2 flex hover:bg-gray-200 transition duration-100 ease-in-out items-center gap-2 rounded-md text-black/60"><BookUser class="size-5"/>Peminjaman</router-link>
                <button type="butto" @click="logout()" :disabled="loading" :class="loading ? 'bg-blue-800' : ''" class="p-2 font-medium bg-blue-700 rounded-md mt-5 text-white hover:bg-blue-800 transition duration-100 cursor-pointer flex items-center gap-2 justify-center">
                    <div v-if="loading" class="flex items-center gap-2">
                        <Loader2 class="size-5 animate-spin"/>Logout
                    </div>
                    <div v-else class="flex items-center gap-2">
                        <LogOut class="size-5"/>Logout
                    </div>
                </button>
            </nav>
        </div>
    </div>
</template>