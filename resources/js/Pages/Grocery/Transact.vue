<template>
    <div class="page-container">
    <div class="barcode-input-container">
        <label for="barcode" class="barcode-label">Scan Barcode:</label>
        <div class="barcode-input-wrapper">
            <input
            type="text"
            id="barcode"
            v-model="bcode"
            v-on:keyup.enter="submitBcode"
            ref="barcodeInput"
            placeholder="Enter or scan barcode"
            class="barcode-input"
            />
        </div>
    </div>

    <div class="floating-scoreboard">
        <h3>Total</h3>
        <h1 class="scoreboard-total">₱{{ grand_total }}</h1>
    </div>

    <div class="floating-item-counter">
        <h3>Items Count</h3>
        <h1 class="counter-total">{{ total_items }}</h1>
    </div> 

    <div class="receipt-container">

        <!-- Floating Buttons -->
        <div class="floating-buttons">
            <Link 
                class="floating-button home"
                href="/grocery"
            >
            <i class="fas fa-home"></i> <!-- Home Icon -->
            </Link>
            <button v-if="status == 'pending'" class="floating-button save" @click="checkoutModal">
                <i class="fas fa-shopping-cart"></i> <!-- Checkout Icon -->
            </button>
            <button v-if="status != 'pending'" class="floating-button print" @click="printReceipt">
                <i class="fas fa-print"></i> <!-- Print Icon -->
            </button>
            <button v-if="status == 'pending'" class="floating-button search" @click="searchModal">
                <i class="fas fa-search"></i> <!-- Search Icon -->
            </button>
            <button v-if="status == 'pending'" class="floating-button tag" @click="tagAs">
                <i class="fas fa-tag"></i> <!-- Tag Icon -->
            </button>
        </div>
  
        <!-- Header Section -->
        <div class="receipt-header">
            <h1 class="store-name">Econosave Minimart</h1>
            <p class="store-details">
                Sitio Paglabas San Pedro<br />
                Morong Rizal
            </p>
        </div>
  
        <!-- Divider -->
        <hr class="divider" />
  
        <!-- Receipt Details -->
        <div class="receipt-details">
            <p><strong>Receipt #: </strong>{{ id }}</p>
            <p><strong>Date: </strong>{{ new Date().toLocaleString() }}</p>
        </div>
  
        <!-- Divider -->
        <hr class="divider" />
  
        <!-- Items Section -->
        <div class="receipt-items">
            <div v-for="order in orders" :key="order.id" class="item" @click="updateOrder(order)">
                <div class="item-name">{{ order.item_name }}</div>
                <div class="item-quantity">{{ order.qty }} x {{ order.unit_price }}</div>
                <div class="item-total">{{ order.sub_total }}</div>
            </div>
        </div>
  
        <!-- Divider -->
        <hr class="divider" />
  
        <!-- Totals Section -->
        <div class="receipt-totals">
            <div class="total-row total-grand">
                <span>Total:</span>
                <span>{{ grand_total }}</span>
            </div>
        </div>
  
        <!-- Footer Section -->
        <div class="receipt-footer">
            <p>Thank you for shopping with us!</p>
            <p>This document is not valid for claim of input tax!</p>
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
</div>

<div class="status-bar">
    <span class="status-text">Last Product: <strong>{{ lastProduct?.item_name || 'None' }}</strong></span>
    <span class="status-text">Price: <strong>₱{{ lastProduct?.item_price?.toFixed(2) || '0.00' }}</strong></span>
    <span class="status-text">Qty: <strong>{{ lastProduct?.qty || '0' }}</strong></span>
</div>

  </template>

<script setup>
    import { computed } from 'vue'

    const props = defineProps({
        id: String,
        status: String,
        items: Object,
        orders: Object,
        tags: Object
    });

    const grand_total = computed(() => {
        var count = 0;
        props.orders.forEach((order) => {
            count += order.sub_total;
        });
        return count.toFixed(2);
    });

    const total_items = computed(() => {
        let itemCount = 0;
        props.orders.forEach((order) => {
            itemCount += order.qty;
        });
        return itemCount;
    });

