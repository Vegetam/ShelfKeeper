<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import ProductForm from './ProductForm.vue';
import { ref } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';

const confirmingDelete = ref(false)
const deleting = ref(false)

const deleteProduct = () => {
    router.delete(route('products.destroy', props.product.id), {
        onStart: () => { deleting.value = true },
        onFinish: () => {
            deleting.value = false
            confirmingDelete.value = false
        },
    })
}

const props = defineProps({
    categories: {
        type: Array,
        required: true
    },
    product: {
        type: Object,
        required: true
    }
})

const form = useForm({ ...props.product, category_id: props.product.category.id })

const update = () => {
    form.put(route('products.update', form.id), {
        onSuccess: () => form.reset()
    })
}
</script>

<template>
    <Head title="Edit Product" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
                <Link :href="route('products.index')" class="font-medium rounded-md text-sm px-5 py-2.5 text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200">Manage products</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center justify-center">
                    <div class="relative w-full max-w-2xl max-h-full">
                        <ProductForm :form="form" :categories="categories" @submit="update">
                            <div class="flex items-center justify-between">
                                <div class="space-x-2">
                                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Update</button>
                                    <Link :href="route('products.index')" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5">Cancel</Link>
                                </div>
                                <a href="#" class="font-medium text-red-600 hover:underline" @click.prevent="confirmingDelete = true">Delete</a>
                            </div>
                        </ProductForm>
                    </div>
                </div>
            </div>
        </div>
        <ConfirmDialog
            :show="confirmingDelete"
            :title="'Delete “' + product.name + '”?'"
            message="This product will be permanently deleted."
            confirm-label="Delete product"
            :processing="deleting"
            @confirm="deleteProduct"
            @close="confirmingDelete = false" />
    </AuthenticatedLayout>
</template>