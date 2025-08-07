<script setup >
import { ref } from 'vue';
import { Toaster } from '@/components/ui/sonner'
import 'vue-sonner/style.css'
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';

defineProps({
    breadcrumbs: Array,
})
</script>

<template>
    <Toaster theme="system" />
    <AppShell variant="sidebar">
        <AppSidebar />
        
        <AppContent variant="sidebar">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <slot />
        </AppContent>
    </AppShell>
</template>
