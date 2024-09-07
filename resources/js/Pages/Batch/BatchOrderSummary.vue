<template> 
    <Back/>
    <section class="grid place-items:center mt-6">
        <h3 class="text-2xl font-bold dark:text-white mx-auto">{{batch_name}}</h3>
        <div class="p-8 mt-6">
            <h2 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">Batch Order Summary:</h2>
            <ol class="max-w-md space-y-1 text-gray-500 list-decimal list-inside dark:text-gray-400">
                <li v-for="(order, index) in summaries" :key="order.id">
                    <span class="font-semibold text-gray-900 dark:text-white">{{ index }}</span> with order of  <span class="font-semibold text-gray-900 dark:text-white">{{ order.reduce((n, {qty}) => n + qty, 0) }}</span> case
                </li>
                <li >
                    <span class="font-semibold text-green-600 dark:text-white">Total Amount</span> : <span class="font-semibold text-red-600 dark:text-white">{{ grand_total }}</span>
                </li>
            </ol>            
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
        orders: Object,
        batch_name : String
    });


</script>

<script>
    import { Link } from '@inertiajs/vue3'
    export default {
        components: { Link },
        data() {
            return {
                summaries : null,
                grand_total : null
            }
        },
        mounted() {
            
            this.summaries = Object.groupBy(this.orders, ({ product_name }) => product_name)
            this.grand_total = this.orders.reduce((n, {sub_total}) => n + sub_total, 0)
        },
    }  
</script>