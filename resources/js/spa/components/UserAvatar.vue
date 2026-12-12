<script setup>
defineProps({
  name: { type: String, default: '?' },
  src: { type: String, default: null },
  size: { type: Number, default: 40 },
});
</script>

<template>
  <img v-if="src" :src="src" :alt="name" class="rounded-full object-cover"
    :style="{ width: size + 'px', height: size + 'px' }">
  <span v-else class="grid place-items-center rounded-full bg-gray-300 font-bold uppercase"
    :style="{ width: size + 'px', height: size + 'px' }">{{ name[0] }}</span>
</template>
