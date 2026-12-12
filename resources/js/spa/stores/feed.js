import { defineStore } from 'pinia';
import { ref } from 'vue';
import api from '../lib/api';

export const useFeedStore = defineStore('feed', () => {
    const posts = ref([]);
    const loading = ref(false);
    const page = ref(0);
    const last = ref(1);

    async function load(reset = false) {
        loading.value = true;
        try {
            const { data } = await api.get('/api/feed', {
                params: { page: reset ? 1 : page.value + 1 }
            });

            const old = reset ? [] : posts.value;

            posts.value = [
                ...old,
                ...data.data.filter((p) => !old.some((o) => o.id === p.id))
            ];

            page.value = data.current_page;
            last.value = data.last_page;
        } finally {
            loading.value = false;
        }
    }

    function prepend(post) {
        if (!posts.value.some((p) => p.id === post.id)) {
            posts.value.unshift(post);
        }
    }

    async function create(body, file) {
        const data = new FormData();
        data.append('body', body);

        if (file) data.append('image', file);

        const res = await api.post('/api/posts', data);
        prepend(res.data);

        return res.data;
    }

    return { posts, loading, page, last, load, prepend, create };
});
