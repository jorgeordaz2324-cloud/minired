<script setup>
defineProps({ liked: Boolean, count: Number });
defineEmits(['toggle']);
</script>

<template>
  <button class="rounded border px-3 py-1 text-sm"
    :class="liked ? 'border-rose-500 bg-rose-500 text-white' : 'border-gray-300 bg-white'"
    @click="$emit('toggle')">
    <span>{{ liked ? '♥' : '♡' }}</span> <span>{{ count }}</span>
  </button>
</template>
