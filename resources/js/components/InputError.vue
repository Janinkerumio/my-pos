<script setup>
defineProps({ message: { type: String, default: '' } });
</script>

<template>
    <p v-if="message" class="text-sm font-medium text-destructive" role="alert">{{ message }}</p>
</template>
