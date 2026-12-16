<script setup lang="ts">
import { useRoute } from 'vue-router';
import Sidebar from '../components/Sidebar.vue';
import { useAdminLoans } from '@/stores/adminLoans.js';
import { storeToRefs } from 'pinia';
import { onMounted } from 'vue';

const route = useRoute()
const loanId = route.params.id
const useLoans = useAdminLoans()

const { loan } = storeToRefs(useLoans)
const { getShowAdminLoans } = useLoans

onMounted(() => {
    getShowAdminLoans(loanId)
})
</script>

<template>
    <Sidebar />
    <div class="h-fit w-full pl-64">
        <div class="p-10">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-semibold">Detail peminjaman buku</h1>
                <!-- <button class="p-2 bg-blue-700 rounded-md text-sm text-white hover:bg-blue-800 transition duration-100">+ Tambah pengguna</button> -->
            </div>
            <div class="col-span-3 mt-5">
                <h2 class="text-md font-medium mb-3">Peminjam</h2>
                <table class="w-md border border-gray-300">
                    <tr class="border-b border-gray-300">
                        <th class="text-start p-2">Nama</th>
                        <td>{{ loan.user.name }}</td>
                    </tr>
                    <tr class="border-b border-gray-300">
                        <th class="text-start p-2">ID</th>
                        <td>{{ loan.user.id }}</td>
                    </tr>
                </table>
                <div class="flex flex-col gap-2 mt-5">
                    <span class="font-medium">Deskripsi</span>
                    <p>Laskar Pelangi adalah novel pertama karya Andrea Hirata yang terbit pada tahun 2005
                        melalui penerbit Bentang Pustaka, mengisahkan perjuangan sepuluh anak dari keluarga kurang mampu
                        di Desa Gantung, Belitung, dalam menempuh pendidikan di SD Muhammadiyah yang serba terbatas.</p>
                </div>
            </div>
            <p>{{ loan }}</p>
        </div>
    </div>
</template>