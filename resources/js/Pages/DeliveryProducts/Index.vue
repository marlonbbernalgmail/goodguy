<template> 
    <Back/>
    <section class="mt-8">
        <form @submit.prevent="submit" class="max-w-sm mx-auto">
            <div class="mb-5">
                <label for="product_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Product Name</label>
                <input v-model="form.product_name" type="text" id="product_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required />
            </div>
            <div class="mb-5">
                <label for="pick_up_price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pick up Price</label>
                <input v-model="form.pick_up_price" type="number" id="pick_up_price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required />
            </div>
            <div class="mb-5">
                <label for="delivery_price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Delivery Price</label>
                <input v-model="form.delivery_price" type="number" id="delivery_price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required />
            </div>
            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
        </form>
        <div v-if="form.wasSuccessful" class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 max-w-sm mx-auto" role="alert">
            <span class="font-medium">Product saved successfully!</span>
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
                            <td class="px-6 py-4"></td>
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

    <Tav/>
</template>
<script setup>
    import Back from '../Back.vue'
    import Tav from '../Tav.vue'
    import { useForm } from '@inertiajs/vue3'

    const form = useForm({
        product_name: null,
        pick_up_price: null,
        delivery_price: null
    });

    const props = defineProps({
        products: Object
    });

    function submit() {
        form.post('/delivery-product-create', {
            preserveScroll: true,
            onSuccess: () => form.reset(),
        });
    }
</script>

<script>
    import { Link } from '@inertiajs/vue3'
    export default {
        components: { Link }
    }  
</script>