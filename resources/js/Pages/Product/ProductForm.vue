<script setup>
import FormField from '@/Components/FormField.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    form: {
        type: Object,
        required: true
    },
    categories: {
        type: Array,
        required: true
    }
})

const emit = defineEmits(['submit'])
</script>

<template>
    <form class="relative bg-white rounded-lg shadow" @submit.prevent="emit('submit')">
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-6 gap-6">
                <FormField id="name" label="Product name" :error="form.errors.name" class="col-span-6" v-slot="{ field }">
                    <input type="text" v-model="form.name" v-bind="field">
                </FormField>

                <FormField id="brand" label="Brand" :error="form.errors.brand" class="col-span-6 sm:col-span-3" v-slot="{ field }">
                    <input type="text" v-model="form.brand" v-bind="field">
                </FormField>

                <FormField id="category_id" label="Category" :error="form.errors.category_id" class="col-span-6 sm:col-span-3" v-slot="{ field }">
                    <select v-model="form.category_id" v-bind="field">
                        <option value="">Select a category</option>
                        <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                    </select>
                    <p v-if="!categories.length" class="mt-2 text-sm text-gray-600">
                        No categories yet.
                        <Link :href="route('categories.index')" class="font-medium text-blue-600 hover:underline">Create one first</Link>.
                    </p>
                </FormField>

                <FormField id="price" label="Price ($)" :error="form.errors.price" class="col-span-6 sm:col-span-3" v-slot="{ field }">
                    <input type="number" step="0.01" min="0" v-model="form.price" v-bind="field">
                </FormField>

                <FormField id="weight" label="Weight (kg)" :error="form.errors.weight" class="col-span-6 sm:col-span-3" v-slot="{ field }">
                    <input type="number" step="0.01" min="0" v-model="form.weight" v-bind="field">
                </FormField>

                <FormField id="description" label="Description" :error="form.errors.description" class="col-span-6" v-slot="{ field }">
                    <textarea rows="3" v-model="form.description" v-bind="field"></textarea>
                </FormField>

                <div class="col-span-6 space-x-2">
                    <slot />
                </div>
            </div>
        </div>
    </form>
</template>
