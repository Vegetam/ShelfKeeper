import { describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import FormField from '../FormField.vue';

// Renders FormField the way pages use it: the control binds the slot's `field` attributes.
const mountField = (props) =>
    mount(FormField, {
        props: { id: 'name', label: 'Product name', ...props },
        slots: {
            default: `<template #default="{ field }"><input v-bind="field" /></template>`,
        },
    });

describe('FormField', () => {
    it('links the label to the control', () => {
        const wrapper = mountField();

        expect(wrapper.get('label').attributes('for')).toBe('name');
        expect(wrapper.get('input').attributes('id')).toBe('name');
    });

    it('marks the control invalid and points it at the error message', () => {
        const wrapper = mountField({ error: 'The name field is required.' });

        const input = wrapper.get('input');
        const error = wrapper.get(`#${input.attributes('aria-describedby')}`);

        expect(input.attributes('aria-invalid')).toBe('true');
        expect(error.text()).toBe('The name field is required.');
    });

    it('renders no error and a valid control when there is no error', () => {
        const wrapper = mountField({ error: undefined });

        expect(wrapper.get('input').attributes('aria-invalid')).toBe('false');
        expect(wrapper.get('input').attributes('aria-describedby')).toBeUndefined();
        expect(wrapper.find('[role="alert"]').exists()).toBe(false);
    });
});
