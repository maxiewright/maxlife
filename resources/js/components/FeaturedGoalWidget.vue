<script setup lang="ts">
import { computed } from 'vue';
import { Trophy, Target, GraduationCap } from 'lucide-vue-next';
import { Link } from '@inertiajs/vue3';
import { show } from '@/routes/goals';

const props = withDefaults(defineProps<{
    goal?: {
        id: number;
        title: string;
        progress_percentage: number;
        next_milestone?: {
            title: string;
            date_start?: string;
            date_end?: string;
        } | null;
    } | null;
}>(), {
    goal: null,
    next_milestone: null,
});

const formatDateRange = (dateStart?: string, dateEnd?: string) => {
    if (!dateStart && !dateEnd) return '';
    if (!dateStart) return dateEnd;
    if (!dateEnd) return dateStart;
    
    const start = new Date(dateStart);
    const end = new Date(dateEnd);
    const startMonth = start.toLocaleDateString('en-US', { month: 'short' });
    const endMonth = end.toLocaleDateString('en-US', { month: 'short' });
    const startDay = start.getDate();
    const endDay = end.getDate();
    
    if (startMonth === endMonth) {
        return `${startMonth} ${startDay}-${endDay}`;
    }
    return `${startMonth} ${startDay} - ${endMonth} ${endDay}`;
};
</script>

<template>
    <Link 
        v-if="goal" 
        :href="show(goal.id).url"
        class="block bg-gradient-to-br from-indigo-900/40 via-purple-900/40 to-indigo-800/40 border border-indigo-800/30 rounded-2xl p-4 sm:p-5 mb-4 hover:border-indigo-700/50 transition-all group touch-manipulation active:scale-[0.98]"
    >
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-2">
                <Target class="h-5 w-5 text-indigo-400" />
                <span class="text-xs font-semibold text-indigo-400 uppercase tracking-wide">Featured Goal</span>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-indigo-400">{{ goal.progress_percentage }}%</div>
            </div>
        </div>
        
        <div class="flex items-start gap-3 mb-4">
            <div class="p-2 bg-indigo-500/20 rounded-lg">
                <GraduationCap class="h-6 w-6 text-indigo-400" />
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-bold text-foreground mb-1 group-hover:text-indigo-300 transition-colors">
                    {{ goal.title }}
                </h3>
                <div v-if="goal.next_milestone" class="text-sm text-muted-foreground">
                    <span class="font-medium">Next: </span>
                    <span>{{ goal.next_milestone.title }}</span>
                    <span v-if="goal.next_milestone.date_start || goal.next_milestone.date_end" class="text-xs ml-1">
                        ({{ formatDateRange(goal.next_milestone.date_start, goal.next_milestone.date_end) }})
                    </span>
                </div>
            </div>
        </div>
        
        <div class="space-y-2">
            <div class="flex justify-between text-xs text-muted-foreground">
                <span>Progress</span>
            </div>
            <div class="h-3 w-full rounded-full bg-black/30 overflow-hidden">
                <div 
                    class="h-full bg-gradient-to-r from-indigo-500 to-purple-500 transition-all duration-500 rounded-full"
                    :style="{ width: goal.progress_percentage + '%' }"
                />
            </div>
        </div>
    </Link>
</template>
