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
                    <a href="#" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Reports</a>
                </div>
            </li>
        </ol>
    </nav>

    <div class="flex items-center justify-center">
        <section class="max-w-sm mx-auto">
            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Batch Date
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Amount
                            </th>                      
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="report in reports.data" :key="report.id" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4">{{ report.batch_date }}</td>
                            <td class="px-6 py-4">
                                {{ report.total }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex justify-center mt-6">
                <div class="flex">
                <Link
                    v-if="reports.prev_page_url"
                    class="flex items-center justify-center px-4 h-10 text-base font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                    :href="reports.prev_page_url"
                >
                Previous
                </Link>
                <Link
                    v-if="reports.next_page_url"
                    class="flex items-center justify-center ml-6 px-4 h-10 text-base font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                    :href="reports.next_page_url"
                >
                    Next
                </Link>
                </div>
            </div>
     
        </section>
    </div>
 


</template> 

<script setup>

    const props = defineProps({
        reports: Object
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