<script setup>
import { ref, computed } from 'vue';
import { errorDe } from '../lib/api';
import { useFeedStore } from '../stores/feed';

const feed = useFeedStore();
const body = ref('');
const file = ref(null);
const input = ref(null);
const error = ref('');
const sending = ref(false);

const remaining = computed(() => 500 - body.value.length);
const canSend = computed(() => body.value.trim().length > 0 && !sending.value);

async function publicar() {
    sending.value = true;

    try {
        await feed.create(body.value, file.value);
        body.value = '';
        error.value = '';
        file.value = null;
        input.value.value = '';
    } catch (e) {
        error.value = errorDe(e);
    } finally {
        sending.value = false;
    }
}
</script>

<template>
    <form class="mb-4 rounded-lg border border-gray-200 bg-white p-4"
        @submit.prevent="publicar">

        <textarea v-model="body" maxlength="500"
            placeholder="¿Qué está pasando?"
            class="w-full rounded border border-gray-300 p-2">
        </textarea>

        <input ref="input" type="file"
            accept="image/png,image/jpeg"
            class="my-2 block text-sm"
            @change="file = $event.target.files[0]">

        <div class="flex items-center justify-between">
            <span class="text-sm text-gray-500">
                {{ remaining }} caracteres
            </span>

            <button :disabled="!canSend"
                class="rounded bg-blue-600 px-4 py-1 text-white disabled:opacity-50">
                Publicar
            </button>
        </div>

        <p v-if="error" class="mt-2 text-sm text-red-600">
            {{ error }}
        </p>
    </form>
</template>
