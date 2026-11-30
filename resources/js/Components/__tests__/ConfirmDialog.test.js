import { describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import ConfirmDialog from '../ConfirmDialog.vue';

const mountDialog = (props = {}) =>
    mount(ConfirmDialog, {
        props: {
            show: true,
            title: 'Delete product?',
            message: 'This cannot be undone.',
            ...props,
        },
    });

describe('ConfirmDialog', () => {
    it('shows the title and message', () => {
        const wrapper = mountDialog();

        expect(wrapper.text()).toContain('Delete product?');
        expect(wrapper.text()).toContain('This cannot be undone.');
    });

    it('emits confirm when the confirm button is clicked', async () => {
        const wrapper = mountDialog({ confirmLabel: 'Delete' });

        await wrapper.get('[data-test="confirm"]').trigger('click');

        expect(wrapper.emitted('confirm')).toHaveLength(1);
        expect(wrapper.emitted('close')).toBeUndefined();
    });

    it('emits close when cancel is clicked', async () => {
        const wrapper = mountDialog();

        await wrapper.get('[data-test="cancel"]').trigger('click');

        expect(wrapper.emitted('close')).toHaveLength(1);
        expect(wrapper.emitted('confirm')).toBeUndefined();
    });

    it('labels the confirm button with the given action', () => {
        const wrapper = mountDialog({ confirmLabel: 'Delete 3 products' });

        expect(wrapper.get('[data-test="confirm"]').text()).toBe('Delete 3 products');
    });
});
