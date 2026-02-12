<script setup lang="ts">
import { ref, onMounted, nextTick } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { Send, Bot, User as UserIcon, X, Loader2 } from 'lucide-vue-next';
import { chat } from '@/routes/ai';

const props = defineProps<{
  messages: Array<{ role: string; content: string }>;
}>();

const isOpen = ref(false);
const messagesContainer = ref<HTMLElement | null>(null);

const form = useForm({
  message: '',
});

const scrollToBottom = async () => {
  await nextTick();
  if (messagesContainer.value) {
    messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
  }
};

const send = () => {
  if (!form.message) return;
  
  const tempMessage = form.message;
  form.message = ''; // Optimistic clear

  form.post(chat.url(), {
    preserveScroll: true,
    onSuccess: () => {
      scrollToBottom();
    },
    onError: () => {
        // Handle error, maybe restore message
        form.message = tempMessage;
    }
  });
};

// Initial scroll
onMounted(() => {
    if(isOpen.value) scrollToBottom();
});

const toggleChat = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        scrollToBottom();
    }
};
</script>

<template>
  <div class="fixed bottom-20 right-4 md:bottom-6 md:right-6 z-50 flex flex-col items-end">
    <!-- Chat Window -->
    <div
      v-if="isOpen"
      class="mb-4 flex h-[500px] w-[calc(100vw-2rem)] md:w-96 flex-col overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-gray-900/5 dark:bg-gray-800 dark:ring-white/10"
    >
      <!-- Header -->
      <div class="flex items-center justify-between bg-indigo-600 px-4 py-3 text-white">
        <div class="flex items-center gap-2">
          <Bot class="h-5 w-5" />
          <span class="font-semibold">Max (AI Coach)</span>
        </div>
        <button @click="toggleChat" class="text-white/80 hover:text-white">
          <X class="h-5 w-5" />
        </button>
      </div>

      <!-- Messages -->
      <div
        ref="messagesContainer"
        class="flex-1 space-y-4 overflow-y-auto bg-gray-50 p-4 dark:bg-gray-900"
      >
        <div
          v-if="messages.length === 0"
          class="flex h-full flex-col items-center justify-center text-center text-gray-500"
        >
          <Bot class="mb-2 h-10 w-10 opacity-20" />
          <p class="text-sm">Hi! I'm Max. Ask me anything about your habits or goals.</p>
        </div>

        <div
          v-for="(msg, index) in messages"
          :key="index"
          class="flex gap-3"
          :class="{ 'flex-row-reverse': msg.role === 'user' }"
        >
          <div
            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full"
            :class="msg.role === 'user' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600'"
          >
            <UserIcon v-if="msg.role === 'user'" class="h-5 w-5" />
            <Bot v-else class="h-5 w-5" />
          </div>
          <div
            class="max-w-[80%] rounded-2xl px-4 py-2 text-sm shadow-sm"
            :class="
              msg.role === 'user'
                ? 'rounded-tr-none bg-indigo-600 text-white'
                : 'rounded-tl-none bg-white text-gray-900 dark:bg-gray-700 dark:text-gray-100'
            "
          >
            <p class="whitespace-pre-wrap">{{ msg.content }}</p>
          </div>
        </div>
        
         <div v-if="form.processing" class="flex gap-3">
             <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                <Bot class="h-5 w-5" />
             </div>
             <div class="rounded-2xl rounded-tl-none bg-white px-4 py-2 text-sm shadow-sm dark:bg-gray-700">
                <Loader2 class="h-4 w-4 animate-spin text-gray-400" />
             </div>
         </div>
      </div>

      <!-- Input -->
      <div class="border-t border-border bg-card p-4">
        <form @submit.prevent="send" class="relative" role="form" aria-label="AI chat input">
          <input
            v-model="form.message"
            type="text"
            placeholder="Type your message..."
            class="w-full rounded-full border-gray-300 pr-12 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-900 dark:border-gray-700"
            :disabled="form.processing"
          />
          <button
            type="button" 
            @click="send"
            :disabled="!form.message || form.processing"
            class="absolute right-1 top-1 flex h-7 w-7 items-center justify-center rounded-full bg-indigo-600 text-white transition hover:bg-indigo-500 disabled:opacity-50"
          >
            <Send class="h-4 w-4" />
          </button>
        </form>
      </div>
    </div>

    <!-- Toggle Button -->
    <button
      @click="toggleChat"
      class="flex h-14 w-14 min-h-[56px] min-w-[56px] items-center justify-center rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg transition-all touch-manipulation hover:scale-105 hover:from-indigo-500 hover:to-purple-500 active:scale-95 focus-ring"
      :aria-label="isOpen ? 'Close AI Coach chat' : 'Open AI Coach chat'"
      :aria-expanded="isOpen"
    >
      <Bot v-if="!isOpen" class="h-7 w-7" aria-hidden="true" />
      <X v-else class="h-7 w-7" aria-hidden="true" />
    </button>
  </div>
</template>

<style scoped>
.message-enter-active {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.message-enter-from {
    opacity: 0;
    transform: translateY(10px);
}
</style>

<style scoped>
.message-enter-active {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.message-enter-from {
    opacity: 0;
    transform: translateY(10px);
}
</style>
