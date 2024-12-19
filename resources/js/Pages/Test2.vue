<template>
    <div class="receipt-container">
      <!-- Floating Buttons -->
      <div class="floating-buttons">
        <button class="floating-button save" @click="checkoutModal">checkout</button>
        <button class="floating-button print" @click="handleClick('Print')">Print</button>
        <button class="floating-button reset" @click="handleClick('Reset')">Reset</button>
      </div>
  
      <!-- Header Section -->
      <div class="receipt-header">
        <h1 class="store-name">My Grocery Store</h1>
        <p class="store-details">
          123 Grocery Lane<br />
          Townsville, TX 54321<br />
          Phone: (123) 456-7890
        </p>
      </div>
  
      <!-- Divider -->
      <hr class="divider" />
  
      <!-- Receipt Details -->
      <div class="receipt-details">
        <p><strong>Receipt #: </strong>{{ receiptNumber }}</p>
        <p><strong>Date: </strong>{{ currentDate }}</p>
        <p><strong>Cashier: </strong>{{ cashierName }}</p>
      </div>
  
      <!-- Divider -->
      <hr class="divider" />
  
      <!-- Items Section -->
      <div class="receipt-items">
        <div v-for="(item, index) in items" :key="index" class="item">
          <div class="item-name">{{ item.name }}</div>
          <div class="item-quantity">{{ item.quantity }} x {{ formatCurrency(item.price) }}</div>
          <div class="item-total">{{ formatCurrency(item.total) }}</div>
        </div>
      </div>
  
      <!-- Divider -->
      <hr class="divider" />
  
      <!-- Totals Section -->
      <div class="receipt-totals">
        <div class="total-row">
          <span>Subtotal:</span>
          <span>{{ formatCurrency(subtotal) }}</span>
        </div>
        <div class="total-row">
          <span>Tax (5%):</span>
          <span>{{ formatCurrency(tax) }}</span>
        </div>
        <div class="total-row total-grand">
          <span>Total:</span>
          <span>{{ formatCurrency(grandTotal) }}</span>
        </div>
      </div>
  
      <!-- Footer Section -->
      <div class="receipt-footer">
        <p>Thank you for shopping with us!</p>
        <p>Visit again!</p>
      </div>
    </div>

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

  </template>
  
  <script>

    import { initFlowbite } from 'flowbite'

  export default {
    data() {
      return {
        receiptNumber: "12345",
        currentDate: new Date().toLocaleString(),
        cashierName: "John Doe",
        items: [
          { name: "Apple", quantity: 2, price: 0.5, total: 1.0 },
          { name: "Banana", quantity: 5, price: 0.3, total: 1.5 },
          { name: "Milk", quantity: 1, price: 2.0, total: 2.0 },
        ],
      };
    },
    computed: {
      subtotal() {
        return this.items.reduce((sum, item) => sum + item.total, 0);
      },
      tax() {
        return this.subtotal * 0.05;
      },
      grandTotal() {
        return this.subtotal + this.tax;
      },
    },
    methods: {
      formatCurrency(amount) {
        return `$${amount.toFixed(2)}`;
      },
      handleClick(action) {
        alert(`${action} button clicked!`);
      },
        checkoutModal: function(){
            setTimeout(() => {
                    this.$refs.receivedAmount.focus();
            }, 10);
            checkoutModal.showModal();
        },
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
  
  /* Floating Buttons */
  .floating-buttons {
    position: absolute;
    top: 20px;
    right: -100px;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  
  .floating-button {
    width: 80px;
    padding: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
  }
  
  .floating-button:hover {
    background-color: #0056b3;
    transform: scale(1.1);
  }
  
  .save {
    background-color: #28a745; /* Green */
  }
  
  .save:hover {
    background-color: #218838;
  }
  
  .print {
    background-color: #ffc107; /* Yellow */
  }
  
  .print:hover {
    background-color: #e0a800;
  }
  
  .reset {
    background-color: #dc3545; /* Red */
  }
  
  .reset:hover {
    background-color: #c82333;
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
  
  /* Items */
  .receipt-items {
    text-align: left;
    margin-bottom: 10px;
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
  </style>
  