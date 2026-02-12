<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';

import NotificationToast from '@/Components/NotificationToast.vue';
import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <NotificationToast />
        <slot />
    </AppLayout>
</template>
