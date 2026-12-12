<script setup>
import { ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api, { errorDe } from '../lib/api';
import PostCard from '../components/PostCard.vue';

const route = useRoute();
const router = useRouter();

const post = ref(null);
const error = ref('');

async function cargar(id) {
    post.value = null;
    error.value = '';

    try {
        post.value = (await api.get(`/api/posts/${id}`)).data;
    } catch (e) {
        error.value = errorDe(e);
    }
}

watch(() => route.params.id, cargar, { immediate: true });
</script>

<template>
    <PostCard v-if="post" :post="post"
        @deleted="router.push('/')" />

    <p v-else>
        {{ error || 'Cargando…' }}
    </p>
</template>
