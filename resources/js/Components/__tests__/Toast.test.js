import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import Toast from '../toast/Toast.vue';

describe('Toast', () => {
    beforeEach(() => vi.useFakeTimers());
    afterEach(() => vi.useRealTimers());

    it('hides itself 3 seconds after being shown', async () => {
        const wrapper = mount(Toast, { props: { message: 'Saved', show: false } });

        await wrapper.setProps({ show: true });
        vi.advanceTimersByTime(2999);
        expect(wrapper.emitted('hide')).toBeUndefined();

        vi.advanceTimersByTime(1);
        expect(wrapper.emitted('hide')).toHaveLength(1);
    });

    it('emits hide when the close button is clicked', async () => {
        const wrapper = mount(Toast, { props: { message: 'Saved', show: true } });

        await wrapper.get('button').trigger('click');

        expect(wrapper.emitted('hide')).toHaveLength(1);
    });

    it('titles the toast after its type and shows the message', () => {
        const wrapper = mount(Toast, {
            props: { message: 'Category still has 3 products.', show: true, type: 'error' },
        });

        expect(wrapper.text()).toContain('Error');
        expect(wrapper.text()).toContain('Category still has 3 products.');
        expect(wrapper.get('.toast').classes()).toContain('toast-error');
    });
});
