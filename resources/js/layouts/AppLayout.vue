<script setup>
import { ref } from 'vue';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';

defineProps({
    breadcrumbs: Array,
})
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <slot />
    </AppLayout>
</template>
