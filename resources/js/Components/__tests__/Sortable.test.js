import { beforeEach, describe, expect, it, vi } from 'vitest';
import { mount } from '@vue/test-utils';

vi.mock('@inertiajs/vue3', () => ({ router: { get: vi.fn() } }));

import { router } from '@inertiajs/vue3';
import Sortable from '../Sortable.vue';

// Ziggy's global route(): route() returns the router, route(name) returns a URL.
vi.stubGlobal('route', (name) =>
    name === undefined ? { current: () => 'products.index' } : '/products',
);

const clickHeader = async (url) => {
    window.history.pushState({}, '', url);
    const wrapper = mount(Sortable, { props: { name: 'price', label: 'Price' } });
    await wrapper.get('a').trigger('click');
    return router.get.mock.calls.at(-1);
};

describe('Sortable', () => {
    beforeEach(() => router.get.mockClear());

    it('sorts ascending on first click and goes back to the first page', async () => {
        const [url, params] = await clickHeader('/products?page=3&search=mouse');

        expect(url).toBe('/products');
        expect(params).toEqual({ search: 'mouse', sort_by: 'price' });
    });

    it('switches to descending when already sorted ascending', async () => {
        const [, params] = await clickHeader('/products?sort_by=price');

        expect(params).toEqual({ sort_by: '-price' });
    });
});
