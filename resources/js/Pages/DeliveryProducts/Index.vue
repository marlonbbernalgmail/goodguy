<template> 
    <Tav/>
    <section class="mt-8">
        <div class="flex justify-center">
            <ModalCreateProduct/>
        </div>

        <section class="max-w-sm mx-auto mt-10">
            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Product Name
                            </th>
                            <th scope="col" class="px-6 py-3">

                            </th>                        
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="product in products.data" :key="product.id" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4">{{ product.name }}</td>
                            <td class="px-6 py-4">
                                <Link
                                    as="button"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                    :href="'/edit-delivery-product?id=' + product.id"
                                >
                                Edit
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex justify-center mt-6">
                <div class="flex">
                <Link
                    v-if="products.prev_page_url"
                    class="flex items-center justify-center px-4 h-10 text-base font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                    :href="products.prev_page_url"
                >
                Previous
                </Link>
                <Link
                    v-if="products.next_page_url"
                    class="flex items-center justify-center ml-6 px-4 h-10 text-base font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                    :href="products.next_page_url"
                >
                    Next
                </Link>
                </div>
            </div>
     
        </section>        
    </section>

</template>
<script setup>
    import Tav from '../Tav.vue'
    import Pagination from '../Pagination.vue'
    import { initFlowbite } from 'flowbite'
    const props = defineProps({
        products: Object
    });
</script>

<script>
    import { Link } from '@inertiajs/vue3'
    import ModalCreateProduct from './ModalCreateProduct.vue'
    export default {
        components: { Link, ModalCreateProduct },
        mounted() {
            initFlowbite();
        }
    }  
</script>