<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { useInitials } from '@/composables/useInitials';
import StreakBadge from '@/components/StreakBadge.vue';
import { Hand } from 'lucide-vue-next';

const page = usePage();
const user = computed(() => page.props.auth.user as any);
const stats = computed(() => (page.props as any).stats);
const { getInitials } = useInitials();

const gamification = computed(() => (page.props as any).gamification);

const level = computed(() => gamification.value?.level ?? 1);
const currentXp = computed(() => gamification.value?.current_xp ?? 0);
const nextLevelXp = computed(() => gamification.value?.next_level_xp ?? 0);
const totalXp = computed(() => gamification.value?.total_xp ?? 0);
const streakDays = computed(() => stats.value?.current_streak ?? 0);

const xpPercentage = computed(() => {
    if (!nextLevelXp.value || nextLevelXp.value === 0) return 100;
    return Math.min(100, Math.round((currentXp.value / nextLevelXp.value) * 100));
});

const levelUpPercentage = computed(() => {
    if (!nextLevelXp.value || nextLevelXp.value === 0) return 0;
    return Math.round((currentXp.value / nextLevelXp.value) * 100);
});

const greeting = computed(() => {
    const hour = new Date().getHours();
    if (hour < 12) return 'morning';
    if (hour < 18) return 'afternoon';
    return 'evening';
});

const userName = computed(() => user.value?.name?.split(' ')[0] ?? 'User');
const showAvatar = computed(() => user.value?.avatar && user.value?.avatar !== '');
</script>

<template>
    <div class="bg-gradient-to-br from-indigo-900/40 via-purple-900/40 to-indigo-800/40 border border-indigo-800/30 rounded-2xl p-4 sm:p-5 mb-4">
        <!-- Header Row -->
        <div class="flex items-center justify-between mb-4 gap-2">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
                <Avatar class="h-12 w-12 sm:h-14 sm:w-14 overflow-hidden rounded-full ring-2 ring-indigo-400/50 shrink-0">
                    <AvatarImage v-if="showAvatar" :src="user.avatar" :alt="user.name" />
                    <AvatarFallback class="bg-gradient-to-br from-primary to-purple-600 text-white font-bold text-base sm:text-lg">
                        {{ getInitials(user?.name) }}
                    </AvatarFallback>
                </Avatar>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1 text-xs sm:text-sm font-medium text-foreground truncate">
                        <Hand class="h-3 w-3 sm:h-4 sm:w-4 shrink-0" />
                        <span class="truncate">Good {{ greeting }}, {{ userName }}!</span>
                    </div>
                    <div class="text-xs text-muted-foreground mt-0.5 truncate">
                        Level {{ level }} Warrior • {{ totalXp.toLocaleString() }} XP
                    </div>
                </div>
            </div>
            <StreakBadge :streak="streakDays" size="md" class="shrink-0" />
        </div>

        <!-- XP Progress Section -->
        <div class="space-y-2">
            <div class="flex justify-between items-center text-xs">
                <span class="text-muted-foreground font-medium">XP</span>
                <span class="text-amber-400 font-semibold">{{ levelUpPercentage }}% to Level {{ level + 1 }}</span>
            </div>
            <div class="h-3 w-full rounded-full bg-black/30 overflow-hidden">
                <div 
                    class="h-full bg-gradient-to-r from-amber-500 to-orange-500 transition-all duration-500 rounded-full"
                    :style="{ width: xpPercentage + '%' }"
                />
            </div>
            <div class="flex justify-between text-xs text-muted-foreground">
                <span>{{ currentXp.toLocaleString() }} / {{ nextLevelXp.toLocaleString() }} XP</span>
            </div>
        </div>
    </div>
</template>
