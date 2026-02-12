<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Check } from 'lucide-vue-next';
import StreakBadge from '@/components/StreakBadge.vue';
import { store, log, index } from '@/routes/habits';

const props = defineProps<{
    habits: Array<{
        id: number;
        name: string;
        frequency_type: string;
        current_streak: number;
        logs: Array<{ id: number; logged_date: string }>;
    }>;
}>();

const form = useForm({
    name: '',
    frequency_type: 'daily',
    frequency_target: 1,
    xp_value: 10,
});

const submit = () => {
    form.post(store.url(), {
        onSuccess: () => form.reset(),
    });
};

const toggleHabit = (habitId: number) => {
    const form = useForm({});
    form.post(log.url(habitId), {
        preserveScroll: true,
    });
};

const isLoggedToday = (habit: any) => {
    return habit.logs && habit.logs.length > 0;
};
</script>

<template>
    <Head title="Habits" />

    <AppLayout :breadcrumbs="[{ title: 'Habits', href: index.url() }]">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <!-- Page Header -->
            <div class="hidden md:flex items-center justify-between mb-2">
                <h1 class="text-2xl font-bold text-foreground">My Habits</h1>
            </div>
            <div class="flex md:hidden items-center justify-between mb-2">
                <h1 class="text-xl font-bold text-foreground">My Habits</h1>
            </div>
            
            <!-- Create Habit Form -->
            <Card>
                <CardHeader>
                    <CardTitle>Create New Habit</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="flex gap-4 items-end flex-wrap">
                        <div class="grid w-full sm:flex-1 items-center gap-1.5">
                            <Label for="name">Habit Name</Label>
                            <Input id="name" v-model="form.name" placeholder="e.g. Drink Water" />
                        </div>
                        
                        <div class="grid w-full sm:w-[200px] items-center gap-1.5">
                            <Label for="frequency">Frequency</Label>
                            <select 
                                v-model="form.frequency_type" 
                                class="flex h-10 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>

                        <Button type="submit" :disabled="form.processing" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500">Add Habit</Button>
                    </form>
                </CardContent>
            </Card>

            <!-- Habits List -->
            <div v-if="habits.length > 0" class="grid gap-3 sm:gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Card 
                    v-for="habit in habits" 
                    :key="habit.id" 
                    :class="[
                        'relative overflow-hidden transition-all duration-300 hover:shadow-md hover:border-primary/50',
                        isLoggedToday(habit) && 'bg-muted/30'
                    ]"
                >
                    <CardHeader class="pb-3">
                        <CardTitle class="flex justify-between items-center">
                            <span class="font-semibold">{{ habit.name }}</span>
                            <StreakBadge :streak="habit.current_streak" size="md" />
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <Button 
                            @click="toggleHabit(habit.id)" 
                            :variant="isLoggedToday(habit) ? 'secondary' : 'default'"
                            :class="[
                                'w-full',
                                !isLoggedToday(habit) && 'bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500'
                            ]"
                        >
                            {{ isLoggedToday(habit) ? '✓ Completed' : 'Mark Complete' }}
                        </Button>
                    </CardContent>
                </Card>
            </div>

            <!-- Empty State -->
            <div v-else class="flex flex-col items-center justify-center rounded-2xl bg-card border border-border p-8 sm:p-16 text-center animate-fade-in">
                <div class="mb-4 flex h-16 w-16 sm:h-20 sm:w-20 items-center justify-center rounded-full bg-green-500/10 ring-1 ring-green-500/20">
                    <Check class="h-8 w-8 sm:h-10 sm:w-10 text-green-500" aria-hidden="true" />
                </div>
                <h3 class="mb-2 text-base sm:text-lg font-semibold text-foreground">No habits yet</h3>
                <p class="mb-6 max-w-sm text-sm text-muted-foreground">Start building good habits and track your streaks to earn XP.</p>
            </div>
        </div>
    </AppLayout>
</template>
