<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { ListChecks } from 'lucide-vue-next';
import { store, complete, index } from '@/routes/routines';

const props = defineProps<{
    routines: Array<{
        id: number;
        name: string;
        time_of_day: string;
        xp_value: number;
        completions: Array<{ id: number; completed_date: string }>;
    }>;
}>();

const form = useForm({
    name: '',
    time_of_day: 'morning',
    xp_value: 50,
});

const submit = () => {
    form.post(store.url(), {
        onSuccess: () => form.reset(),
    });
};

const handleCompleteRoutine = (routineId: number) => {
    const form = useForm({});
    form.post(complete.url(routineId), {
        preserveScroll: true,
    });
};

const isCompletedToday = (routine: any) => {
    return routine.completions && routine.completions.length > 0;
};

// Group routines by time of day
const groupedRoutines = computed(() => {
    const groups: Record<string, typeof props.routines> = {
        morning: [],
        afternoon: [],
        evening: [],
        anytime: [],
    };
    
    props.routines.forEach(routine => {
        if (groups[routine.time_of_day]) {
            groups[routine.time_of_day].push(routine);
        } else {
             // Fallback
             groups.anytime.push(routine);
        }
    });
    
    return groups;
});

const timeLabels: Record<string, string> = {
    morning: 'Morning',
    afternoon: 'Afternoon',
    evening: 'Evening',
    anytime: 'Anytime',
};

const order = ['morning', 'afternoon', 'evening', 'anytime'];
</script>

<template>
    <Head title="Routines" />

    <AppLayout :breadcrumbs="[{ title: 'Routines', href: index.url() }]">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <!-- Page Header -->
            <div class="hidden md:flex items-center justify-between mb-2">
                <h1 class="text-2xl font-bold text-foreground">My Routines</h1>
            </div>
            <div class="flex md:hidden items-center justify-between mb-2">
                <h1 class="text-xl font-bold text-foreground">My Routines</h1>
            </div>
            
            <!-- Create Routine Form -->
            <Card>
                <CardHeader>
                    <CardTitle>Create New Routine</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="flex gap-4 items-end flex-wrap">
                        <div class="grid w-full sm:w-auto flex-1 items-center gap-1.5">
                            <Label for="name">Routine Name</Label>
                            <Input id="name" v-model="form.name" placeholder="e.g. Morning Stretch" />
                        </div>
                        
                        <div class="grid w-full sm:w-[180px] items-center gap-1.5">
                            <Label for="time">Time of Day</Label>
                            <select 
                                v-model="form.time_of_day" 
                                class="flex h-10 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <option value="morning">Morning</option>
                                <option value="afternoon">Afternoon</option>
                                <option value="evening">Evening</option>
                                <option value="anytime">Anytime</option>
                            </select>
                        </div>

                        <Button type="submit" :disabled="form.processing" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500">Add Routine</Button>
                    </form>
                </CardContent>
            </Card>

            <!-- Routines List Grouped -->
            <template v-for="timeKey in order" :key="timeKey">
                <div v-if="groupedRoutines[timeKey] && groupedRoutines[timeKey].length > 0" class="space-y-4">
                    <h3 class="text-lg font-semibold capitalize flex items-center gap-2">
                        {{ timeLabels[timeKey] }}
                        <Badge variant="secondary" class="rounded-full px-2">
                            {{ groupedRoutines[timeKey].length }}
                        </Badge>
                    </h3>
                    
                    <div class="grid gap-3 sm:gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <Card 
                            v-for="routine in groupedRoutines[timeKey]" 
                            :key="routine.id" 
                            :class="[
                                'transition-all duration-300 hover:shadow-md hover:border-primary/50',
                                isCompletedToday(routine) && 'opacity-60 bg-muted/30'
                            ]"
                        >
                            <CardHeader class="pb-3">
                                <CardTitle class="flex justify-between items-center text-base">
                                    <span>{{ routine.name }}</span>
                                    <Badge variant="secondary" class="text-xs font-semibold">+{{ routine.xp_value }} XP</Badge>
                                </CardTitle>
                            </CardHeader>
                            <CardContent>
                                <Button 
                                    @click="handleCompleteRoutine(routine.id)" 
                                    :variant="isCompletedToday(routine) ? 'secondary' : 'default'"
                                    :class="[
                                        'w-full',
                                        !isCompletedToday(routine) && 'bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500'
                                    ]"
                                >
                                    {{ isCompletedToday(routine) ? '✓ Completed' : 'Complete' }}
                                </Button>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </template>

            <!-- Empty State -->
            <div v-if="routines.length === 0" class="flex flex-col items-center justify-center rounded-2xl bg-card border border-border p-16 text-center">
                <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-indigo-500/10 ring-1 ring-indigo-500/20">
                    <ListChecks class="h-10 w-10 text-indigo-500" />
                </div>
                <h3 class="mb-2 text-lg font-semibold text-foreground">No routines yet</h3>
                <p class="mb-6 max-w-sm text-sm text-muted-foreground">Create your first routine to build consistency and earn XP.</p>
            </div>
        </div>
    </AppLayout>
</template>
