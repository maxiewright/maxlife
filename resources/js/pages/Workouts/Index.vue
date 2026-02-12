<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Card, CardHeader, CardTitle, CardContent, CardDescription } from '@/components/ui/card';
import { Dumbbell } from 'lucide-vue-next';

const breadcrumbs = [
    {
        title: 'Workouts',
        href: '/workouts',
    },
];
</script>

<template>
    <Head title="Workouts" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-3">
                        <div class="p-3 bg-primary/10 rounded-lg">
                            <Dumbbell class="h-6 w-6 text-primary" />
                        </div>
                        <div>
                            <CardTitle>Workouts</CardTitle>
                            <CardDescription>Track your fitness journey</CardDescription>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="text-center py-12">
                        <Dumbbell class="h-16 w-16 mx-auto text-muted-foreground mb-4" />
                        <h3 class="text-lg font-semibold mb-2">Coming Soon</h3>
                        <p class="text-muted-foreground">
                            The Workouts feature is currently under development. Stay tuned!
                        </p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
