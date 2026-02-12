<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import MilestoneItem from '@/Components/Goals/MilestoneItem.vue';
import ProtocolCard from '@/Components/Goals/ProtocolCard.vue';
import { ref } from 'vue';
import { index as goalsIndex, print as goalsPrint } from '@/routes/goals';

// Define interfaces for our props
interface Milestone {
    id: number;
    title: string;
    description: string;
    completed_at: string | null;
    status: string;
    date_end: string;
    xp_reward: number;
}

interface Protocol {
    id: number;
    title: string;
    description: string;
}

interface Goal {
    id: number;
    title: string;
    description: string;
    status: string;
    progress_percentage: number;
    icon: string;
    color: string;
    start_date: string;
    target_date: string;
    milestones: Milestone[];
    protocols: Protocol[];
}

const props = defineProps<{
    goal: {
        data: Goal;
    };
}>();

const goalData = props.goal.data;
</script>

<template>
    <Head :title="goalData.title" />

    <AppLayout :title="goalData.title">
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <Link :href="goalsIndex.url()" class="text-gray-400 hover:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                    </Link>
                    <span class="text-2xl">{{ goalData.icon }}</span>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        {{ goalData.title }}
                    </h2>
                </div>
                <div class="flex gap-3">
                    <a 
                        :href="goalsPrint.url(goalData.id)" 
                        target="_blank"
                        class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.198-.54-1.214-1.218L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                        </svg>
                        Print
                    </a>
                    <!-- Actions dropdown could go here -->
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    
                    <!-- Left Column: Details & Protocols -->
                    <div class="space-y-6 lg:col-span-1">
                        <!-- Progress Card -->
                        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                            <div class="bg-gray-50 px-4 py-3 border-b border-gray-100">
                                <h3 class="text-sm font-medium text-gray-900">Progress</h3>
                            </div>
                            <div class="p-4">
                                <div class="relative h-4 w-full rounded-full bg-gray-100">
                                    <div 
                                        class="absolute left-0 top-0 h-full rounded-full bg-indigo-600 transition-all duration-1000"
                                        :style="{ width: `${goalData.progress_percentage}%` }"
                                    ></div>
                                </div>
                                <div class="mt-2 flex justify-between text-sm text-gray-500">
                                    <span>{{ goalData.progress_percentage }}% Complete</span>
                                    <span>Target: {{ goalData.target_date }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Protocols Card -->
                        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                            <div class="flex items-center justify-between bg-gray-50 px-4 py-3 border-b border-gray-100">
                                <h3 class="text-sm font-medium text-gray-900">Protocols</h3>
                                <button class="text-xs font-semibold text-indigo-600 hover:text-indigo-500">Add</button>
                            </div>
                            <div class="divide-y divide-gray-100">
                                <div v-if="goalData.protocols.length === 0" class="p-4 text-center text-sm text-gray-500">
                                    No protocols defined.
                                </div>
                                <ProtocolCard 
                                    v-for="protocol in goalData.protocols" 
                                    :key="protocol.id" 
                                    :protocol="{...protocol, goal_id: goalData.id}"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Milestones -->
                    <div class="lg:col-span-2">
                         <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                            <div class="flex items-center justify-between bg-gray-50 px-6 py-4 border-b border-gray-100">
                                <h3 class="text-base font-semibold text-gray-900">Milestones</h3>
                                <button class="rounded bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-100">
                                    + Add Milestone
                                </button>
                            </div>
                            
                            <div class="divide-y divide-gray-100">
                                <template v-if="goalData.milestones.length === 0">
                                    <div class="p-8 text-center">
                                        <p class="text-gray-500">Break this goal down into steps.</p>
                                    </div>
                                </template>
                                
                                <MilestoneItem 
                                    v-for="milestone in goalData.milestones" 
                                    :key="milestone.id"
                                    :milestone="{...milestone, goal_id: goalData.id}"
                                />
                            </div>
                         </div>
                    </div>

                </div>
            </div>
        </div>
    </AppLayout>
</template>
