<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Calendar, CheckCircle2 } from 'lucide-vue-next';
import { Badge } from '@/components/ui/badge';
import { show } from '@/routes/goals';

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

const props = defineProps<{
    goal: Goal;
}>();

const statusLabel = computed(() => {
    return props.goal.status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
});
</script>

<template>
    <Link 
        :href="show.url(goal.id)" 
        class="group block overflow-hidden rounded-2xl bg-card border border-border shadow-sm transition-all duration-300 hover:shadow-md hover:border-primary/50 touch-manipulation active:scale-[0.98] focus-ring"
        :aria-label="`View goal: ${goal.title}`"
    >
        <!-- Progress Bar -->
        <div class="relative h-2 bg-secondary/50">
            <div 
                class="absolute left-0 top-0 h-full rounded-r-full transition-all duration-1000 ease-out bg-gradient-to-r from-indigo-500 to-purple-500"
                :style="{ width: `${Math.min(100, Math.max(0, goal.progress_percentage))}%` }"
                role="progressbar"
                :aria-valuenow="goal.progress_percentage"
                aria-valuemin="0"
                aria-valuemax="100"
                :aria-label="`${goal.progress_percentage}% complete`"
            ></div>
        </div>
        
        <div class="p-4 sm:p-5">
            <!-- Header Section -->
            <div class="flex items-start justify-between gap-3 mb-3">
                <div class="flex items-start gap-3 flex-1 min-w-0">
                    <div 
                        v-if="goal.icon" 
                        class="flex h-10 w-10 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-500/10 text-xl sm:text-2xl ring-1 ring-indigo-500/20 transition-transform group-hover:scale-105"
                        aria-hidden="true"
                    >
                        {{ goal.icon }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-base sm:text-lg font-semibold text-foreground group-hover:text-primary transition-colors line-clamp-2 mb-1">
                            {{ goal.title }}
                        </h3>
                        <p class="text-xs sm:text-sm text-muted-foreground line-clamp-2">
                            {{ goal.description || 'No description' }}
                        </p>
                    </div>
                </div>

                <Badge 
                    :variant="goal.status === 'completed' ? 'default' : goal.status === 'in_progress' ? 'secondary' : 'outline'"
                    class="shrink-0 text-xs"
                >
                    {{ statusLabel }}
                </Badge>
            </div>

            <!-- Footer Section -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-0 border-t border-border pt-3 text-xs text-muted-foreground">
                <div class="flex items-center gap-1.5">
                    <Calendar class="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                    <span class="truncate">{{ goal.target_date }}</span>
                </div>
                
                <div class="flex items-center gap-1.5">
                    <CheckCircle2 class="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                    <span class="whitespace-nowrap">{{ goal.completed_milestones_count }} / {{ goal.milestones_count }} steps</span>
                </div>
            </div>
        </div>
    </Link>
</template>
