<script setup lang="ts">
import { computed } from 'vue';
import { Flame } from 'lucide-vue-next';

const props = defineProps<{
    streak: number;
    size?: 'sm' | 'md' | 'lg';
}>();

const sizeClasses = computed(() => {
    const sizes = {
        sm: 'text-sm gap-1',
        md: 'text-base gap-1.5',
        lg: 'text-lg gap-2',
    };
    return sizes[props.size || 'md'];
});

const iconSize = computed(() => {
    const sizes = {
        sm: 'h-4 w-4',
        md: 'h-5 w-5',
        lg: 'h-6 w-6',
    };
    return sizes[props.size || 'md'];
});

const isActive = computed(() => props.streak > 0);
const isMilestone = computed(() => {
    return props.streak === 7 || props.streak === 30 || props.streak === 100 || props.streak % 100 === 0;
});
</script>

<template>
    <div 
        :class="[
            'inline-flex items-center font-semibold transition-all duration-300',
            sizeClasses,
            isActive ? 'text-orange-500' : 'text-gray-400 dark:text-gray-600'
        ]"
    >
        <Flame 
            :class="[
                iconSize,
                'transition-all duration-300',
                isActive && 'animate-pulse',
                isMilestone && 'drop-shadow-[0_0_8px_rgba(249,115,22,0.6)]'
            ]"
            :fill="isActive ? 'currentColor' : 'none'"
        />
        <span 
            :class="[
                'font-bold tabular-nums',
                isMilestone && 'animate-bounce'
            ]"
        >
            {{ streak }}
        </span>
    </div>
</template>
