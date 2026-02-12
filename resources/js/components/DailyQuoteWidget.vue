<script setup lang="ts">
import { Card, CardContent } from '@/Components/ui/card';

defineProps<{
    quote: {
        quote: string;
        author: string;
        category: string;
    } | null;
}>();
</script>

<template>
    <Card v-if="quote" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white border-0 shadow-lg transform hover:scale-[1.01] transition-transform duration-300">
        <CardContent class="p-6">
            <div class="flex flex-col space-y-2">
                <span class="text-xs font-medium uppercase tracking-wider opacity-75">Daily Motivation</span>
                <blockquote class="text-xl font-medium italic">
                    "{{ quote.quote }}"
                </blockquote>
                <div class="text-sm font-semibold text-right opacity-90">
                    — {{ quote.author }}
                </div>
            </div>
        </CardContent>
    </Card>
</template>
