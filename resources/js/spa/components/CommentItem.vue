<script setup>
defineProps({ comment: Object, mine: Boolean });
defineEmits(['remove']);
</script>

<template>
  <li class="flex items-center justify-between gap-2 text-sm">
    <span>
      <RouterLink :to="`/users/${comment.author.id}`" class="font-semibold">{{ comment.author.name }}</RouterLink>
      {{ comment.body }}
    </span>
    <button v-if="mine" class="text-blue-600" @click="$emit('remove', comment.id)">Borrar</button>
  </li>
</template>
