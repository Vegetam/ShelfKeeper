<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import FormField from '@/Components/FormField.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

defineProps({
    categories: {
        type: Array,
        required: true,
    },
});

const plural = (count, word) => `${count} ${word}${count === 1 ? '' : 's'}`;

// Create
const createForm = useForm({ name: '' });
const create = () => {
    createForm.post(route('categories.store'), {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    });
};

// Rename in place
const editingId = ref(null);
const editForm = useForm({ name: '' });

const startEditing = (category) => {
    editForm.clearErrors();
    editForm.name = category.name;
    editingId.value = category.id;
    nextTick(() => document.getElementById(`rename-${category.id}`)?.focus());
};

const cancelEditing = () => {
    editingId.value = null;
    editForm.reset();
    editForm.clearErrors();
};

const rename = (category) => {
    editForm.patch(route('categories.update', category.id), {
        preserveScroll: true,
        onSuccess: cancelEditing,
    });
};

// Delete (only offered for empty categories; the server enforces it too)
const confirmOpen = ref(false);
const deleting = ref(false);
const toDelete = ref({ id: null, name: '' });

const askToDelete = (category) => {
    toDelete.value = category;
    confirmOpen.value = true;
};

const destroy = () => {
    router.delete(route('categories.destroy', toDelete.value.id), {
        preserveScroll: true,
        onStart: () => { deleting.value = true; },
        onFinish: () => {
            deleting.value = false;
            confirmOpen.value = false;
        },
    });
};
</script>

<template>
    <Head title="Categories" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Categories</h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <form class="flex flex-col gap-3 rounded-lg bg-white p-6 shadow sm:flex-row sm:items-start" @submit.prevent="create">
                    <FormField id="new-category" label="New category" :error="createForm.errors.name" class="flex-1" v-slot="{ field }">
                        <input type="text" v-model="createForm.name" v-bind="field" placeholder="e.g. Office supplies" maxlength="255">
                    </FormField>
                    <button
                        type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50 sm:mt-7"
                        :disabled="createForm.processing"
                    >Add category</button>
                </form>

                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <table class="w-full text-left text-sm text-gray-500">
                        <thead class="border-b bg-gray-50 text-xs uppercase text-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3">Name</th>
                                <th scope="col" class="px-6 py-3">Products</th>
                                <th scope="col" class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="!categories.length">
                                <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                                    No categories yet. Add your first one above.
                                </td>
                            </tr>
                            <tr v-for="category in categories" :key="category.id" class="border-b bg-white last:border-0 hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <form v-if="editingId === category.id" class="flex flex-wrap items-center gap-2" @submit.prevent="rename(category)" @keydown.esc="cancelEditing">
                                        <input
                                            :id="`rename-${category.id}`"
                                            v-model="editForm.name"
                                            type="text"
                                            maxlength="255"
                                            :aria-label="`New name for ${category.name}`"
                                            :aria-invalid="editForm.errors.name ? 'true' : 'false'"
                                            class="rounded-lg border border-gray-300 bg-gray-50 p-2 text-sm text-gray-900 focus:border-blue-600 focus:ring-blue-600"
                                        >
                                        <button type="submit" class="font-medium text-blue-600 hover:underline" :disabled="editForm.processing">Save</button>
                                        <button type="button" class="font-medium text-gray-600 hover:underline" @click="cancelEditing">Cancel</button>
                                        <p v-if="editForm.errors.name" role="alert" class="w-full text-sm text-red-600">{{ editForm.errors.name }}</p>
                                    </form>
                                    <span v-else>{{ category.name }}</span>
                                </td>
                                <td class="px-6 py-4">{{ plural(category.products_count, 'product') }}</td>
                                <td class="space-x-3 whitespace-nowrap px-6 py-4 text-right">
                                    <button v-if="editingId !== category.id" type="button" class="font-medium text-blue-600 hover:underline" @click="startEditing(category)">Rename</button>
                                    <button
                                        type="button"
                                        class="font-medium text-red-600 hover:underline disabled:cursor-not-allowed disabled:text-gray-400 disabled:no-underline"
                                        :disabled="category.products_count > 0"
                                        :title="category.products_count > 0 ? `Move or delete its ${plural(category.products_count, 'product')} first` : ''"
                                        @click="askToDelete(category)"
                                    >Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-if="categories.some((category) => category.products_count > 0)" class="text-sm text-gray-500">
                    Categories that still have products can't be deleted. Move or delete their products first.
                </p>
            </div>
        </div>

        <ConfirmDialog
            :show="confirmOpen"
            :title="`Delete “${toDelete.name}”?`"
            message="This category is empty and will be permanently deleted."
            confirm-label="Delete category"
            :processing="deleting"
            @confirm="destroy"
            @close="confirmOpen = false" />
    </AuthenticatedLayout>
</template>
