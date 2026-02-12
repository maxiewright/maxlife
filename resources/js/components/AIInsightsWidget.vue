<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Lightbulb, Loader2, RefreshCw } from 'lucide-vue-next';
import axios from 'axios';
import { insights as aiInsights } from '@/routes/ai';

const insights = ref<string | null>(null);
const loading = ref(false);

const fetchInsights = async () => {
    loading.value = true;
    try {
        const response = await axios.get(aiInsights.url());
        insights.value = response.data.insights;
    } catch (error) {
        console.error('Failed to fetch insights', error);
        insights.value = "Unable to generate insights at the moment. Try again later.";
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    // Optionally fetch on mount, or wait for user action. 
    // Let's fetch on mount for "Daily Insights".
    fetchInsights();
});
</script>

<template>
    <div class="overflow-hidden rounded-xl bg-gradient-to-br from-indigo-50 to-purple-50 shadow-sm ring-1 ring-gray-900/5 dark:from-gray-800 dark:to-gray-800 dark:ring-white/10">
        <div class="border-b border-indigo-100 bg-white/50 px-4 py-3 dark:border-gray-700 dark:bg-white/5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <Lightbulb class="h-5 w-5 text-amber-500" />
                    <h3 class="font-semibold text-gray-900 dark:text-white">Daily Insights</h3>
                </div>
                <button 
                    @click="fetchInsights" 
                    :disabled="loading"
                    class="rounded-full p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-500 dark:hover:bg-gray-700 hover:disabled:bg-transparent"
                >
                    <RefreshCw class="h-4 w-4" :class="{ 'animate-spin': loading }" />
                </button>
            </div>
        </div>
        <div class="p-4">
            <div v-if="loading && !insights" class="flex items-center justify-center py-4 text-gray-500">
                <Loader2 class="mr-2 h-5 w-5 animate-spin" />
                <span>Analyzing your stats...</span>
            </div>
            <div v-else class="prose prose-sm max-w-none text-gray-600 dark:text-gray-300">
                <p v-if="insights" class="whitespace-pre-wrap">{{ insights }}</p>
                <p v-else class="text-sm text-gray-500">No insights available yet.</p>
            </div>
        </div>
    </div>
</template>
