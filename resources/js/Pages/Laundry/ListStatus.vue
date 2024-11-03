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
                    <Link :href="'/laundry/list?list_id=' + list.id" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">List</Link>
                </div>
            </li>
            <li class="flex items-center">
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <a href="#" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Set Status</a>
                </div>
            </li>
        </ol>
    </nav>

    <div v-if="list.status != 'picked up'" class="flex items-center justify-center h-screen">
      <div>
          <div class="flex flex-col justify-center gap-2">
            <div class="mb-4">
                <h3 class="mb-4 font-semibold text-gray-900 dark:text-white">Name: {{ list.name }}</h3>
                <ul class="w-48 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <li class="w-full border-b border-gray-200 rounded-t-lg dark:border-gray-600">
                        <div class="flex items-center ps-3">
                            <input :disabled="list.is_paid == 'true'" @input="hasUpdate = true" v-model="list.is_paid" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                            <label class="w-full py-3 ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Paid</label>
                        </div>
                    </li>
                    <li class="w-full border-b border-gray-200 rounded-t-lg dark:border-gray-600">
                        <div class="flex items-center ps-3">
                            <input @input="hasUpdate = true" type="checkbox" v-model="list.is_picked_up" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                            <label class="w-full py-3 ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Picked up</label>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="mb-3">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Recieved amount</label>
                <input :disabled="list.is_paid == 'true'" @input="hasUpdate = true" v-model="amount_recieved" type="number" class="block w-full p-4 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-base focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <div class="mb-3">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Notes</label>
                <input @input="hasUpdate = true" type="text" v-model="list.notes" class="block w-full p-4 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-base focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <div class="mb-3">
                <div class="flex justify-center">
                    <button v-show="hasUpdate" @click="updateList(list)" class="cuwi_btn1">Update</button>
                </div>  
            </div>                              
          </div>
      </div>
    </div>
    <div v-else class="flex items-center justify-center h-screen">
        <h2>already been picked up</h2>
    </div>
</template>
    
<script setup>
import { useForm } from '@inertiajs/vue3'


const props = defineProps({
    list: Object
});

</script>
  
<script>
    import { Link } from '@inertiajs/vue3'

    export default {
        components: { Link },
        data() {
            return {
                hasUpdate : false,
                amount_recieved: this.list.total
            }
        },
        methods: {
            updateList(list){

                const form = useForm({
                    id: null,
                    is_paid: null,
                    is_picked_up: null,
                    amount_received: null,
                    notes: null
                });

                form.id = list.id
                form.is_picked_up = list.is_picked_up
                form.is_paid = list.is_paid
                form.amount_received = this.amount_recieved
                form.notes = list.notes
                this.hasUpdate = false;
                form.post('/laundry/update_status', {
                    preserveScroll: true,
                });
            }
        }
    }

</script>