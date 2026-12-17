<script setup lang="ts">
import { useAuth } from '@/stores/auth';
import { Check, Edit, Eye, Info, Loader2, LogOut, X } from '@lucide/vue';
import Sidebar from '../components/Sidebar.vue';
import { useAdminLoans } from '@/stores/adminLoans.js';
import { storeToRefs } from 'pinia';
import { onMounted, ref } from 'vue';

const auth = useAuth()
const handleLogout = () => {
    auth.logout()
}

const { loans, total, message, errorMessage, loading } = storeToRefs(useAdminLoans())
const { getAdminLoans, handleApprove, handleCancel, handleComplete } = useAdminLoans()

const date = ref({
    loan_date: '',
    due_date: '',
})

const closeMessage = () => {
    errorMessage.value = ''
    message.value = ''
}

const showApprove = ref(false)
const showApproveId = ref(0)
const toggleShowApprove = (id) => {
    message.value = ''
    errorMessage.value = ''
    showApproveId.value = id
    showApprove.value = !showApprove.value
}

const approve = async () => {
    const isSuccess = await handleApprove(showApproveId.value, date.value)

    if (isSuccess) {
        showApprove.value = false
    }
}

const showComplete = ref(false)
const showCompleteId = ref(0)
const returned_at = ref('')
const toggleShowComplete = (id) => {
    message.value = ''
    errorMessage.value = ''
    showCompleteId.value = id
    showComplete.value = !showComplete.value
}

const complete = async () => {
    const isSuccess = await handleComplete(showCompleteId.value, returned_at.value)
    
    if (isSuccess) {
        showComplete.value = false
    }
}

onMounted(() => {
    getAdminLoans()
})
</script>

