<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { update as updateMilestone } from '@/routes/goals/milestones';

interface Milestone {
    id: number;
    title: string;
    description: string;
    completed_at: string | null;
    status: string;
    date_end: string;
    xp_reward: number;
    goal_id: number;
}

const props = defineProps<{
    milestone: Milestone;
}>();

const form = useForm({
    status: props.milestone.status,
});

const toggleStatus = () => {
    if (props.milestone.status === 'completed') return; // Prevent un-completing for now if that's the rule, or allow it.
    
    // Optimistic UI update could happen here, but Inertia handles it well enough via re-render usually.
    form.status = 'completed';
    form.patch(updateMilestone.url([props.milestone.goal_id, props.milestone.id]), {
        preserveScroll: true,
        onSuccess: () => {
            // Toast notification
        }
    });
};
</script>

<template>
    <div 
        class="flex items-start gap-4 p-6 transition hover:bg-gray-50"
    >
        <div class="pt-1">
            <input 
                type="checkbox" 
                :checked="milestone.status === 'completed'"
                @change="toggleStatus"
                class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600 cursor-pointer"
                :disabled="milestone.status === 'completed' || form.processing"
            />
        </div>
        <div class="flex-1">
            <div class="flex items-center justify-between">
                <h4 
                    class="font-medium text-gray-900"
                    :class="{ 'text-gray-400 line-through': milestone.status === 'completed' }"
                >
                    {{ milestone.title }}
                </h4>
                <span class="text-xs text-gray-400">Due {{ milestone.date_end }}</span>
            </div>
            <p class="mt-1 text-sm text-gray-500">{{ milestone.description }}</p>
            <div class="mt-2 flex items-center gap-2">
                <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                    +{{ milestone.xp_reward }} XP
                </span>
            </div>
        </div>
    </div>
</template>
