<script setup>
import { useAuth } from '@/stores/auth';
import { Bookmark, ChevronDown, Loader2, LogOut, UserCircle } from '@lucide/vue';
import { storeToRefs } from 'pinia';
import { ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute()
const auth = useAuth()

const { user, loading } = storeToRefs(auth)
const handleLogout = () => {
    auth.logout()
}

const showMenu = ref(false)
const toggleShowMenu = () => {
    showMenu.value = !showMenu.value
}
</script>

<template>
    <div class="flex z-20 fixed top-0 w-full items-center justify-between px-10 bg-white h-20">
        <router-link to="/" class="text-xl font-bold">Library Management System</router-link>
        <div class="flex items-center gap-10">
            <nav class="flex items-center gap-5 font-medium">
                <router-link to="/"
                    :class="route.path === '/' ? 'text-blue-700' : 'text-black hover:text-blue-700'">Home</router-link>
                <router-link to="/books"
                    :class="route.path.startsWith('/books') ? 'text-blue-700' : 'text-black hover:text-blue-700'">Books</router-link>
                <router-link to="/myloans"
                    :class="route.path === '/myloans' ? 'text-blue-700' : 'text-black hover:text-blue-700'">My loans</router-link>
            </nav>
            <div class="flex flex-col relative items-end">
                <button type="button" @click="toggleShowMenu" class="flex cursor-pointer items-center gap-2">
                    <span class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center text-white">
                        {{ user.name.charAt(0) }}
                    </span>
                    {{ user.name }}
                    <ChevronDown class="size-5" />
                </button>
                <div v-if="showMenu"
                    class="absolute bg-white py-2 border w-40 border-gray-200 gap-2 flex flex-col rounded-md top-11">
                    <router-link to=""
                        class="flex items-center gap-2 px-3 py-1.5 hover:bg-gray-200 transition duration-100">
                        <UserCircle class="size-5" />Profile
                    </router-link>
                    <router-link to=""
                        class="flex items-center gap-2 px-3 py-1.5 hover:bg-gray-200 transition duration-100">
                        <Bookmark class="size-5" />Bookmark
                    </router-link>
                    <button @click="handleLogout" :class="loading ? 'bg-red-200' : ''"
                        class="flex items-center gap-2 px-3 py-1.5 hover:bg-red-200 cursor-pointer transition duration-100">
                        <div v-if="loading" class="flex items-center gap-2">
                            <Loader2 class="size-5 animate-spin" />Log out
                        </div>
                        <div v-else class="flex items-center gap-2">
                            <LogOut class="size-5" />Log out
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>