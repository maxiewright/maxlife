<script setup lang="ts">
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Plus, Droplet, Sparkles } from 'lucide-vue-next';
import { store as storeTask } from '@/actions/App/Http/Controllers/TaskController';
import { store as storeWaterLog } from '@/actions/App/Http/Controllers/WaterLogController';

const waterForm = useForm({
    amount_ml: 250,
});

const logWater = (amount: number) => {
    waterForm.amount_ml = amount;
    waterForm.post(storeWaterLog().url, {
        preserveScroll: true,
    });
};

const taskForm = useForm({
    title: '',
    priority: 'medium',
    xp_value: 20,
});

const showTaskInput = ref(false);

const addTask = () => {
    if (!taskForm.title.trim()) {
        showTaskInput.value = true;
        return;
    }
    
    taskForm.post(storeTask().url, {
        preserveScroll: true,
        onSuccess: () => {
            taskForm.reset();
            showTaskInput.value = false;
        },
    });
};
</script>

<template>
    <div class="mb-4">
        <div class="flex items-center gap-2 mb-4">
            <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">Quick Actions</span>
        </div>
        
        <div class="flex gap-3">
            <!-- Task Button -->
            <div class="flex-1">
                <Button 
                    v-if="!showTaskInput"
                    @click="showTaskInput = true" 
                    variant="default" 
                    class="w-full gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white shadow-lg transition-all duration-200 hover:shadow-xl"
                    aria-label="Add new task"
                >
                    <Plus class="w-5 h-5" aria-hidden="true" />
                    <span class="font-semibold">Task</span>
                </Button>
                <div v-else class="flex gap-2">
                    <input 
                        v-model="taskForm.title"
                        @keyup.enter="addTask"
                        @keyup.esc="showTaskInput = false"
                        type="text" 
                        placeholder="Task name..."
                        class="flex-1 h-12 rounded-lg border border-input bg-background px-4 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-primary transition-all"
                        autofocus
                        aria-label="Task name input"
                    />
                    <Button 
                        @click="addTask" 
                        size="lg" 
                        :disabled="taskForm.processing" 
                        class="px-6"
                        aria-label="Add task"
                    >
                        <span v-if="taskForm.processing">Adding...</span>
                        <span v-else>Add</span>
                    </Button>
                </div>
            </div>

            <!-- Water Button -->
            <Button 
                @click="logWater(250)" 
                variant="default"
                class="gap-2 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white shadow-lg min-w-[100px] transition-all duration-200 hover:shadow-xl"
                :disabled="waterForm.processing"
                aria-label="Log 250ml of water"
            >
                <Droplet class="w-5 h-5" aria-hidden="true" />
                <span class="font-semibold">Water</span>
            </Button>

            <!-- Log Button (placeholder for future feature) -->
            <Button 
                variant="default"
                class="gap-2 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white shadow-lg min-w-[100px] transition-all duration-200 hover:shadow-xl"
                aria-label="Log activity"
                disabled
            >
                <Sparkles class="w-5 h-5" aria-hidden="true" />
                <span class="font-semibold">Log</span>
            </Button>
        </div>
    </div>
</template>
