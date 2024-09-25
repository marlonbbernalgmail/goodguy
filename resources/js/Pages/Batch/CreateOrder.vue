<template>
    <Tav/>
    <section class="grid place-items:center mt-6">
        <h3 class="text-2xl font-bold dark:text-white mx-auto">{{batch_name}}</h3>
        <h3 class="text-2xl font-bold dark:text-white mx-auto">{{customer_name}}</h3>
        <div class="mx-auto mt-6 flex flex-col">
            <button @click="addOrder()" type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Add Order</button>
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
                        <tr v-for="order in orders" :key="order.id" @click="updateOrder(order)">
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
                    <button @click="updateQtyShowModal" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Update Quantity</button>
                    <button @click="removeOrder" class="w-full mt-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Remove</button>
                </div>
            </div>
        </div>
    </dialog>
    <dialog id="add_order" class="modal relative p-4 w-full max-w-md max-h-full">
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
                    <Search :data="products" @searchResult="setQuantity($event)"/>
                </div>
            </div>
        </div>
    </dialog>
    <dialog id="set_quantity" class="modal relative p-4 w-full max-w-md max-h-full">
        <SetQuantity :data="add_data" :qty="1" @updateQuantity="quantityUpdated($event)"/>
    </dialog>
    <dialog id="update_qty" class="modal relative p-4 w-full max-w-md max-h-full">
        <UpdateQty :data="update_data" @updateQtyRes="updateQtyRes($event)"/>
    </dialog>
</template>
<script setup>
    import Search from '../Search.vue'
    import SetQuantity from '../SetQuantity.vue'
    import UpdateQty from '../UpdateQty.vue'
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
                grand_total : 0,
                add_data : null,
                update_data : {
                    qty : 1
                }
            }
        },
        methods: {
            updateOrder: function (order) {
                this.update_data = order;
                my_modal_2.showModal();
            },
            updateQtyShowModal: function(){
                my_modal_2.close();
                update_qty.showModal();
            },
            updateQtyRes: function(data){
                const form = useForm({
                    qty: data.qty,
                    order_id: data.id,
                    sub_total: data.qty * data.delivery_price,
                    delivery_price : data.delivery_price
                });
                form.post('/delivery-update-qty', {
                    preserveScroll: true,
                    onSuccess: () => this.updateGrandTotal()
                });
            },
            removeOrder: function () {
                const form = useForm({
                    order_id: this.update_data.id,
                });
                form.post('/delivery-delete-order', {
                    preserveScroll: true,
                    onSuccess: () => this.updateGrandTotal()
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
            },
            addOrder: function(){
                add_order.showModal();
            },
            setQuantity(r){
                this.add_data = r;
                add_order.close();
                set_quantity.showModal();
            },
            quantityUpdated(r){
                const form2 = useForm({
                    batch_customer_id: this.batch_customer_id,
                    product_id: null,
                    qty: null
                });
                form2.product_id = r.id;
                form2.qty = r.qty;
                form2.post('/add-customer-order',{
                    preserveScroll: true,
                    onSuccess: () => this.updateGrandTotal()
                });
                add_order.showModal();
            },
            updateGrandTotal() {
                this.grand_total = 0;
                this.orders.forEach( order => {
                    console.log(order.sub_total);
                this.grand_total += order.sub_total;
            })
            }
        },
        mounted() {
            this.updateGrandTotal();
        }
    }  
</script>