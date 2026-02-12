<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { Check } from 'lucide-vue-next';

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

onMounted(() => {
    // Optionally auto-print after load
    // window.print();
});
</script>

<template>
    <Head :title="`${goalData.title} - Print`" />
    
    <div class="min-h-screen bg-white text-black p-8 max-w-4xl mx-auto print:p-0 print:max-w-none">
        <!-- Header -->
        <div class="border-b-2 border-black pb-6 mb-8 flex items-start justify-between">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <span class="text-4xl">{{ goalData.icon }}</span>
                    <h1 class="text-3xl font-bold uppercase tracking-tight">{{ goalData.title }}</h1>
                </div>
                <p class="text-gray-600 text-lg">{{ goalData.description }}</p>
            </div>
            <div class="text-right">
                <div class="text-sm font-semibold uppercase tracking-wider text-gray-500">Target Date</div>
                <div class="text-xl font-bold">{{ goalData.target_date }}</div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-8">
            <!-- Left Column: Stats & Protocols -->
            <div class="col-span-1 space-y-8">
                <!-- Status Box -->
                <div class="border-2 border-black p-4 rounded-lg">
                    <div class="text-xs font-bold uppercase tracking-wider mb-1">Status</div>
                    <div class="text-xl font-black uppercase">{{ goalData.status.replace('_', ' ') }}</div>
                    <div class="mt-2 h-2 w-full bg-gray-200 rounded-full overflow-hidden border border-black">
                        <div class="h-full bg-black" :style="{ width: `${goalData.progress_percentage}%` }"></div>
                    </div>
                    <div class="mt-1 text-right text-xs font-bold">{{ goalData.progress_percentage }}%</div>
                </div>

                <!-- Protocols Section -->
                <div>
                    <h3 class="text-lg font-bold uppercase border-b-2 border-black pb-2 mb-4">Protocols</h3>
                    <div v-if="goalData.protocols.length === 0" class="text-gray-500 italic">No protocols defined.</div>
                    <div v-else class="space-y-4">
                        <div v-for="protocol in goalData.protocols" :key="protocol.id" class="group">
                            <h4 class="font-bold underline">{{ protocol.title }}</h4>
                            <p class="text-sm">{{ protocol.description }}</p>
                        </div>
                    </div>
                </div>

                <!-- Notes Area (Empty for writing) -->
                <div>
                     <h3 class="text-lg font-bold uppercase border-b-2 border-black pb-2 mb-4">Notes</h3>
                     <div class="h-64 border-2 border-dashed border-gray-300 rounded-lg"></div>
                </div>
            </div>

            <!-- Right Column: Milestones Checklist -->
            <div class="col-span-2">
                <h3 class="text-xl font-bold uppercase border-b-2 border-black pb-2 mb-6">Milestones Map</h3>
                
                <div v-if="goalData.milestones.length === 0" class="text-gray-500 italic">No milestones set.</div>
                
                <div class="space-y-0">
                    <div 
                        v-for="(milestone, index) in goalData.milestones" 
                        :key="milestone.id"
                        class="flex items-start gap-4 py-4 border-b border-gray-200 last:border-0"
                    >
                        <div class="pt-1 flex flex-col items-center gap-1">
                            <div class="h-6 w-6 border-2 border-black rounded flex items-center justify-center">
                                <Check v-if="milestone.status === 'completed'" class="h-4 w-4 text-green-600" />
                            </div>
                            <div class="h-full w-px bg-gray-200 mt-2" v-if="index !== goalData.milestones.length - 1"></div>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h4 class="font-bold text-lg leading-tight" :class="{'line-through text-gray-500': milestone.status === 'completed'}">
                                    {{ milestone.title }}
                                </h4>
                                <span class="text-xs font-mono bg-gray-100 px-2 py-1 rounded">
                                    {{ milestone.date_end }}
                                </span>
                            </div>
                            <p class="text-gray-600 mt-1 text-sm">{{ milestone.description }}</p>
                            <div class="mt-2 text-xs font-bold text-gray-400 uppercase tracking-wider">
                                Reward: {{ milestone.xp_reward }} XP
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-6 border-t border-gray-200 text-center text-xs text-gray-400 uppercase tracking-widest">
            Generated by MaxLife • {{ new Date().toLocaleDateString() }}
        </div>
    </div>
</template>

<style scoped>
@media print {
    @page { 
        margin: 0.5cm; 
        size: auto;
    }
    body { 
        -webkit-print-color-adjust: exact; 
        print-color-adjust: exact; 
    }
}
</style>
