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
                    <Link href="/laundry/drop_off" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Drop Off</Link>
                </div>
            </li>
            <li class="flex items-center">
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <a href="#" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Drop Existing</a>
                </div>
            </li>
        </ol>
    </nav>


    <div class="flex mt-10 justify-center h-screen">
      <div>
          <div class="flex flex-col justify-center gap-4">
            <div class="mb-6">
                <input v-model="input" v-on:keyup.enter="searchCustomer" class="block w-full p-4 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-base focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <ul v-if="result" class="border border-gray-200 bg-gray-100 rounded-lg mt-2 text-lg font-bold">
                <li v-for="res in result" @click="newDrop(res)" class="w-full px-4 py-2 border-gray-400">{{ res.name }}</li>
            </ul>
          </div>
      </div>
    </div>
</template>
    
<script setup>
import { ref } from "vue";
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    customers: Object
});

const form = useForm({
    id: null
});



function newDrop(data) {

    form.id = data.id;
    form.post('/laundry/new_list', {
        preserveScroll: true
    });

}


</script>
  
<script>
    import { Link } from '@inertiajs/vue3'

    export default {
        components: { Link },
        data() {
            return {
                input: "",
                result: Object
            };
        },
        methods: {
            searchCustomer: function(){
                if(this.input.length > 2){
                    this.result = this.customers.filter((datum) =>
                        {
                            if(datum.name){
                                return datum.name.toLowerCase().includes(this.input.toLowerCase());
                            }
                        }
                    );
                }
            }
        }
    }

</script>