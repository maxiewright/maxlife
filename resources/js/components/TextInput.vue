<script setup lang="ts">
import { Input } from '@/Components/ui/input';

defineProps<{
    modelValue: string | number;
}>();

defineEmits(['update:modelValue']);

defineExpose({ focus: () => null }); // Simple shim
</script>

<template>
    <Input
        :model-value="modelValue"
        @update:model-value="(v) => $emit('update:modelValue', v)"
    />
</template>
