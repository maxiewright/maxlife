<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { AlertCircle, CheckCircle2, Circle, ClipboardList } from 'lucide-vue-next';
import { index as tasksIndex } from '@/routes/tasks';
import { store, complete } from '@/routes/tasks';

const props = defineProps<{
    tasks: Array<{
        id: number;
        title: string;
        priority: string;
        xp_value: number;
        status: string;
    }>;
    completedTasks: Array<{
        id: number;
        title: string;
        priority: string;
        xp_value: number;
        status: string;
        completed_at: string;
    }>;
}>();

const form = useForm({
    title: '',
    priority: 'medium',
    xp_value: 20,
    due_date: '',
});

const submit = () => {
    form.post(store.url(), {
        onSuccess: () => form.reset(),
    });
};

const completeTask = (taskId: number) => {
    const form = useForm({});
    form.post(complete.url(taskId), {
        preserveScroll: true,
    });
};

const priorityConfig: Record<string, { variant: 'default' | 'secondary' | 'destructive' | 'outline'; icon: any; color: string }> = {
    low: { variant: 'secondary', icon: Circle, color: 'text-blue-500' },
    medium: { variant: 'default', icon: Circle, color: 'text-yellow-500' },
    high: { variant: 'destructive', icon: AlertCircle, color: 'text-red-500' },
};
</script>

<template>
    <Head title="Tasks" />

    <AppLayout :breadcrumbs="[{ title: 'Tasks', href: tasksIndex.url() }]">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <!-- Page Header -->
            <div class="hidden md:flex items-center justify-between mb-2">
                <h1 class="text-2xl font-bold text-foreground">My Tasks</h1>
            </div>
            <div class="flex md:hidden items-center justify-between mb-2">
                <h1 class="text-xl font-bold text-foreground">My Tasks</h1>
            </div>
            
            <!-- Create Task Form -->
            <Card>
                <CardHeader>
                    <CardTitle>New Task</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="flex gap-4 items-end flex-wrap">
                        <div class="grid w-full sm:w-auto flex-1 items-center gap-1.5">
                            <Label for="title">Title</Label>
                            <Input id="title" v-model="form.title" placeholder="e.g. Finish Report" />
                        </div>
                        
                        <div class="grid w-full sm:w-[150px] items-center gap-1.5">
                            <Label for="priority">Priority</Label>
                            <select 
                                v-model="form.priority" 
                                class="flex h-10 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>

                        <Button type="submit" :disabled="form.processing" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500">Add Task</Button>
                    </form>
                </CardContent>
            </Card>

            <div class="grid gap-6 md:grid-cols-2">
                <!-- Pending Tasks -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        Pending
                        <Badge variant="secondary" class="rounded-full px-2">{{ tasks.length }}</Badge>
                    </h3>
                    
                    <div v-if="tasks.length === 0" class="flex flex-col items-center justify-center rounded-2xl bg-card border border-border p-8 sm:p-12 text-center animate-fade-in">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-green-500/10 ring-1 ring-green-500/20">
                            <CheckCircle2 class="h-8 w-8 text-green-500" aria-hidden="true" />
                        </div>
                        <h4 class="mb-2 text-base font-semibold text-foreground">No pending tasks!</h4>
                        <p class="text-sm text-muted-foreground">Great job staying on top of things.</p>
                    </div>
                    
                    <Card 
                        v-for="task in tasks" 
                        :key="task.id"
                        class="transition-all duration-300 hover:shadow-md hover:border-primary/50"
                    >
                        <CardHeader class="pb-3">
                            <CardTitle class="flex justify-between items-start text-base gap-2">
                                <span class="font-semibold">{{ task.title }}</span>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <component 
                                        :is="priorityConfig[task.priority]?.icon" 
                                        :class="['h-4 w-4', priorityConfig[task.priority]?.color]"
                                    />
                                    <Badge :variant="priorityConfig[task.priority]?.variant" class="capitalize text-xs">
                                        {{ task.priority }}
                                    </Badge>
                                </div>
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-muted-foreground font-medium">+{{ task.xp_value }} XP</span>
                                <Button 
                                    size="sm" 
                                    @click="completeTask(task.id)"
                                    class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500"
                                >
                                    Done
                                </Button>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Completed Tasks (Today) -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        Completed Today
                        <Badge variant="secondary" class="rounded-full px-2">{{ completedTasks.length }}</Badge>
                    </h3>
                    
                    <div v-if="completedTasks.length === 0" class="flex flex-col items-center justify-center rounded-2xl bg-card border border-border p-12 text-center">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-indigo-500/10 ring-1 ring-indigo-500/20">
                            <ClipboardList class="h-8 w-8 text-indigo-500" />
                        </div>
                        <h4 class="mb-2 text-base font-semibold text-foreground">Get something done!</h4>
                        <p class="text-sm text-muted-foreground">Complete tasks to earn XP and build momentum.</p>
                    </div>
                    
                    <Card 
                        v-for="task in completedTasks" 
                        :key="task.id" 
                        class="opacity-75 bg-muted/30 transition-all hover:opacity-90"
                    >
                        <CardHeader class="pb-3">
                            <CardTitle class="flex justify-between items-start text-base gap-2">
                                <span class="font-semibold line-through text-muted-foreground">{{ task.title }}</span>
                                <Badge variant="outline" class="capitalize text-xs shrink-0">{{ task.priority }}</Badge>
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-green-600 dark:text-green-400 font-medium">Earned {{ task.xp_value }} XP</span>
                                <Button variant="ghost" size="sm" @click="completeTask(task.id)" class="h-8 px-2">Undo</Button>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
