<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardHeader, CardTitle, CardContent, CardDescription, CardFooter } from '@/Components/ui/card';
import { Button } from '@/Components/ui/button';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import { store, update } from '@/routes/friends';

defineProps<{
    friends: Array<{
        id: number;
        name: string;
        email: string;
        avatar_path: string | null;
        stats?: {
            level: number;
        };
    }>;
    requests: Array<{
        id: number; // friendship id
        user: {
            id: number;
            name: string;
            email: string;
        };
    }>;
}>();

const form = useForm({
    email: '',
});

const sendRequest = () => {
    form.post(store.url(), {
        onSuccess: () => form.reset(),
    });
};

const acceptRequest = (userId: number) => {
    // using router or form helper
    const f = useForm({});
    f.patch(update.url(userId));
};
</script>

<template>
    <Head title="Friends" />

    <AppLayout title="Friends">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Community & Friends
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-8">
                
                <!-- Add Friend Section -->
                <Card>
                    <CardHeader>
                        <CardTitle>Add a Friend</CardTitle>
                        <CardDescription>Enter their email address to send a request.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form @submit.prevent="sendRequest" class="flex items-end gap-4 max-w-md">
                            <div class="flex-grow">
                                <InputLabel for="email" value="Friend's Email" />
                                <TextInput
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    class="mt-1 block w-full"
                                    required
                                    placeholder="friend@example.com"
                                />
                                <InputError :message="form.errors.email" class="mt-2" />
                            </div>
                            <Button :disabled="form.processing">Send Request</Button>
                        </form>
                    </CardContent>
                </Card>

                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Friend Requests -->
                    <Card v-if="requests.length > 0">
                        <CardHeader>
                            <CardTitle>Pending Requests</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="space-y-4">
                                <div v-for="req in requests" :key="req.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                                            {{ req.user.name.charAt(0) }}
                                        </div>
                                        <div>
                                            <p class="font-medium">{{ req.user.name }}</p>
                                            <p class="text-xs text-gray-500">{{ req.user.email }}</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-2">
                                        <Button size="sm" @click="acceptRequest(req.user.id)">Accept</Button>
                                    </div>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Friends List -->
                    <Card class="md:col-span-2">
                        <CardHeader>
                            <CardTitle>Your Friends ({{ friends.length }})</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div v-if="friends.length === 0" class="text-center py-8 text-gray-500">
                                You haven't added any friends yet.
                            </div>
                            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                <div v-for="friend in friends" :key="friend.id" class="flex items-center gap-4 p-4 border rounded-xl hover:bg-gray-50 transition">
                                    <div class="h-12 w-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-lg">
                                        {{ friend.avatar_path ? '' : friend.name.charAt(0) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ friend.name }}</p>
                                        <p class="text-sm text-gray-500">Level 1 • Warrior</p>
                                    </div>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

            </div>
        </div>
    </AppLayout>
</template>
