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
            <nav aria-label="Page navigation example" class="mt-8 mx-auto">
                <ul class="inline-flex -space-x-px text-sm">
                    <li v-for="(link, index) in products.links" :key="index" :class="`page-item ${link.active ? 'active' : ''}`">
                        <Link class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                            v-if="link.url !== null"
                            :href="link.url"
                            v-html="link.label">
                        </Link>
                        <div class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                            v-else
                            v-html="link.label">
                        </div>
                    </li>
                </ul>
            </nav>        
        </section>        
    </section>

</template>
<script setup>
    import Tav from '../Tav.vue'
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