</script>

  <script>

    import { Link, useForm } from '@inertiajs/vue3'
    import { initFlowbite } from 'flowbite'

    export default {
        components: { Link },
        data() {
            return {

            };
        },
        data() {
            return {
                lastProduct: null,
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

                if (this.bcode.includes('@')) {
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
                    this.lastProduct = data;
                    console.log(this.lastProduct);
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
            // print: function() {
            //     var prtContent = document.getElementById("print");
            //     var WinPrint = window.open('', '', 'left=0,top=0,width=400,height=900,toolbar=0,scrollbars=0,status=0');
            //     WinPrint.document.write(prtContent.innerHTML);
            //     WinPrint.document.close();
            //     WinPrint.focus();
            //     WinPrint.print();
            //     WinPrint.close();
            // },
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
                    this.printReceipt();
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
                this.bcode += bcode;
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
            printReceipt() {
                const printContent = document.querySelector(".receipt-container");
                const printWindow = window.open("", "_blank");
                printWindow.document.open();
                printWindow.document.write(`
                <html>
                    <head>
                    <style>
                        body {
                            margin: 0;
                            padding: 0;
                            font-family: Arial, sans-serif;
                            font-size: 12px;
                            line-height: 1.5;
                        }
                        .receipt-container {
                        width: 57mm; /* Adjust to your printer's paper width */
                        margin: 0 auto;
                        }
                        .divider {
                        border: none;
                        border-top: 1px dashed #000;
                        margin: 5px 0;
                        }
                        .receipt-header, .receipt-footer {
                        text-align: center;
                        }
                        .receipt-items, .receipt-totals, .receipt-details {
                            margin: 10px 0;
                        }

                        @media print {

                        @page {
                            margin: 10px; /* Removes headers and footers by setting margin to zero */
                        }
                        
                        body { margin: 0; }

                        body {
                            margin: 0;
                            padding: 0;
                            font-family: Arial, sans-serif;
                            font-size: 10px;
                            line-height: 1.2;
                        }

                        .receipt-container {
                            width: 57mm; /* Set the width to match the thermal paper */
                            margin: 0 auto;
                            padding: 5px; /* Add some padding for better presentation */
                            box-sizing: border-box; /* Ensure padding doesn't affect the width */
                        }

                        .divider {
                            border: none;
                            border-top: 1px dashed #000;
                            margin: 5px 0;
                        }

                        .receipt-header, .receipt-footer {
                            text-align: center;
                            margin-bottom: 5px;
                        }

                        .receipt-header h1 {
                            font-size: 12px; /* Adjust for smaller paper size */
                            margin: 0;
                        }

                        .receipt-details,
                        .receipt-items,
                        .receipt-totals {
                            margin: 5px 0;
                        }

                        .item {
                            display: flex;
                            justify-content: space-between;
                            margin-bottom: 5px;
                        }

                        .item-name {
                            flex: 2;
                            font-size: 10px; /* Smaller font for item names */
                        }

                        .item-quantity,
                        .item-total {
                            flex: 1;
                            text-align: right;
                            font-size: 10px;
                        }

                        .receipt-totals {
                            font-size: 11px;
                            font-weight: bold;
                        }

                        .floating-buttons,
                        .barcode-input-container,
                        .floating-scoreboard {
                            display: none; /* Hide non-print elements */
                        }
                        }
                    </style>
                    </head>
                    <body onload="window.print(); window.close();">
                    ${printContent.innerHTML}
                    </body>
                </html>
                `);
                printWindow.document.close();
            },
        },

        mounted() {
            // Focus on the barcode input field upon loading the page
            this.$nextTick(() => {
                this.$refs.barcodeInput.focus();
            });
        },
    };
</script>
  
  <style scoped>
  /* Receipt Container */
  .receipt-container {
    width: 700px;
    margin: auto;
    padding: 20px;
    background-color: white;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-family: "Courier New", Courier, monospace;
    font-size: 20px;
    line-height: 1.5;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    text-align: center;
    position: absolute; 
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }
  

  /* Header */
  .receipt-header {
    margin-bottom: 10px;
  }
  
  .store-name {
    font-size: 28px;
    font-weight: bold;
  }
  
  .store-details {
    font-size: 16px;
    color: gray;
  }
  
  /* Divider */
  .divider {
    border: none;
    border-top: 1px dashed #ccc;
    margin: 10px 0;
  }
  
  /* Details */
  .receipt-details {
    text-align: left;
    font-size: 18px;
  }
  
/* Make the receipt-items section scrollable */
.receipt-items {
  max-height: 300px; /* Adjust height as needed */
  overflow-y: auto; /* Enable vertical scrolling */
  padding-right: 10px; /* Add space for scrollbar */
}

/* Optional: Add a scrollbar style for a better look */
.receipt-items::-webkit-scrollbar {
  width: 8px;
}

.receipt-items::-webkit-scrollbar-thumb {
  background-color: #ccc;
  border-radius: 4px;
}
  
  .item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
  }
  
  .item-name {
    flex: 2;
  }
  
  .item-quantity {
    flex: 1;
    text-align: right;
  }
  
  .item-total {
    flex: 1;
    text-align: right;
  }
  
  /* Totals */
  .receipt-totals {
    text-align: right;
    font-size: 18px;
  }
  
  .total-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
  }
  
  .total-grand {
    font-weight: bold;
    font-size: 22px;
  }
  
  /* Footer */
  .receipt-footer {
    margin-top: 10px;
    font-size: 16px;
    color: gray;
  }

  .barcode-input-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 20px;
  font-family: Arial, sans-serif;
}

