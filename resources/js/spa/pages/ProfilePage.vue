<script setup>
import { ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import api, { errorDe } from '../lib/api';
import { useAuthStore } from '../stores/auth';
import UserAvatar from '../components/UserAvatar.vue';
import PostCard from '../components/PostCard.vue';

const route = useRoute();
const auth = useAuthStore();
const data = ref(null);
const error = ref('');

async function cargar(page = 1) {
  try {
    data.value = (await api.get(`/api/users/${route.params.id}`, { params: { page } })).data;
  } catch (e) {
    error.value = errorDe(e);
  }
}

async function seguir() {
  data.value = (await api({
    method: data.value.is_following ? 'delete' : 'post',
    url: `/api/users/${route.params.id}/follow`,
  })).data;
}

watch(() => route.params.id, () => cargar(), { immediate: true });
</script>

<template>
  <p v-if="error" class="text-red-600">{{ error }}</p>
  <template v-if="data">
    <section class="mb-4 rounded-lg border border-gray-200 bg-white p-4">
      <div class="flex items-center gap-3">
        <UserAvatar :name="data.user.name" :src="data.user.avatar_url" :size="56" />
        <h2 class="text-xl font-bold">{{ data.user.name }}</h2>
      </div>
      <p class="my-2">{{ data.user.bio }}</p>
      <p class="text-sm text-gray-500">Seguidores: {{ data.followers }}. Siguiendo: {{ data.following }}.</p>
      <button v-if="data.user.id !== auth.user.id" class="mt-2 rounded bg-blue-600 px-4 py-1 text-white" @click="seguir">
        {{ data.is_following ? 'Dejar de seguir' : 'Seguir' }}
      </button>
    </section>
    <PostCard v-for="p in data.posts.data" :key="p.id" :post="p" @deleted="cargar()" />
    <div class="flex gap-2">
      <button v-if="data.posts.current_page > 1" class="rounded border border-blue-600 px-3 py-1 text-blue-600"
        @click="cargar(data.posts.current_page - 1)">Anteriores</button>
      <button v-if="data.posts.current_page < data.posts.last_page" class="rounded bg-blue-600 px-3 py-1 text-white"
        @click="cargar(data.posts.current_page + 1)">Siguientes</button>
    </div>
  </template>
</template>
