<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Trophy, Lightbulb } from 'lucide-vue-next';

const toasts = ref<Array<{ id: number; title: string; message: string; type: 'success' | 'info' | 'message' }>>([]);
let nextId = 1;

const addToast = (title: string, message: string, type: 'success' | 'info' | 'message' = 'info') => {
    const id = nextId++;
    toasts.value.push({ id, title, message, type });
    setTimeout(() => removeToast(id), 5000);
};

const removeToast = (id: number) => {
    toasts.value = toasts.value.filter(t => t.id !== id);
};

onMounted(() => {
    // Listen for Achievement Unlocked
    const user = usePage().props.auth.user;
    if (user && window.Echo) {
        // @ts-ignore
        window.Echo.private(`user.${user.id}`)
            .listen('AchievementUnlocked', (e: any) => {
                addToast('Achievement Unlocked!', `You unlocked: ${e.achievement.name}`, 'success');
            })
            // .listen('FriendRequestReceived', ...)
            ;
    }
});
</script>

<template>
    <div 
        class="fixed top-4 right-4 z-50 flex flex-col gap-2 pointer-events-none"
        role="region"
        aria-live="polite"
        aria-label="Notifications"
    >
        <transition-group name="toast" tag="div">
            <div 
                v-for="toast in toasts" 
                :key="toast.id" 
                class="pointer-events-auto min-w-[300px] max-w-sm rounded-lg bg-card border border-border p-4 shadow-lg flex items-start gap-3 animate-slide-in-right"
                :role="toast.type === 'success' ? 'alert' : 'status'"
            >
                <div class="shrink-0">
                    <Trophy v-if="toast.type === 'success'" class="h-6 w-6 text-amber-500" aria-hidden="true" />
                    <Lightbulb v-else class="h-6 w-6 text-blue-500" aria-hidden="true" />
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-semibold text-foreground">{{ toast.title }}</h4>
                    <p class="text-sm text-muted-foreground mt-1">{{ toast.message }}</p>
                </div>
                <button 
                    @click="removeToast(toast.id)" 
                    class="ml-auto shrink-0 text-muted-foreground hover:text-foreground transition-colors focus-ring rounded p-1"
                    aria-label="Close notification"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </transition-group>
    </div>
</template>

<style scoped>
.toast-enter-active {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.toast-leave-active {
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.toast-enter-from {
    opacity: 0;
    transform: translateX(100%);
}

.toast-leave-to {
    opacity: 0;
    transform: translateX(100%) scale(0.95);
}

.toast-move {
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>
