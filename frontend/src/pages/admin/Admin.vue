<script setup lang="ts">
import { useAuth } from '@/stores/auth';
import { LogOut } from '@lucide/vue';

const auth = useAuth()
const handleLogout = () => {
    auth.logout()
}
</script>

<template>
    <h1>Admin area</h1>

    <button type="button" @click="handleLogout" class="flex items-center gap-2 m-10 bg-blue-700 text-white p-2 rounded-md cursor-pointer"><LogOut />Logout</button>
</template>