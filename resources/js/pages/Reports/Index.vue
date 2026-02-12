<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Card, CardHeader, CardTitle, CardContent, CardDescription } from '@/Components/ui/card';
import { Flame } from 'lucide-vue-next';

defineProps<{
    xpChart: Array<{ date: string; value: number }>;
    adherence: number;
    stats: {
        total_habits_logged: number;
        current_streak: number;
    };
}>();
</script>

<template>
    <Head title="Reports & Analytics" />

    <AppLayout title="Reports">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Analytics
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-8">
                
                <!-- Overview Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <Card>
                        <CardHeader class="pb-2">
                            <CardTitle class="text-sm font-medium text-gray-500">
                                Habit Adherence (Today)
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">{{ adherence }}%</div>
                            <p class="text-xs text-muted-foreground mt-1">
                                completion rate
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader class="pb-2">
                            <CardTitle class="text-sm font-medium text-gray-500">
                                Total Habits Logged
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">{{ stats.total_habits_logged }}</div>
                            <p class="text-xs text-muted-foreground mt-1">
                                lifetime
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader class="pb-2">
                            <CardTitle class="text-sm font-medium text-gray-500">
                                Current Streak (User)
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="flex items-center gap-2 text-2xl font-bold">
                                <span>{{ stats.current_streak }}</span>
                                <Flame class="h-6 w-6 text-orange-500" />
                            </div>
                            <p class="text-xs text-muted-foreground mt-1">
                                days active
                            </p>
                        </CardContent>
                    </Card>
                </div>

                <!-- XP Chart (Simple CSS Bar Chart) -->
                <Card>
                    <CardHeader>
                        <CardTitle>Activity (Estimated XP)</CardTitle>
                        <CardDescription>Based on habits logged over the last 7 days.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="h-64 flex items-end justify-between gap-2 mt-4 ml-4">
                            <div 
                                v-for="data in xpChart" 
                                :key="data.date" 
                                class="flex flex-col items-center flex-1 gap-2"
                            >
                                <div 
                                    class="w-full bg-indigo-500 rounded-t-sm transition-all duration-500 hover:bg-indigo-600"
                                    :style="{ height: Math.max(data.value, 4) + 'px' }" 
                                ></div>
                                <span class="text-xs text-gray-500">{{ data.date }}</span>
                            </div>
                        </div>
                    </CardContent>
                </Card>

            </div>
        </div>
    </AppLayout>
</template>
