<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/Components/ui/card';
import { Badge } from '@/Components/ui/badge';

defineProps<{
    achievements: Array<{
        id: number;
        name: string;
        description: string;
        icon: string;
        xp_reward: number;
        unlocked: boolean;
        unlocked_at: string | null;
        is_secret: boolean;
    }>;
}>();
</script>

<template>
    <Head title="Achievements" />

    <AppLayout title="Achievements">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Achievements
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <Card 
                        v-for="achievement in achievements" 
                        :key="achievement.id"
                        :class="[
                            'transition-all duration-300',
                            achievement.unlocked ? 'bg-white border-yellow-400 border-2 shadow-lg' : 'bg-gray-50 opacity-70 grayscale'
                        ]"
                    >
                        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle class="text-sm font-medium">
                                {{ achievement.is_secret && !achievement.unlocked ? '???' : achievement.name }}
                            </CardTitle>
                            <div class="text-2xl">{{ achievement.icon }}</div>
                        </CardHeader>
                        <CardContent>
                            <CardDescription v-if="!achievement.is_secret || achievement.unlocked">
                                {{ achievement.description }}
                            </CardDescription>
                            <CardDescription v-else>
                                This achievement is secret. Keep playing to unlock it!
                            </CardDescription>
                            
                            <div class="mt-4 flex items-center justify-between">
                                <Badge variant="secondary" class="text-xs">
                                    +{{ achievement.xp_reward }} XP
                                </Badge>
                                <span v-if="achievement.unlocked_at" class="text-xs text-muted-foreground">
                                    Unlocked {{ new Date(achievement.unlocked_at).toLocaleDateString() }}
                                </span>
                                <span v-else class="text-xs text-muted-foreground">
                                    Locked
                                </span>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
