<script setup>
import { ref } from 'vue';
import CommentItem from './CommentItem.vue';

defineProps({ comments: Array, userId: Number });
const emit = defineEmits(['add', 'remove']);
const body = ref('');

function enviar() {
  emit('add', body.value, () => (body.value = ''));
}
</script>

<template>
  <div class="mt-3 border-t border-gray-200 pt-3">
    <p v-if="!comments.length" class="text-sm text-gray-500">Sé la primera persona en comentar.</p>
    <ul v-else class="space-y-2">
      <CommentItem v-for="c in comments" :key="c.id" :comment="c" :mine="c.author.id === userId" @remove="emit('remove', $event)" />
    </ul>
    <form class="mt-3 flex gap-2" @submit.prevent="enviar">
      <input v-model="body" maxlength="300" required placeholder="Escribe un comentario"
        class="flex-1 rounded border border-gray-300 px-2 py-1 text-sm">
      <button class="rounded bg-blue-600 px-3 py-1 text-sm text-white">Comentar</button>
    </form>
  </div>
</template>
