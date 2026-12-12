<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import api, { errorDe } from '../lib/api';
import echo from '../lib/echo';
import { useAuthStore } from '../stores/auth';
import UserAvatar from './UserAvatar.vue';
import LikeButton from './LikeButton.vue';
import CommentList from './CommentList.vue';

const props = defineProps({
    post: { type: Object, required: true }
});

const emit = defineEmits(['like', 'deleted']);
const auth = useAuthStore();

const open = ref(false);
const error = ref('');

const url = `/api/posts/${props.post.id}`;
const canal = `posts.${props.post.id}`;

async function send(method, path, data, done) {
    try {
        const res = await api({ method, url: path, data });
        Object.assign(props.post, res.data);
        error.value = '';
        done?.();
    } catch (e) {
        error.value = errorDe(e);
    }
}

async function alternarLike() {
  await send(props.post.liked_by_me ? 'delete' : 'post', `${url}/like`);
  emit('like', props.post);
}

async function borrar() {
    try {
        await api.delete(url);
        emit('deleted', props.post.id);
    } catch (e) {
        error.value = errorDe(e);
    }
}

onMounted(() => {
    echo?.channel(canal)
        .listen('.CommentCreated', (e) => {
            if (props.post.comments.some((c) => c.id === e.comment.id)) {
                return;
            }

            props.post.comments.push(e.comment);
            props.post.comments_count = props.post.comments.length;
        })
        .listen('.LikeChanged', (e) => {
            props.post.likes_count = e.likes_count;
        });
});

onUnmounted(() => echo?.leave(canal));
</script>

<template>
    <article class="mb-4 rounded-lg border border-gray-200 bg-white p-4">
        <header class="flex items-center gap-3">
            <UserAvatar :name="post.author.name" :src="post.author.avatar_url" :size="42" />

            <RouterLink :to="`/users/${post.author.id}`"
                class="font-semibold">
                {{ post.author.name }}
            </RouterLink>

            <RouterLink :to="`/posts/${post.id}`"
                class="text-sm text-gray-500">
                {{ post.created_human }}
            </RouterLink>
        </header>

        <p class="my-3 whitespace-pre-wrap break-words">
            {{ post.body }}
        </p>

        <img v-if="post.image_url" :src="post.image_url"
            alt="Imagen de la publicación" class="rounded-lg">

        <footer class="mt-3 flex items-center gap-2">
            <LikeButton :liked="post.liked_by_me"
                :count="post.likes_count"
                @toggle="alternarLike" />

            <button class="rounded border border-gray-300 px-3 py-1 text-sm"
                @click="open = !open">
                Comentarios {{ post.comments_count }}
            </button>

            <button v-if="auth.user.id === post.author.id"
                class="text-sm text-blue-600" @click="borrar">
                Eliminar
            </button>
        </footer>

        <p v-if="error" class="mt-2 text-sm text-red-600">
            {{ error }}
        </p>

        <CommentList v-if="open" :comments="post.comments"
            :user-id="auth.user.id"
            @add="(body, ok) => send('post', `${url}/comments`, { body }, ok)"
            @remove="(id) => send('delete', `/api/comments/${id}`)" />
    </article>
</template>
