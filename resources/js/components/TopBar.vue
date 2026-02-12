<script setup lang="ts">
import StreakBadge from '@/components/StreakBadge.vue';
import { usePage, Link } from '@inertiajs/vue3';
import { Settings, Hand } from 'lucide-vue-next';
import { computed } from 'vue';
import { edit as profileEdit } from '@/routes/profile';

const page = usePage();
const user = computed(() => page.props.auth.user as any);
const stats = computed(() => (page.props as any).stats);

const xpPercentage = computed(() => {
    if (!stats.value) return 0;
    const gamification = (page.props as any).gamification;
    if (!gamification || gamification.next_level_xp === 0) return 100;
    return Math.min(100, (gamification.current_xp / gamification.next_level_xp) * 100);
});

const level = computed(() => {
    const gamification = (page.props as any).gamification;
    return gamification?.level ?? 1;
});

const totalXp = computed(() => {
    const gamification = (page.props as any).gamification;
    return gamification?.total_xp ?? 0;
});

const streakDays = computed(() => {
    return stats.value?.current_streak ?? 0;
});
</script>

<template>
    <header 
        class="fixed top-0 left-0 right-0 z-50 bg-background/95 backdrop-blur-sm border-b border-border md:hidden safe-area-inset-top"
        role="banner"
    >
        <div class="px-4 py-3">
            <!-- User Info Row -->
            <div class="flex items-center justify-between mb-3 gap-2">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
                    <div 
                        class="h-10 w-10 sm:h-12 sm:w-12 shrink-0 rounded-full bg-gradient-to-br from-primary to-purple-600 flex items-center justify-center text-white font-bold text-sm sm:text-base transition-transform hover:scale-105"
                        role="img"
                        :aria-label="`${user?.name}'s avatar`"
                    >
                        {{ user?.name?.charAt(0).toUpperCase() }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-xs sm:text-sm font-medium flex items-center gap-1 truncate">
                            <Hand class="h-3 w-3 sm:h-4 sm:w-4 shrink-0" aria-hidden="true" />
                            <span class="truncate">
                                Good {{ new Date().getHours() < 12 ? 'morning' : new Date().getHours() < 18 ? 'afternoon' : 'evening' }}, {{ user?.name?.split(' ')[0] }}!
                            </span>
                        </div>
                        <div class="text-xs text-muted-foreground truncate" aria-label="Level and XP">
                            Level {{ level }} Warrior • {{ totalXp.toLocaleString() }} XP
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                    <StreakBadge :streak="streakDays" size="sm" />
                    <Link 
                        :href="profileEdit.url()" 
                        class="min-w-[44px] min-h-[44px] flex items-center justify-center p-2 hover:bg-accent active:bg-accent/80 rounded-lg transition-colors touch-manipulation focus-ring"
                        aria-label="Open settings"
                    >
                        <Settings class="h-5 w-5 text-muted-foreground" aria-hidden="true" />
                    </Link>
                </div>
            </div>

            <!-- XP Progress Bar -->
            <div class="space-y-1" role="progressbar" :aria-valuenow="Math.round(xpPercentage)" aria-valuemin="0" aria-valuemax="100" :aria-label="`XP Progress: ${Math.round(xpPercentage)}%`">
                <div class="flex justify-between text-xs text-muted-foreground">
                    <span>XP</span>
                    <span class="font-semibold text-amber-400">{{ Math.round(xpPercentage) }}%</span>
                </div>
                <div class="h-2 w-full rounded-full bg-secondary overflow-hidden">
                    <div 
                        class="h-full bg-gradient-to-r from-amber-500 to-orange-500 transition-all duration-500 rounded-full"
                        :style="{ width: xpPercentage + '%' }"
                    />
                </div>
            </div>
        </div>
    </header>
</template>

<style scoped>
.safe-area-inset-top {
    padding-top: env(safe-area-inset-top);
}
</style>
