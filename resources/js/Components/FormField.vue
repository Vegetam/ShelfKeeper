<script setup>
import { computed } from 'vue';

const props = defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    error: { type: String, default: '' },
});

const errorId = computed(() => `${props.id}-error`);

// Attributes for the control inside the slot: <input v-bind="field" v-model="...">
const field = computed(() => ({
    id: props.id,
    'aria-invalid': props.error ? 'true' : 'false',
    'aria-describedby': props.error ? errorId.value : undefined,
    class: [
        'block w-full rounded-lg border p-2.5 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600',
        props.error
            ? 'border-red-500 bg-red-50 text-red-900'
            : 'border-gray-300 bg-gray-50 text-gray-900',
    ],
}));
</script>

<template>
    <div>
        <label
            :for="id"
            class="mb-2 block text-sm font-medium"
            :class="error ? 'text-red-700' : 'text-gray-900'"
        >{{ label }}</label>
        <slot :field="field" />
        <p v-if="error" :id="errorId" role="alert" class="mt-2 text-sm text-red-600">{{ error }}</p>
    </div>
</template>
