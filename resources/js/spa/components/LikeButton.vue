<script setup>
defineProps({
  liked: { type: Boolean, default: false },
  count: { type: Number, default: 0 },
});
const emit = defineEmits(['toggle']);
</script>

<template>
  <button type="button" class="rounded border px-3 py-1 text-sm"
    :class="liked ? 'border-rose-500 bg-rose-500 text-white' : 'border-gray-300 bg-white'"
    @click="emit('toggle')">
    <span>{{ liked ? '♥' : '♡' }}</span> <span>{{ count }}</span>
  </button>
</template>
