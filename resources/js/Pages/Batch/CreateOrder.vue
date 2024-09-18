<template>
    <Tav/>
    <section class="grid place-items:center mt-6">
        <h3 class="text-2xl font-bold dark:text-white mx-auto">{{batch_name}}</h3>
        <h3 class="text-2xl font-bold dark:text-white mx-auto">{{customer_name}}</h3>
        <div class="mx-auto mt-6 flex flex-col">
            <details class="dropdown">
                <summary class="btn m-1 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                    Add Order
                    <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </summary>
                <ul class="z-20 menu dropdown-content w-48 text-sm font-medium text-gray-900 bg-white border border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <li v-for="product in products" :key="product.id" class="w-full px-4 py-2 border-b border-gray-200 dark:border-gray-600">
                        <Link
                            class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white"
                            href="/add-customer-order"
                            as="button"
                            method="post"
                            :data="{ batch_customer_id: batch_customer_id, product_id : product.id }"
                        >
                            {{ product.name }}
                        </Link>
                    </li>
                </ul>
            </details>
        </div>

        <div class="flex flex-col items-center justify-center mt-6 p-5">

            <div id="print" class="bg-white border rounded-lg shadow-lg px-6 py-8 max-w-md mx-auto mt-8">
                <h3 class="font-bold text-xl my-4 text-center text-blue-600">Econosave Minimart</h3>
                <hr class="mb-2">
                <div class="flex justify-between mb-6">
                    <div class="text-gray-700">
                        <div class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">{{ customer_name }}</div>
                        <div>{{ new Date().toLocaleString()}}</div>
                    </div>
                </div>
                <table class="w-full mb-8">
                    <thead>
                        <tr>
                            <th class="text-left text-sm font-bold text-gray-700">Description</th>
                            <th class="text-right text-sm font-bold text-gray-700">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="order in orders" :key="order.id" @click="updateQty(order)">
                            <td class="text-left text-gray-700">
                                {{ order.product_name }} x {{ order.qty }}
                            </td>
                            <td class="text-right text-gray-700">₱{{ order.delivery_price * order.qty }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-left text-sm font-bold text-gray-700">Total</td>
                            <td class="text-right text-sm font-bold text-gray-700">₱{{ grand_total }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <button type="button" 
                @click="print"
                class="w-20 m-4 text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                >
                Print
            </button>  

          
        </div>

    </section>


    <dialog id="my_modal_2" class="modal relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <form method="dialog" class="modal-backdrop">
                    <button class="btn">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>                        
                    </button>
                </form>
            </div>
            <div class="modal-box">
                <div class="p-4 md:p-5">
                    <form class="space-y-4" @submit.prevent="submit">
                        <div>
                            <label for="qty" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Qty</label>
                            <input type="number" step="0.5" name="qty"  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" v-model="qty" required />
                            <input type="hidden" name="order_id" v-model="order_id">
                            <input type="hidden" name="sub_total" v-model="sub_total">
                            <input type="hidden" name="delivery_price" v-model="delivery_price">
                        </div>
                        <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </dialog>
</template>
<script setup>
    import Back from '../Back.vue'
    import Tav from '../Tav.vue'
    import { useForm } from '@inertiajs/vue3'

    const props = defineProps({
        batch_name : String,
        customer_name : String,
        batch_customer_id : String,
        products : Object,
        orders: Object
    });


</script>

<script>
    import { Link } from '@inertiajs/vue3'
    export default {
        components: { Link },
        data() {
            return {
                qty: null,
                order_id: null,
                sub_total: null,
                delivery_price : null,
                grand_total : 0
            }
        },
        methods: {
            updateQty: function (order) {
                this.qty = order.qty;
                this.order_id = order.id;
                this.delivery_price = order.delivery_price;
                my_modal_2.showModal();
            },
            submit: function () {
                const form = useForm({
                    qty: this.qty,
                    order_id: this.order_id,
                    sub_total: this.qty * this.delivery_price 
                });
                form.post('/delivery-update-qty', {
                    preserveScroll: true
                });
                my_modal_2.close();              
            },
            print() {
                var prtContent = document.getElementById("print");
                var WinPrint = window.open('', '', 'left=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0');
                WinPrint.document.write(prtContent.innerHTML);
                WinPrint.document.close();
                WinPrint.focus();
                WinPrint.print();
                WinPrint.close();
            }
        },
        mounted() {
            this.orders.forEach( order => {
                this.grand_total += order.sub_total;
            })
        },
        watch: {
            orders: {
                handler: function (val, oldVal) {
                    this.orders.forEach( order => {
                        this.grand_total += order.sub_total;
                    })
                },
                deep: true,
            },
        },
    }  
</script>