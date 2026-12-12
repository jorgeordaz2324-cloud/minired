<script setup>
import { onMounted, onUnmounted } from 'vue';
import { storeToRefs } from 'pinia';
import echo from '../lib/echo';
import { useFeedStore } from '../stores/feed';
import PostCard from '../components/PostCard.vue';
import NewPostForm from '../components/NewPostForm.vue';
import RealtimeIndicator from '../components/RealtimeIndicator.vue';

const feed = useFeedStore();
const { posts, loading, page, last } = storeToRefs(feed);

onMounted(() => {
    feed.load(true);

    echo?.channel('feed')
        .listen('.PostCreated', (e) => feed.prepend(e.post));
});

onUnmounted(() => echo?.leave('feed'));

const quitar = (id) => {
    posts.value = posts.value.filter((p) => p.id !== id);
};
</script>

<template>
    <div class="mb-2 text-right">
        <RealtimeIndicator />
    </div>

    <NewPostForm />

    <p v-if="loading && !posts.length" class="text-gray-500">
        Cargando…
    </p>

    <PostCard v-for="p in posts" :key="p.id"
        :post="p" @deleted="quitar" />

    <p v-if="page && !loading && !posts.length"
        class="text-gray-500">
        Todavía no hay publicaciones.
    </p>

    <button v-if="page < last" :disabled="loading"
        class="rounded bg-blue-600 px-4 py-1 text-white disabled:opacity-50"
        @click="feed.load()">
        Ver más
    </button>
</template>