<template>
    <Sidebar />
    <div class="h-fit w-full pl-64">
        <div class="p-10">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-semibold">Peminjaman buku</h1>
                <!-- <button class="p-2 bg-blue-700 rounded-md text-sm text-white hover:bg-blue-800 transition duration-100">+ Tambah pengguna</button> -->
            </div>
            <div class="grid mt-5 grid-cols-3 gap-5">
                <div class="bg-white border border-gray-200 rounded-md p-4 flex flex-col">
                    <span class="text-black/60">Total peminjaman</span>
                    <span class="text-4xl mt-3 font-semibold">{{ total.total }}</span>
                </div>
                <div class="bg-white border border-gray-200 rounded-md p-4 flex flex-col">
                    <span class="text-black/60">Selesai</span>
                    <span class="text-4xl mt-3 font-semibold">{{ total.completed }}</span>
                </div>
                <div class="bg-white border border-gray-200 rounded-md p-4 flex flex-col">
                    <span class="text-black/60">Ditolak</span>
                    <span class="text-4xl mt-3 font-semibold">{{ total.rejected }}</span>
                </div>
                <div class="bg-white border border-gray-200 rounded-md p-4 flex flex-col">
                    <span class="text-black/60">Pending</span>
                    <span class="text-4xl mt-3 font-semibold">{{ total.pending }}</span>
                </div>
                <div class="bg-white border border-gray-200 rounded-md p-4 flex flex-col">
                    <span class="text-black/60">Disetujui</span>
                    <span class="text-4xl mt-3 font-semibold">{{ total.approved }}</span>
                </div>
                <div class="bg-white border border-gray-200 rounded-md p-4 flex flex-col">
                    <span class="text-black/60">Dibatalkan</span>
                    <span class="text-4xl mt-3 font-semibold">{{ total.canceled }}</span>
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
                    <p class="font-medium">Daftar peminjaman</p>
                </div>
                <table class="w-full">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">ID</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">Peminjam/Buku</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">Tgl pinjam</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">Tgl kembali</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-start">Status</th>
                            <th class="py-2 px-5 text-sm text-black/60 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in loans"
                            class="hover:bg-gray-100 border-b border-gray-100 transition duration-100">
                            <td class="h-17 px-5 font-medium">{{ item.id }}</td>
                            <td class="h-17 px-5 font-medium">
                                <div class="flex items-center gap-2">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-sm">{{ item.user.name }} #{{ item.user.id
                                        }}</span>
                                        <span class="font-medium text-xs text-black/70">{{ item.book.title }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="h-17 px-5 font-medium">
                                <span class="font-medium text-sm">{{ item.loan_date || '-' }}</span>
                            </td>
                            <td class="h-17 px-5 font-medium">
                                <div class="flex items-center gap-2">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-sm">{{ item.due_date || '-' }}</span>
                                        <span class="font-medium text-sm">{{ item.returned_at || '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="h-17 px-5 font-medium">
                                <span v-if="item.status === 'completed'"
                                    class="font-medium text-xs p-1 bg-green-200 text-green-700 rounded-md">{{
                                        item.status }}</span>
                                <span v-if="item.status === 'canceled'"
                                    class="font-medium text-xs p-1 bg-gray-200 text-gray-700 rounded-md">{{ item.status
                                    }}</span>
                                <span v-if="item.status === 'pending'"
                                    class="font-medium text-xs p-1 bg-yellow-200 text-yellow-700 rounded-md">{{
                                        item.status }}</span>
                                <span v-if="item.status === 'approved'"
                                    class="font-medium text-xs p-1 bg-green-200 text-green-700 rounded-md">{{
                                        item.status }}</span>
                                <span v-if="item.status === 'rejected'"
                                    class="font-medium text-xs p-1 bg-red-200 text-red-700 rounded-md">{{ item.status
                                    }}</span>
                            </td>
                            <td class="flex h-17 px-5 items-center justify-end gap-2">
                                <div v-if="item.status === 'pending'" class="flex items-center gap-2">
                                    <button @click="toggleShowApprove(item.id)" :disabled="loading"
                                        :class="loading ? 'bg-green-600' : ''"
                                        class="px-2 py-1 rounded-md flex items-center gap-1 text-xs bg-green-500 text-white hover:bg-green-600 transition duration-100 cursor-pointer">
                                        <div v-if="loading" class="flex items-cemter gap-1 px-5">
                                            <Loader2 class="size-4 animate-spin" />
                                        </div>
                                        <div v-else class="flex items-cemter gap-1">
                                            <Check class="size-4" />Setujui
                                        </div>
                                    </button>
                                    <button @click="handleCancel(item.id)"
                                        class="px-2 py-1 rounded-md flex items-center gap-1 text-xs bg-red-500 text-white hover:bg-red-600 transition duration-100 cursor-pointer">
                                        <div v-if="loading" class="flex items-cemter gap-1 px-5">
                                            <Loader2 class="size-4 animate-spin" />
                                        </div>
                                        <div v-else class="flex items-cemter gap-1">
                                            <X class="size-4" />Tolak
                                        </div>
                                    </button>
                                </div>
                                <div v-if="item.status === 'approved'" class="flex items-center gap-2">
                                    <button @click="toggleShowComplete(item.id)"
                                        class="px-2 py-1 rounded-md flex items-center gap-1 text-xs bg-blue-500 text-white hover:bg-blue-600 transition duration-100 cursor-pointer">Kembalikan</button>
                                </div>
                                <div v-if="item.status === 'canceled'" class="flex items-center gap-2">
                                    <span class="italic text-xs text-black/60">dibatalkan</span>
                                </div>
                                <div v-if="item.status === 'completed'" class="flex items-center gap-2">
                                    <span class="italic text-xs text-black/60">selesai</span>
                                </div>
                                <div v-if="item.status === 'rejected'" class="flex items-center gap-2">
                                    <span class="italic text-xs text-black/60">ditolak</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div v-if="showApprove" class="w-full h-screen fixed inset-0 flex items-center justify-center bg-black/50">
        <div class="bg-white p-4 border max-w-md w-md border-gray-200 rounded-md">
            <p>Setujui peminjaman ini? (id: {{ showApproveId }})</p>
            <form @submit.prevent="approve" class="flex flex-col w-full col gap-3">
                <div v-if="errorMessage" class="flex flex-col w-full col gap-3">
                    <div class="flex w-full items-center mt-3 bg-red-200 p-2 text-red-700 rounded-md">
                        {{ errorMessage }}
                    </div>
                </div>
                <div class="flex mt-2 flex-col gap-2">
                    <label for="" class="text-sm font-medium text-black/60">Tgl Peminjaman</label>
                    <input type="date" name="" id="" v-model="date.loan_date"
                        class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100">
                </div>
                <div class="flex mt-2 flex-col gap-2">
                    <label for="" class="text-sm font-medium text-black/60">Tgl Dikembalikan</label>
                    <input type="date" name="" id="" v-model="date.due_date"
                        class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex hover:bg-green-800 items-center flex-1 justify-center px-2 py-1 text-white bg-green-500 cursor-pointer rounded-md">Setujui</button>
                    <button @click="toggleShowApprove"
                        class="flex hover:bg-red-800 items-center flex-1 justify-center px-2 py-1 text-white bg-red-500 cursor-pointer rounded-md">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div v-if="showComplete" class="w-full h-screen fixed inset-0 flex items-center justify-center bg-black/50">
        <div class="bg-white p-4 border max-w-md w-md border-gray-200 rounded-md">
            <p>Selesaikan peminjaman ini? (id: {{ showCompleteId }})</p>
            <form @submit.prevent="complete" class="flex flex-col w-full col gap-3">
                <div v-if="errorMessage" class="flex flex-col w-full col gap-3">
                    <div class="flex w-full items-center mt-3 bg-red-200 p-2 text-red-700 rounded-md">
                        {{ errorMessage }}
                    </div>
                </div>
                <div class="flex mt-2 flex-col gap-2">
                    <label for="" class="text-sm font-medium text-black/60">Tgl Pengembalian</label>
                    <input type="date" name="" id="" v-model="returned_at"
                        class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex hover:bg-green-800 items-center flex-1 justify-center px-2 py-1 text-white bg-green-500 cursor-pointer rounded-md">Selesaikan</button>
                    <button @click="toggleShowComplete"
                        class="flex hover:bg-red-800 items-center flex-1 justify-center px-2 py-1 text-white bg-red-500 cursor-pointer rounded-md">Batal</button>
                </div>
            </form>
        </div>
    </div>
</template>