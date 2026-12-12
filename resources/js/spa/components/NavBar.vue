<script setup>
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
</script>

<template>
  <nav class="flex items-center justify-between border-b border-gray-200 bg-white px-5 py-3">
    <RouterLink to="/" class="text-xl font-bold">Mini<span class="text-rose-500">Red</span></RouterLink>
    <div v-if="auth.isLoggedIn" class="flex items-center gap-3 text-sm">
      <RouterLink :to="`/users/${auth.user.id}`" class="flex items-center gap-2 text-blue-600">
        <span class="grid h-8 w-8 place-items-center rounded-full bg-gray-200 text-xs font-bold text-gray-700">{{ auth.initials }}</span>
        Mi perfil
      </RouterLink>
      <button class="rounded border border-blue-600 px-3 py-1 text-blue-600" @click="auth.logout">Salir</button>
    </div>
  </nav>
</template>
