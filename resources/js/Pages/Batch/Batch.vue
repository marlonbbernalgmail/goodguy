<template> 
    <Back/>

    <section class="grid place-items:center mt-6">
        <h3 class="text-2xl font-bold dark:text-white mx-auto">{{batch.name}}</h3>
        <div class="mx-auto mt-6">
            <details class="dropdown">
                <summary class="btn m-1 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                    Add Customer
                    <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </summary>
                <ul class="menu dropdown-content w-48 text-sm font-medium text-gray-900 bg-white border border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <li v-for="customer in customers" :key="customer.id" class="w-full px-4 py-2 border-b border-gray-200 dark:border-gray-600">
                        <Link
                            class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                            href="/batch-add-customer"
                            as="button"
                            method="post" 
                            :data="{ customer_id: customer.id, batch_id : batch.id, customer_name : customer.name }"
                        >
                            {{ customer.name }}
                        </Link>
                    </li>
                </ul>
            </details>
        </div>
        <div class="mx-auto mt-6 flex flex-col">
            <Link 
                v-for="bc in batch_customers" 
                :key="bc.id" 
                as="button" type="button" :href="'/create-order?id=' + bc.id + '&batch_name=' + batch.name + '&customer_name=' + bc.customer_name"
                class="text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">{{ bc.customer_name }}</Link>
            <Link
                as="button" type="button" :href="'/batch-order-summary?id=' + batch.id + '&batch_name=' + batch.name"
                class="px-6 py-3.5 text-base font-medium text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
            >
             Batch Order Summary
            </Link>
        </div>
    </section>

    <Tav/>
</template>
<script setup>
    import Back from '../Back.vue'
    import Tav from '../Tav.vue'
    import { useForm } from '@inertiajs/vue3'

    const form = useForm({

    });

    const props = defineProps({
        batch: Object,
        customers : Object,
        batch_customers : Object
    });


</script>

<script>
    import { Link } from '@inertiajs/vue3'
    export default {
        components: { Link }
    }  
</script>

