<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { FileText, Check, Droplet, ClipboardList } from 'lucide-vue-next';
import { index as routinesIndex } from '@/routes/routines';
import { index as habitsIndex } from '@/routes/habits';
import { index as tasksIndex } from '@/routes/tasks';

const props = defineProps<{
    routines: {
        completed: number;
        total: number;
    };
    habits: {
        completed: number;
        total: number;
    };
    water: {
        total_ml: number;
        target_ml: number;
    };
    tasks: {
        pending: number;
        completed_today: number;
    };
}>();

const routinePercentage = computed(() => {
    if (props.routines.total === 0) return 0;
    return Math.round((props.routines.completed / props.routines.total) * 100);
});

const habitPercentage = computed(() => {
    if (props.habits.total === 0) return 0;
    return Math.round((props.habits.completed / props.habits.total) * 100);
});

const waterPercentage = computed(() => {
    const glasses = Math.ceil(props.water.target_ml / 250); // Assuming 250ml per glass
    const completedGlasses = Math.floor(props.water.total_ml / 250);
    if (glasses === 0) return 0;
    return Math.round((completedGlasses / glasses) * 100);
});

const waterGlasses = computed(() => {
    const glasses = Math.ceil(props.water.target_ml / 250);
    const completedGlasses = Math.floor(props.water.total_ml / 250);
    return { completed: completedGlasses, total: glasses };
});
</script>

<template>
    <div class="mb-4">
        <h3 class="text-lg font-bold text-foreground mb-4">Today's Focus</h3>
        
        <div class="grid grid-cols-2 gap-3 sm:gap-4">
            <!-- Routines Card -->
            <Link :href="routinesIndex.url()" class="bg-card border border-border rounded-2xl p-4 sm:p-5 hover:border-primary/30 hover:shadow-lg transition-all group touch-manipulation active:scale-[0.98] min-h-[120px]">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-red-500/10 rounded-xl ring-1 ring-red-500/20">
                        <FileText class="w-6 h-6 text-red-500" />
                    </div>
                </div>
                <div class="mb-3">
                    <div class="text-3xl font-bold text-green-500 mb-1">{{ routines.completed }}/{{ routines.total }}</div>
                    <div class="h-2 w-full rounded-full bg-secondary overflow-hidden">
                        <div 
                            class="h-full bg-green-500 transition-all duration-500 rounded-full"
                            :style="{ width: routinePercentage + '%' }"
                        />
                    </div>
                </div>
                <p class="text-sm font-semibold text-foreground group-hover:text-primary transition-colors">Routines</p>
            </Link>

            <!-- Habits Card -->
            <Link :href="habitsIndex.url()" class="bg-card border border-border rounded-2xl p-4 sm:p-5 hover:border-primary/30 hover:shadow-lg transition-all group touch-manipulation active:scale-[0.98] min-h-[120px]">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-green-500/10 rounded-xl ring-1 ring-green-500/20">
                        <Check class="w-6 h-6 text-green-500" />
                    </div>
                </div>
                <div class="mb-3">
                    <div class="text-3xl font-bold text-purple-500 mb-1">{{ habits.completed }}/{{ habits.total }}</div>
                    <div class="h-2 w-full rounded-full bg-secondary overflow-hidden">
                        <div 
                            class="h-full bg-purple-500 transition-all duration-500 rounded-full"
                            :style="{ width: habitPercentage + '%' }"
                        />
                    </div>
                </div>
                <p class="text-sm font-semibold text-foreground group-hover:text-primary transition-colors">Habits</p>
            </Link>

            <!-- Tasks Due Card -->
            <Link :href="tasksIndex.url()" class="bg-card border border-border rounded-2xl p-4 sm:p-5 hover:border-primary/30 hover:shadow-lg transition-all group touch-manipulation active:scale-[0.98] min-h-[120px]">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-yellow-500/10 rounded-xl ring-1 ring-yellow-500/20">
                        <ClipboardList class="w-6 h-6 text-yellow-500" />
                    </div>
                </div>
                <div class="mb-3">
                    <div class="text-3xl font-bold text-yellow-500 mb-1">{{ tasks.pending }}</div>
                    <p v-if="tasks.pending > 0" class="text-xs text-muted-foreground mt-1">1 urgent</p>
                    <p v-else class="text-xs text-green-500 mt-1 font-medium">All done!</p>
                </div>
                <p class="text-sm font-semibold text-foreground group-hover:text-primary transition-colors">Tasks Due</p>
            </Link>

            <!-- Water Card -->
            <div class="bg-card border border-border rounded-2xl p-4 sm:p-5 min-h-[120px]">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-500/10 rounded-xl ring-1 ring-blue-500/20">
                        <Droplet class="w-6 h-6 text-blue-500" />
                    </div>
                </div>
                <div class="mb-3">
                    <div class="text-3xl font-bold text-blue-500 mb-1">{{ waterGlasses.completed }}/{{ waterGlasses.total }}</div>
                    <div class="h-2 w-full rounded-full bg-secondary overflow-hidden">
                        <div 
                            class="h-full bg-blue-500 transition-all duration-500 rounded-full"
                            :style="{ width: waterPercentage + '%' }"
                        />
                    </div>
                </div>
                <p class="text-sm font-semibold text-foreground">Water</p>
            </div>
        </div>
    </div>
</template>
