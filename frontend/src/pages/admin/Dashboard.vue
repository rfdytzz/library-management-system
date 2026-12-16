<script setup lang="ts">
import { useAuth } from '@/stores/auth';
import { LogOut } from '@lucide/vue';
import Sidebar from '../components/Sidebar.vue';

const auth = useAuth()
const handleLogout = () => {
    auth.logout()
}
</script>

<template>
    <Sidebar />
    <div class="h-fit w-full pl-64">
        <div class="p-5">
            <h1>Admin area</h1>
        </div>
    </div>
</template>