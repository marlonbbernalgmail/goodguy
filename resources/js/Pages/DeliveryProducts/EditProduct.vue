<template> 
    <Tav/>
    <div class="flex items-center justify-center h-screen">
        <div>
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
        </div>
    </div>


</template>


<script setup>

    import { useForm } from '@inertiajs/vue3'

    const props = defineProps({
        product: Object
    });

    const form = useForm({
        product_name: props.product.name,
        pick_up_price: props.product.pick_up_price,
        delivery_price: props.product.delivery_price,
        id: props.product.id
    });

    function submit() {
        form.post('/update-delivery-product', {
            preserveScroll: true,
            onSuccess: () => form.reset(),
        });
    }
</script>

<script>
    import { Link, useForm } from '@inertiajs/vue3'
    import Tav from '../Tav.vue'
    export default {
        components: { Link, Tav },
        mounted() {

        }
    }  
</script>