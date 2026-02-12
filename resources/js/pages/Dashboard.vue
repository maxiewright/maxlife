<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage, useForm } from '@inertiajs/vue3';
import GamificationProfileCard from '@/components/GamificationProfileCard.vue';
import FeaturedGoalWidget from '@/components/FeaturedGoalWidget.vue';
import TodaysFocusWidget from '@/components/TodaysFocusWidget.vue';
import QuickActionsWidget from '@/components/QuickActionsWidget.vue';
import AIChat from '@/components/AIChat.vue';
import { computed } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const props = withDefaults(defineProps<{
    stats: any;
    gamification: {
        level: number;
        current_xp: number;
        total_xp: number;
        next_level_xp: number;
    };
    water: {
        total_ml: number;
        target_ml: number;
    };
    habits: {
        completed: number;
        total: number;
    };
    tasks: {
        pending: number;
        completed_today: number;
    };
    routines: {
        completed: number;
        total: number;
    };
    dailyQuote?: {
        quote: string;
        author: string;
        category: string;
    } | null;
    featuredGoal?: {
        id: number;
        title: string;
        progress_percentage: number;
    } | null;
    aiMessages?: Array<{ role: string; content: string }>;
}>(), {
    dailyQuote: null,
    featuredGoal: null,
    aiMessages: () => [],
});
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <!-- Gamification Profile Card -->
            <GamificationProfileCard />

            <!-- Featured Goal Widget -->
            <FeaturedGoalWidget :goal="featuredGoal" />

            <!-- Today's Focus Widget -->
            <TodaysFocusWidget 
                :routines="routines"
                :habits="habits"
                :water="water"
                :tasks="tasks"
            />

            <!-- Quick Actions Widget -->
            <QuickActionsWidget />

            <!-- Daily Motivation Quote (moved to bottom) -->
            <div v-if="dailyQuote" class="text-center py-4 px-4 bg-muted/30 rounded-2xl border border-border/50 mt-auto">
                <p class="text-sm italic text-muted-foreground">"{{ dailyQuote.quote }}"</p>
                <p class="text-xs text-muted-foreground/70 mt-2">— {{ dailyQuote.author }}</p>
            </div>

            <!-- AI Chat Floating Widget -->
            <AIChat :messages="aiMessages" />
        </div>
    </AppLayout>
</template>
