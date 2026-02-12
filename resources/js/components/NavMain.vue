<script setup lang="ts">
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { usePage } from '@inertiajs/vue3';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { toUrl } from '@/lib/utils';

defineProps<{
    items: NavItem[];
}>();

const page = usePage();
const { isCurrentUrl } = useCurrentUrl();

const checkIsActive = (href: NonNullable<NavItem['href']>) => {
    const currentPath = page.url;
    const urlString = toUrl(href);
    
    // Special handling for dashboard/home
    if (urlString === '/dashboard' || urlString === '/') {
        return currentPath === '/' || currentPath === '/dashboard';
    }
    
    // For settings, match any /settings/* path
    if (urlString === '/settings/profile') {
        return currentPath.startsWith('/settings');
    }
    
    // For other routes, use prefix matching to highlight parent routes
    // when on child routes (e.g., /goals/1 should highlight Goals nav item)
    if (urlString === '/goals' || urlString === '/routines' || urlString === '/workouts') {
        return currentPath.startsWith(urlString);
    }
    
    return isCurrentUrl(href);
};
</script>

<template>
    <SidebarGroup class="px-2 py-0">
        <SidebarGroupLabel>Platform</SidebarGroupLabel>
        <SidebarMenu>
            <SidebarMenuItem v-for="item in items" :key="item.title">
                <SidebarMenuButton
                    as-child
                    :is-active="checkIsActive(item.href)"
                    :tooltip="item.title"
                >
                    <Link :href="item.href">
                        <component :is="item.icon" />
                        <span>{{ item.title }}</span>
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
