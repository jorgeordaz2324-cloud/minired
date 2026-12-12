<script setup>
defineProps({ user: { type: Object, required: true } });
</script>

<template>
  <img v-if="user.avatar" :src="user.avatar" :alt="user.name" class="h-10 w-10 rounded-full object-cover">
  <span v-else class="grid h-10 w-10 place-items-center rounded-full bg-gray-300 font-bold uppercase">{{ user.name[0] }}</span>
</template>
