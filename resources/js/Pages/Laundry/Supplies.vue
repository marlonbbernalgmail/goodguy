<template>

<nav class="flex p-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="#" >

                </a>
                <Link
                    href="/laundry"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white"
                >
                    <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                    </svg>
                    Home
                </Link> 
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <a href="#" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Supplies</a>
                </div>
            </li>
        </ol>
    </nav>

    <div class="flex items-center justify-center">
        <div>
            <div class="flex flex-col justify-center gap-4 m-4">
                <button class="cuwi_btn1" @click="showAddNewModal">Add new</button>
            </div>
            <section class="max-w-sm mx-auto">
            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Amount
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Type
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Date
                            </th>                         
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="supply in supplies.data" :key="supply.id" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4">{{ supply.amount }}</td>
                            <td class="px-6 py-4">
                                {{ supply.type }}
                            </td>
                            <td class="px-6 py-4">
                                {{ supply.date }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex justify-center mt-6">
                <div class="flex">
                <Link
                    v-if="supplies.prev_page_url"
                    class="flex items-center justify-center px-4 h-10 text-base font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                    :href="supplies.prev_page_url"
                >
                Previous
                </Link>
                <Link
                    v-if="supplies.next_page_url"
                    class="flex items-center justify-center ml-6 px-4 h-10 text-base font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                    :href="supplies.next_page_url"
                >
                    Next
                </Link>
                </div>
            </div>
     
        </section>
        </div>  
    </div>
 

    <dialog id="add_new" class="modal relative p-4 w-full max-w-md max-h-full">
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
                    <div class="flex justify-center">
                        <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">{{ type }}<svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                        </button>
                    </div>

                    <!-- Dropdown menu -->
                    <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
                        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton">
                            <li>
                                <button @click="typeSelected('Gas')"  class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Gas</button>
                            </li>
                            <li>
                                <button @click="typeSelected('Detergent')"  class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Detergent</button>
                            </li>
                            <li>
                                <button @click="typeSelected('Fabcon')" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Fabcon</button>
                            </li>
                            <li>
                                <button @click="typeSelected('Plastic')" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Plastic</button>
                            </li>
                            <li>
                                <button @click="typeSelected('Bleach')" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Bleach</button>
                            </li>
                            <li>
                                <button @click="typeSelected('Rent')" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Rent</button>
                            </li>
                            <li>
                                <button @click="typeSelected('Water Bill')" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Water Bill</button>
                            </li>
                            <li>
                                <button @click="typeSelected('Electric Bill')" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Electric Bill</button>
                            </li>
                            <li>
                                <button @click="typeSelected('Manpower')" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Manpower</button>
                            </li>
                            <li>
                                <button @click="typeSelected('Permits/Taxes')" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Permits/Taxes</button>
                            </li>                  
                        </ul>
                    </div>
                    <div class="mt-4">
                        <label  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Amount</label>
                        <input type="number" v-model="amount" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                    <div class="mt-4 flex justify-center">
                        <button @click="submit" class="cuwi_btn1">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </dialog>
</template> 

<script setup>

    const props = defineProps({
        supplies: Object
    });

</script>
    
<script>
    import { Link, useForm } from '@inertiajs/vue3'
    import { initFlowbite } from 'flowbite'

    export default {
        components: { Link },
        data() {
            return {
                type: 'Expense Type',
                amount: 0
            }
        },
        methods: {
            showAddNewModal: function () {
                this.type = 'Expense Type';
                this.amount = 0;
                add_new.showModal();
            },
            typeSelected: function(type) {
                this.type = type;
            },
            submit: function () {
                if(this.type != 'Expense Type') {
                        const form = useForm({
                        type: this.type,
                        amount: this.amount
                    });
                    form.post('/laundry/supplies/add', {
                        preserveScroll: true,
                        onSuccess: function(){
                            add_new.close();
                        },
                    });
                }else {
                    alert('Supplies type is invalid!');
                }
            }
        },
        mounted() {
            initFlowbite();
        }        
    }

</script>