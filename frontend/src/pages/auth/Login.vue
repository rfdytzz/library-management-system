<script setup lang="ts">
import { useAuth } from '@/stores/auth';
import { Info, Loader2, X } from '@lucide/vue';
import { storeToRefs } from 'pinia';
import { ref } from 'vue';

const show = ref(false)
const toggleShow = () => {
    show.value = !show.value
}

const auth = useAuth()
const { message, errorMessage, loading, user } = storeToRefs(auth)
const { login } = auth

const data = ref({
    email: '',
    password: ''
})

const handleLogin = () => {
    login(data.value)
}

const closeMessage = () => {
    errorMessage.value = ''
}
</script>

<template>
    <div class="w-full h-screen flex items-center justify-center">
        <div class="p-5 py-5 border w-100 border-gray-200 bg-white rounded-xl flex flex-col gap-5">
            <div class="flex mb-5 flex-col items-center">
                <h1 class="text-2xl font-medium">Log in</h1>
                <p class="text-black/60">Use your member account</p>
            </div>
            <form @submit.prevent="handleLogin" class="flex items-start flex-col gap-5">
                <div v-if="errorMessage" class="flex text-sm items-center py-2.5 px-3 justify-between w-full rounded-md bg-red-200 text-red-700">
                    <div class="flex items-center gap-2">
                        <Info class="size-5"/>
                        {{ errorMessage }}
                    </div>
                    <X @click="closeMessage" class="size-5 cursor-pointer"/>
                </div>
                <div class="flex items-start gap-2 flex-col w-full">
                    <label for="" class="font-medium text-sm">Email</label>
                    <input type="email" name="" id="" v-model="data.email"
                        class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100"
                        placeholder="Enter your email">
                </div>
                <div class="flex items-start gap-2 flex-col w-full">
                    <label for="" class="font-medium text-sm">Password</label>
                    <input :type="show ? 'text' : 'password'" name="" id="" v-model="data.password"
                        class="focus:outline-0 text-sm border w-full rounded-md border-gray-200 py-2 px-3 focus:border-gray-400 focus:ring-3 ring-gray-300 transition duration-100"
                        placeholder="Enter your password">
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <input @click="toggleShow" type="checkbox" name="" id="toggleShow">
                    <label for="toggleShow">Show password</label>
                </div>
                <button type="submit" :class="loading ? 'bg-blue-800' : 'bg-blue-700'"
                    class="w-full flex justify-center items-center hover:bg-blue-800 text-white font-medium py-2 rounded-md text-sm">
                    <div v-if="loading" class="flex items-center gap-2">
                        <Loader2 class="animate-spin size-5"/>
                        Logging in...
                    </div>
                    <div v-else class="flex items-center gap-2">
                        Log in 
                    </div>
                </button>
                <div class="flex justify-center text-sm text-black/60 w-full">
                    <span>don't have an account? <router-link to="/register" class="hover:underline text-black">Register</router-link></span>
                </div>
            </form>
        </div>
    </div>
</template>