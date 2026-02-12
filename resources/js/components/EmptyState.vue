<script setup lang="ts">
import { Component } from 'vue';
import { Button } from '@/components/ui/button';

defineProps<{
    icon?: Component;
    title: string;
    description: string;
    actionText?: string;
    actionHref?: string;
}>();

const emit = defineEmits<{
    action: [];
}>();
</script>

<template>
    <div class="flex flex-col items-center justify-center py-12 px-4 text-center">
        <div 
            v-if="icon" 
            class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800"
        >
            <component :is="icon" class="h-8 w-8 text-gray-400 dark:text-gray-600" />
        </div>
        
        <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">
            {{ title }}
        </h3>
        
        <p class="mb-6 max-w-sm text-sm text-gray-500 dark:text-gray-400">
            {{ description }}
        </p>
        
        <Button 
            v-if="actionText"
            @click="emit('action')"
            variant="default"
        >
            {{ actionText }}
        </Button>
    </div>
</template>
