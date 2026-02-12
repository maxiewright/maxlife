<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3'; // Import router
import { Card, CardContent, CardFooter } from '@/Components/ui/card';
import { Button } from '@/Components/ui/button';
import { Heart } from 'lucide-vue-next';
import { favorite } from '@/routes/motivation';

defineProps<{
    dailyQuote: {
        id: number;
        quote: string;
        author: string;
        category: string;
    } | null;
    quotes: Array<{
        id: number;
        quote: string;
        author: string;
        category: string;
        is_favorite: boolean;
    }>;
}>();

const toggleFavorite = (id: number) => {
    router.post(favorite.url(id), {}, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Motivation" />

    <AppLayout title="Motivation">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Motivation Hub
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-8">
                
                <!-- Daily Quote Section -->
                <div v-if="dailyQuote" class="mb-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Quote of the Day</h3>
                    <Card class="bg-gradient-to-r from-amber-200 to-yellow-400 border-0 shadow-lg">
                        <CardContent class="p-8 text-center">
                            <blockquote class="text-2xl font-serif italic text-gray-800">
                                "{{ dailyQuote.quote }}"
                            </blockquote>
                            <div class="mt-4 text-gray-700 font-semibold">
                                — {{ dailyQuote.author }}
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- All Quotes Grid -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Browse Quotes</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <Card v-for="quote in quotes" :key="quote.id" class="flex flex-col h-full hover:shadow-md transition-shadow">
                            <CardContent class="p-6 flex-grow">
                                <p class="text-lg italic text-gray-700">"{{ quote.quote }}"</p>
                                <p class="text-sm text-gray-500 mt-2">— {{ quote.author }}</p>
                            </CardContent>
                            <CardFooter class="p-4 bg-gray-50 flex justify-between items-center rounded-b-xl border-t">
                                <span class="text-xs uppercase tracking-wide text-gray-400">{{ quote.category }}</span>
                                <Button 
                                    variant="ghost" 
                                    size="icon" 
                                    @click="toggleFavorite(quote.id)"
                                    :class="{ 'text-red-500 hover:text-red-600': quote.is_favorite, 'text-gray-400 hover:text-gray-500': !quote.is_favorite }"
                                >
                                    <Heart :class="{ 'fill-current': quote.is_favorite }" class="w-5 h-5" />
                                </Button>
                            </CardFooter>
                        </Card>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
