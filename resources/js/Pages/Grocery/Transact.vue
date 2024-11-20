<template>

    <nav class="flex p-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="#" >

                </a>
                <Link
                    href="/grocery"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white"
                >
                    <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                    </svg>
                    Home
                </Link> 
            </li>
        </ol>
    </nav>

    <div class="flex items-top justify-center h-screen">
        <div>
            <input type="text" v-model="bcode" v-on:keyup.enter="submitBcode" ref='focusMe' class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            <div id="print" class="bg-white border rounded-lg shadow-lg px-6 py-8 max-w-md mx-auto mt-8">
                <h1 class="font-bold text-2xl my-4 text-center text-blue-600">Econosave Minimart</h1>
                <hr class="mb-2">
                <div class="flex justify-between mb-6">
                    <h1></h1>
                    <div class="text-gray-700">
                        <div>Date: {{ new Date().toLocaleString()}}</div>
                        <div>Invoice #: {{ id }}</div>
                    </div>
                </div>

                <table class="w-full mb-8">
                    <thead>
                        <tr>
                            <th class="text-left font-bold text-gray-700">Description</th>
                            <th class="text-right font-bold text-gray-700">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="order in orders" :key="order.id" class="border-b dark:border-gray-700" @click="updateOrder(order)">
                            <td class="text-left text-gray-700">{{ order.qty }} X {{ order.item_name }} @₱{{ order.unit_price }}</td>
                            <td class="text-right text-gray-700">₱{{ order.sub_total }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-left font-bold text-gray-700">Total</td>
                            <td class="text-right font-bold text-gray-700">₱{{ grand_total }}</td>
                        </tr>
                    </tfoot>
                </table>
                <div class="text-gray-700 mb-2">This document is not valid for claim of input tax!</div>
            </div>
            <button v-if="status == 'pending'" type="button" 
                @click="checkoutModal"
                class="m-2 text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                >
                checkout
            </button>
            <button v-if="status == 'pending'" type="button" 
                @click="searchModal"
                class="m-2 text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                >
                Search
            </button>
            <button v-if="status != 'pending'" type="button" 
                @click="print"
                class="m-2 text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                >
                Print
            </button>
            <button v-if="status == 'pending'" type="button" 
                @click="tagAs"
                class="m-2 text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                >
                Tag as NS
            </button>              
        </div>
    </div>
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
    <dialog id="update_qty" class="modal relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <form method="dialog" class="modal-backdrop">
                    <button @click="closeModal" class="btn">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>                        
                    </button>
                </form>
            </div>
            <div class="modal-box">
                <div class="p-4 md:p-5"> 
                    <label class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Quantity</label>
                    <div class="relative">
                        <input type="number" v-model="update_data.qty" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Quantity" required />
                        <button type="submit" @click="submitUpdateQty" class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Update</button>
                    </div>
                </div>
            </div>
        </div>
    </dialog>
    <dialog id="checkoutModal" class="modal relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <form method="dialog" class="modal-backdrop">
                    <button @click="closeModal" class="btn">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>                        
                    </button>
                </form>
            </div>
            <div class="modal-box">
                <div class="p-4 md:p-5"> 
                    <h1 class="mb-4 text-4xl font-extrabold leading-none tracking-tight text-gray-900 md:text-5xl lg:text-6xl dark:text-white">Total <mark class="px-2 bg-green-400 rounded">₱{{ grand_total }}</mark></h1>
                    <h1 v-if="received_amount > 0" class="mb-4 text-4xl font-extrabold leading-none tracking-tight text-gray-900 md:text-5xl lg:text-6xl dark:text-white">AR: <mark class="px-2 bg-green-300 rounded">₱{{ received_amount }}</mark></h1>
                    <h1 v-if="received_amount > 0" class="mb-4 text-4xl font-extrabold leading-none tracking-tight text-gray-900 md:text-5xl lg:text-6xl dark:text-white">CH: <mark class="px-2 bg-green-200 rounded">₱{{ change }}</mark></h1>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Amount received</label>
                        <input ref="receivedAmount" type="number" v-model="received_amount" v-on:keyup.enter="receivedAmount" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                    <div class="flex items-center">
                        <input v-model="is_print" @change="togglePrint"  type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Print Receipt</label>
                    </div>
                    <div>
                        <button @click="checkout"  class="w-full mt-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Proceed</button>
                    </div>
                </div>
            </div>
        </div>
    </dialog>
    <dialog id="searchModal" class="modal relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <form method="dialog" class="modal-backdrop">
                    <button @click="closeModal" class="btn">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>                        
                    </button>
                </form>
            </div>
            <div class="modal-box">
                <div class="p-4 md:p-5"> 
                    <div>
                        <input type="text" v-model="searchInput" @input="searchItem" ref="searchModal" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                    <div>
                        <ul v-if="searchResult" class="border border-gray-200 bg-gray-100 rounded-lg mt-2 text-lg font-bold">
                            <li v-for="res in searchResult" @click="clickedResult(res.barcode)"  class="w-full px-4 py-2 border-gray-400">[{{ res.item_price }}] {{ res.item_name }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </dialog>
    <dialog id="tagAsModal" class="modal relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <form method="dialog" class="modal-backdrop">
                    <button @click="closeModal" class="btn">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>                        
                    </button>
                </form>
            </div>
            <div class="modal-box">
                <div class="p-4 md:p-5">
                    <ul class="max-w-md space-y-1 text-gray-500 list-disc list-inside dark:text-gray-400">
                        <li v-for="tag in tags" :key="tag" @click="tagAsClicked(tag)">
                            {{ tag }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </dialog>
</template> 

<script setup>
    import { computed } from 'vue'

    const props = defineProps({
        id: String,
        status: String,
        items: Object,
        orders: Object,
        tags: Array
    });

    const grand_total = computed(() => {
        var count = 0;
        props.orders.forEach((order) => {
            count += order.sub_total;
        });
        return count.toFixed(2);
    });

</script>
    
<script>
    import { Link, useForm } from '@inertiajs/vue3'
    import { initFlowbite } from 'flowbite'

    export default {
        components: { Link },
        mounted () {
            setTimeout(() => {
                this.$refs.focusMe.focus();
            }, 10);

        },
        data() {
            return {
                bcode: "",
                change: 0,
                received_amount: "",
                is_print: true,
                update_data: {

                },
                searchInput: "",
                searchResult: {}
            };
        },
        methods: {
            submitBcode: function () {

                if(this.bcode == ""){
                    this.submitFailed();
                    return false;
                }

                var bcode = this.bcode;
                var qty = 1;

                if (this.bcode.includes('x')) {
                    var resultArr = this.bcode.split('@');
                    bcode = resultArr[1];
                    if(this.isValidNumber(resultArr[0])){
                        qty = resultArr[0];
                    }
                }

                let result = this.items.filter((item) => item.barcode == bcode);

                if(typeof result[0] !== 'undefined'){
                    let data = result[0];
                    data.transaction_id = this.id;
                    data.qty = qty;
                    const form = useForm(data);                
                    form.post('/grocery/transact_add', {
                        preserveScroll: true,
                        onSuccess: () => this.submitSuccess()
                    });
                }else{
                    this.submitFailed();
                } 
            },
            isValidNumber: function(value) {
                return !isNaN(value) && isFinite(parseFloat(value));
            },
            submitFailed: function(){
                this.bcode = "";
                var audio = new Audio('/beep-10.mp3');
                audio.play();
            },
            submitSuccess: function() {
                var snd = new Audio("/collect-5930.mp3");  
                snd.play();
                this.bcode = "";
            },
            print: function() {
                var prtContent = document.getElementById("print");
                var WinPrint = window.open('', '', 'left=0,top=0,width=400,height=900,toolbar=0,scrollbars=0,status=0');
                WinPrint.document.write(prtContent.innerHTML);
                WinPrint.document.close();
                WinPrint.focus();
                WinPrint.print();
                WinPrint.close();
            },
            updateOrder: function (order) {
                this.update_data = order;
                my_modal_2.showModal();
            },
            updateQtyShowModal: function(){
                my_modal_2.close();
                update_qty.showModal();
            },
            submitUpdateQty: function(){
                this.update_data.sub_total = this.update_data.unit_price * this.update_data.qty;
                const form = useForm(this.update_data);                
                form.post('/grocery/transact_qty', {
                    preserveScroll: true,
                    onSuccess: () => {
                        this.submitSuccess();
                        update_qty.close();
                    }
                });
            },
            removeOrder: function(){
                const form = useForm(this.update_data);                
                form.post('/grocery/transact_remove', {
                    preserveScroll: true,
                    onSuccess: () => {
                        this.submitSuccess();
                        my_modal_2.close();
                    }
                });
            },
            checkoutModal: function(){
                setTimeout(() => {
                    this.$refs.receivedAmount.focus();
                }, 10);
                checkoutModal.showModal();
            },
            searchModal: function(){
                setTimeout(() => {
                    this.$refs.searchModal.focus();
                }, 10);
                searchModal.showModal();
            },
            receivedAmount: function(){
                var count = 0;
                this.orders.forEach((order) => {
                    count += order.sub_total;
                });
                var amount = this.received_amount - count.toFixed(2);
                this.change = amount.toFixed(2);
            },
            checkout: function(){

                let total = 0;
                let mark_up = 0;

                this.orders.forEach((order) => {
                    total += order.sub_total;
                    mark_up += order.mark_up * order.qty;
                });

                if(this.is_print){
                    this.print();
                }

                const form = useForm({
                    transaction_id: this.id,
                    total: total,
                    mark_up: mark_up
                });                
                form.post('/grocery/checkout', {
                    preserveScroll: true
                });
            },
            togglePrint: function(event){
                this.is_print = event.target.checked;
            },
            searchItem: function(){
                if(this.searchInput.length > 2){
                    this.searchResult = this.items.filter((datum) =>
                        {
                            if(datum.item_name){
                                return datum.item_name.toLowerCase().includes(this.searchInput.toLowerCase());
                            }
                        }
                    );
                }
            },
            clickedResult: function(bcode)
            {
                this.bcode = bcode;
                this.submitBcode();
                searchModal.close();
            },
            tagAs: function()
            {
                tagAsModal.showModal();
            },
            tagAsClicked: function(tag){
                let total = 0;
                let mark_up = 0;

                this.orders.forEach((order) => {
                    total += order.sub_total;
                    mark_up += order.mark_up * order.qty;
                });

                const form = useForm({
                    transaction_id: this.id,
                    total: total,
                    mark_up: mark_up,
                    tag: tag
                });

                form.post('/grocery/tag_as', {
                    preserveScroll: true
                });
 
            },
            mounted() {
                setTimeout(() => {
                    initFlowbite();
                }, 20);
            } 
        },
    }

</script>