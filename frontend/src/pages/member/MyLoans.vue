<script setup lang="ts">
import { Book, CalendarArrowUp, CalendarCheck2, CalendarClock, Loader2, LogOut } from '@lucide/vue';
import Navbar from '../components/Navbar.vue';
import { storeToRefs } from 'pinia';
import { onMounted } from 'vue';
import { useMyLoans } from '@/stores/myloans.js';

const { myloans, message, loading } = storeToRefs(useMyLoans())
const { getMyLoans, cancel } = useMyLoans()

const formatDate = (date) => {
    if (!date) return '-'

    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    })
}

const handleCancel = async (id) => {
    cancel(id)
}

onMounted(() => {
    getMyLoans()
})
</script>

<template>
    <Navbar />
    <div class="h-fit pt-25 px-5 w-full ">
        <h1 class="mb-5 text-xl font-bold">Peminjaman saya</h1>
        <div class="grid grid-cols-2 gap-5">
            <div v-for="item in myloans" class="bg-white p-5 border border-gray-200 rounded-md">
                <div class="flex items-center justify-between">
                    <div class="flex flex-col">
                        <p class="font-medium text-xl">{{ item.book.title }} ({{ item.book.category.name }})</p>
                        <p class="font-medium text-black/60 text-sm">ID Peminjaman #{{ item.id }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div v-if="item.status === 'pending'" class="bg-yellow-200 px-2 py-0.5 rounded-md text-sm text-yellow-700">
                            Pending
                        </div>
                        <div v-if="item.status === 'completed'" class="bg-green-200 px-2 py-0.5 rounded-md text-sm text-green-700">
                            Completed
                        </div>
                        <div v-if="item.status === 'approved'" class="bg-green-200 px-2 py-0.5 rounded-md text-sm text-green-700">
                            Approved
                        </div>
                        <div v-if="item.status === 'rejected'" class="bg-red-200 px-2 py-0.5 rounded-md text-sm text-red-700">
                            Rejected
                        </div>
                        <div v-if="item.status === 'canceled'" class="bg-gray-200 px-2 py-0.5 rounded-md text-sm text-gray-700">
                            Canceled
                        </div>
                        <button @click="handleCancel(item.id)" :disabled="loading" :class="loading ? 'bg-red-600' : ''" v-if="item.status === 'pending'" class="text-sm px-2 py-1 hover:bg-red-600 bg-red-500 rounded-md text-white cursor-pointer flex items-center gap-2">
                            <span v-if="loading" class="flex items-center gap-1 px-4.5">
                                <Loader2 class="size-5 animate-spin"/>
                            </span>
                            <span v-else>
                                Batalkan
                            </span>
                        </button>
                    </div>
                </div>
                <div class="flex items-center border-t gap-5 mt-4 border-gray-200 pt-5">
                    <div class="flex items-center gap-2 text-sm">
                        <CalendarArrowUp class="size-4" /> {{ formatDate(item.loan_date) }}
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <CalendarClock class="size-4" /> {{ formatDate(item.due_date) }}
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <CalendarCheck2 class="size-4" /> {{ formatDate(item.returned_at) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>