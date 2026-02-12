<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { useAppearance, type Appearance } from '@/composables/useAppearance';
import { Moon, Sun, Monitor } from 'lucide-vue-next';
import { computed } from 'vue';

const { appearance, updateAppearance } = useAppearance();

const themes: { value: Appearance; label: string; icon: any }[] = [
    { value: 'dark', label: 'Dark', icon: Moon },
    { value: 'light', label: 'Light', icon: Sun },
    { value: 'system', label: 'System', icon: Monitor },
];

const currentTheme = computed(() => {
    return themes.find(t => t.value === appearance.value) || themes[0];
});
</script>

<template>
    <div class="flex flex-col gap-2">
        <label class="text-sm font-medium text-foreground">Theme</label>
        <div class="flex gap-2">
            <Button
                v-for="theme in themes"
                :key="theme.value"
                :variant="appearance === theme.value ? 'default' : 'outline'"
                size="sm"
                @click="updateAppearance(theme.value)"
                class="flex-1 gap-2"
            >
                <component :is="theme.icon" class="h-4 w-4" />
                <span>{{ theme.label }}</span>
            </Button>
        </div>
    </div>
</template>
