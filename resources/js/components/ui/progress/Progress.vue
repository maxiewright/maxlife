<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { computed } from "vue"
import { cn } from "@/lib/utils"
import { progressVariants } from "."

const props = defineProps<{
  value?: number
  max?: number
  variant?: "default" | "xp" | "success" | "warning" | "info" | "destructive"
  size?: "sm" | "md" | "lg"
  showLabel?: boolean
  class?: HTMLAttributes["class"]
}>()

const percentage = computed(() => {
  if (!props.value || !props.max) return 0
  return Math.min(100, Math.max(0, (props.value / props.max) * 100))
})
</script>

<template>
  <div :class="cn('w-full space-y-1', props.class)">
    <div v-if="showLabel" class="flex justify-between text-xs text-muted-foreground">
      <slot name="label">
        <span>Progress</span>
      </slot>
      <span v-if="props.value !== undefined && props.max !== undefined" class="font-semibold">
        {{ Math.round(percentage) }}%
      </span>
    </div>
    <div
      :class="cn(
        'relative h-full w-full overflow-hidden rounded-full bg-secondary',
        progressVariants({ size })
      )"
    >
      <div
        :class="cn(
          'h-full transition-all duration-500 rounded-full',
          progressVariants({ variant })
        )"
        :style="{ width: `${percentage}%` }"
      />
    </div>
  </div>
</template>
