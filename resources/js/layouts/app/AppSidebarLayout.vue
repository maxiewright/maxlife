<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import TopBar from '@/components/TopBar.vue';
import BottomNav from '@/components/BottomNav.vue';
import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <!-- Skip to main content link for accessibility -->
    <a href="#main-content" class="skip-link">
        Skip to main content
    </a>

    <!-- Mobile Layout: TopBar + BottomNav -->
    <div class="md:hidden">
        <TopBar />
        <main id="main-content" class="pt-[calc(120px+env(safe-area-inset-top))] pb-[calc(80px+env(safe-area-inset-bottom))] min-h-screen">
            <slot />
        </main>
        <BottomNav />
    </div>

    <!-- Desktop Layout: Sidebar -->
    <AppShell variant="sidebar" class="hidden md:flex">
        <AppSidebar />
        <AppContent variant="sidebar" class="overflow-x-hidden">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <main id="main-content">
                <slot />
            </main>
        </AppContent>
    </AppShell>
</template>
