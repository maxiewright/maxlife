<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import GoalCard from '@/components/Goals/GoalCard.vue';
import { Target } from 'lucide-vue-next';
import { create, index } from '@/routes/goals';

interface Goal {
    id: number;
    title: string;
    description: string;
    icon: string;
    color: string;
    progress_percentage: number;
    status: string;
    target_date: string;
    milestones_count: number;
    completed_milestones_count: number;
}

defineProps<{
    goals: {
        data: Goal[];
    };
}>();
</script>

<template>
    <Head title="Goals" />

    <AppLayout :breadcrumbs="[{ title: 'Goals', href: index.url() }]">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <!-- Page Header - Hidden on mobile since TopBar shows user info -->
            <div class="hidden md:flex items-center justify-between mb-2">
                <h1 class="text-2xl font-bold text-foreground">My Goals</h1>
                <Link 
                    :href="create.url()" 
                    class="rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-4 py-2 text-sm font-semibold text-white shadow-lg hover:from-indigo-500 hover:to-purple-500 focus-ring transition-all"
                    aria-label="Create new goal"
                >
                    + New Goal
                </Link>
            </div>
            
            <!-- Mobile Header -->
            <div class="flex md:hidden items-center justify-between mb-2">
                <h1 class="text-xl font-bold text-foreground">My Goals</h1>
                <Link 
                    :href="create.url()" 
                    class="rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-3 py-2 text-xs font-semibold text-white shadow-lg hover:from-indigo-500 hover:to-purple-500 focus-ring transition-all min-h-[44px] flex items-center"
                    aria-label="Create new goal"
                >
                    + New
                </Link>
            </div>
            
            <!-- Empty State -->
            <div v-if="goals.data.length === 0" class="flex flex-col items-center justify-center rounded-2xl bg-card border border-border p-8 sm:p-16 text-center animate-fade-in">
                <div class="mb-4 flex h-16 w-16 sm:h-20 sm:w-20 items-center justify-center rounded-full bg-indigo-500/10 ring-1 ring-indigo-500/20">
                    <Target class="h-8 w-8 sm:h-10 sm:w-10 text-indigo-500" aria-hidden="true" />
                </div>
                <h3 class="mb-2 text-base sm:text-lg font-semibold text-foreground">No goals yet</h3>
                <p class="mb-6 max-w-sm text-sm text-muted-foreground">Start your journey by setting your first big goal.</p>
                <Link 
                    :href="create.url()" 
                    class="rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg hover:from-indigo-500 hover:to-purple-500 focus-ring transition-all min-h-[44px] flex items-center"
                    aria-label="Create your first goal"
                >
                    Create Goal
                </Link>
            </div>

            <!-- Goals Grid -->
            <div v-else class="grid gap-3 sm:gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <GoalCard 
                    v-for="goal in goals.data" 
                    :key="goal.id" 
                    :goal="goal" 
                />
            </div>
        </div>
    </AppLayout>
</template>
