<script setup>
import { ref } from 'vue';
import echo from '../lib/echo';

const on = ref(false);
echo?.connector.pusher.connection.bind('state_change', ({ current }) => (on.value = current === 'connected'));
</script>

<template>
  <span class="text-xs" :class="on ? 'text-green-600' : 'text-gray-400'">
    ● {{ on ? 'En vivo' : 'Sin tiempo real' }}
  </span>
</template>