.barcode-label {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 10px;
  color: #4a4a4a;
}

.barcode-input-wrapper {
    display: flex;
    align-items: center; /* Centers content vertically */
    position: relative;
    width: 300px;
}

.barcode-input {
  width: 100%;
  padding: 10px 40px 10px 15px;
  font-size: 16px;
  border: 2px solid #8a8fcc; /* Match with your theme */
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.barcode-input:focus {
  border-color: #757ab3; /* Slightly darker for focus */
  box-shadow: 0 0 8px rgba(117, 122, 179, 0.5);
  outline: none;
}

.floating-scoreboard {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #8A8FCC;
    color: white;
    padding: 15px 25px;
    border-radius: 12px;
    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
    text-align: center;
    z-index: 1000;
    font-family: "Arial", sans-serif;
    transform: scale(1.25);
}

.floating-scoreboard h3 {
  margin: 0;
  font-size: 22px; /* Increased font size */
  font-weight: normal;
}

/* .scoreboard-total {
  margin: 10px 0 0;
  font-size: 30px; 
  font-weight: bold;
} */

.floating-buttons {
  position: absolute;
  top: 20px;
  right: -100px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.floating-button {
    width: 60px; /* Increase button size */
    height: 60px; /* Adjust height to match */
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: white; /* Set background to white */
    color: #8A8FCC; /* Default icon color */
    border: 2px solid transparent; /* Optional border */
    border-radius: 5px;
    font-size: 30px; /* Icon size */
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease, color 0.3s ease;
}

.floating-button:hover {
    color: #0056b3; /* Darker icon color on hover */
    transform: scale(1.1); /* Slightly enlarge on hover */
}

.floating-scoreboard {
    position: fixed;
    top: 30px;
    right: 30px;
    background-color: #8A8FCC;
    color: white;
    padding: 15px 25px;
    border-radius: 5px;
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    text-align: center;
    z-index: 1000;
    font-family: "Arial", sans-serif;
    transform: scale(1.25);
}

.floating-item-counter {
    position: fixed;
    top: calc(160px + 80px + 15px); /* Adjusted spacing: 20px from top + height of scoreboard (80px) + gap (15px) */
    right: 38px;
    background-color: #8A8FCC;
    color: white;
    padding: 15px 25px;
    border-radius: 5px;
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    text-align: center;
    z-index: 1000;
    font-family: "Arial", sans-serif;
    transform: scale(1.23);
}

.floating-scoreboard h3,
.floating-item-counter h3 {
    margin: 0;
    font-size: 40px;
    font-weight: bold;
}

.scoreboard-total,
.counter-total {
    margin: 10px 0 0;
    font-size: 50px;
    font-weight: bold;
}

.modal-box {
    padding: 20px;
    background-color: #f8f9fa; /* Soft background color */
    border-radius: 12px; /* Smooth rounded corners */
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2); /* Enhanced shadow */
    text-align: center;
}

.modal-box ul {
    padding: 0;
    margin: 0;
    list-style: none; /* Remove bullets */
    max-height: 300px; /* Limit height for scrolling */
    overflow-y: auto; /* Enable scrolling if needed */
}

.modal-box ul li {
    padding: 10px 15px;
    margin: 5px 0;
    background-color: #e9ecef; /* Light gray for list items */
    border: 1px solid #dee2e6; /* Border for separation */
    border-radius: 8px; /* Rounded corners */
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    font-size: 16px;
    font-weight: 500;
    text-align: center;
    color: #495057; /* Neutral text color */
}

.modal-box ul li:hover {
    background-color: #ced4da; /* Darker gray on hover */
    transform: scale(1.05); /* Slightly enlarge on hover */
    color: #212529; /* Darker text color */
}

.modal-box ul li:active {
    background-color: #adb5bd; /* Even darker gray when active */
    transform: scale(1); /* Reset scale */
}

.status-bar {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: #8a8fcc;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 20px;
    font-family: Arial, sans-serif;
    font-size: 16px;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2);
    z-index: 1000;
}

.status-text {
    margin: 0 10px;
}

.status-text strong {
    font-weight: bold;
    color: #ffec99; /* Highlighted text color */
}


</style>
  