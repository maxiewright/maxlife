<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Home, Target, ListChecks, Dumbbell, Settings } from 'lucide-vue-next';
import { dashboard } from '@/routes';
import { index as goalsIndex } from '@/routes/goals';
import { index as routinesIndex } from '@/routes/routines';
import { index as workoutsIndex } from '@/routes/workouts';
import { edit as profileEdit } from '@/routes/profile';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';

const page = usePage();
const { isCurrentUrl } = useCurrentUrl();

const navItems = [
    {
        name: 'Home',
        href: dashboard(),
        icon: Home,
        matchPrefix: false,
    },
    {
        name: 'Goals',
        href: goalsIndex(),
        icon: Target,
        matchPrefix: true,
    },
    {
        name: 'Routines',
        href: routinesIndex(),
        icon: ListChecks,
        matchPrefix: true,
    },
    {
        name: 'Workouts',
        href: workoutsIndex(),
        icon: Dumbbell,
        matchPrefix: true,
    },
    {
        name: 'Settings',
        href: profileEdit(),
        icon: Settings,
        matchPrefix: true,
    },
];

const isActive = (href: string | { url: string; method: string }, matchPrefix: boolean = false) => {
    const currentPath = page.url;
    const urlString = toUrl(href);
    
    // Special handling for dashboard/home
    if (urlString === '/dashboard' || urlString === '/') {
        return currentPath === '/' || currentPath === '/dashboard';
    }
    
    // For settings, match any /settings/* path
    if (urlString === '/settings/profile' && matchPrefix) {
        return currentPath.startsWith('/settings');
    }
    
    // Use prefix matching if specified, otherwise exact match
    if (matchPrefix) {
        return currentPath.startsWith(urlString);
    }
    
    return isCurrentUrl(href);
};
</script>

<template>
    <nav 
        class="fixed bottom-0 left-0 right-0 z-50 bg-background/95 backdrop-blur-sm border-t border-border md:hidden safe-area-inset-bottom"
        role="navigation"
        aria-label="Main navigation"
    >
        <div class="flex items-center justify-around px-1 py-1">
            <Link
                v-for="item in navItems"
                :key="item.name"
                :href="item.href"
                class="flex flex-col items-center justify-center gap-1 px-2 py-2 rounded-lg transition-all min-w-[64px] min-h-[64px] touch-manipulation active:scale-95 focus-ring"
                :class="[
                    isActive(item.href, item.matchPrefix)
                        ? 'text-primary bg-primary/10'
                        : 'text-muted-foreground active:text-foreground active:bg-accent'
                ]"
                :aria-label="item.name"
                :aria-current="isActive(item.href, item.matchPrefix) ? 'page' : undefined"
            >
                <component 
                    :is="item.icon" 
                    class="h-6 w-6 shrink-0 transition-transform duration-200"
                    :class="isActive(item.href, item.matchPrefix) ? 'scale-110' : 'scale-100'"
                    :stroke-width="isActive(item.href, item.matchPrefix) ? 2.5 : 2"
                    aria-hidden="true"
                />
                <span class="text-xs font-medium leading-tight">{{ item.name }}</span>
            </Link>
        </div>
    </nav>
</template>

<style scoped>
.safe-area-inset-bottom {
    padding-bottom: max(0.5rem, env(safe-area-inset-bottom));
}
</style>
