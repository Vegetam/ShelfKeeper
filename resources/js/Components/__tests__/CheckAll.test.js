import { describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import CheckAll from '../CheckAll.vue';

const rows = [{ id: 1 }, { id: 2 }];

describe('CheckAll', () => {
    it('is unchecked when the list is empty', () => {
        const wrapper = mount(CheckAll, { props: { rows: [], modelValue: [] } });

        expect(wrapper.get('input').element.checked).toBe(false);
    });

    it('is checked only when every row is selected', async () => {
        const wrapper = mount(CheckAll, { props: { rows, modelValue: [1] } });
        expect(wrapper.get('input').element.checked).toBe(false);

        await wrapper.setProps({ modelValue: [1, 2] });
        expect(wrapper.get('input').element.checked).toBe(true);
    });

    it('selects every row id when ticked and clears them when unticked', async () => {
        const wrapper = mount(CheckAll, { props: { rows, modelValue: [] } });

        await wrapper.get('input').setValue(true);
        expect(wrapper.emitted('update:modelValue').at(-1)).toEqual([[1, 2]]);

        await wrapper.get('input').setValue(false);
        expect(wrapper.emitted('update:modelValue').at(-1)).toEqual([[]]);
    });
});
