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
                    <a href="#" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Pick Up</a>
                </div>
            </li>
        </ol>
    </nav>

    <div class="flex items-center justify-center h-screen">
      <div>
          <div class="flex flex-col justify-center gap-4">
            <button
                class="cuwi_btn1"
                @click="clickByName"
            >Name
            </button>
            <button
                class="cuwi_btn1"
                @click="clickByDate"
            >Date
            </button>
          </div>
      </div>
    </div>

    <dialog id="by_name" class="modal relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                    Search Name
                </h3>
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
                    <Search :data="customers" @searchResult="byName($event)"/>
                </div>
            </div>
        </div>
    </dialog>
    <dialog id="by_date" class="modal relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                    Search Date
                </h3>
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
                    <Search :data="dates" @searchResult="byDate($event)"/>
                </div>
            </div>
        </div>
    </dialog>
</template> 
    
<script setup>
    import { useForm, router } from '@inertiajs/vue3'
    import Search from '../Search.vue'

    const props = defineProps({
        customers: Object,
        dates: Object
    });

    const form = useForm({
        name: null
    });

    function submit() {
        form.post('/laudry/create_customer', {
            preserveScroll: true
        });
    }

    function byName(res){
        router.visit('/laundry/pick_up/by_name', {
        method: 'get',
            data: res,
        })
    }

    function byDate(res){
        router.visit('/laundry/pick_up/by_date', {
        method: 'get',
            data: res,
        })
    }

    function clickByName(){
        by_name.showModal();
    }

    function clickByDate(){
        by_date.showModal();
    }
</script>

<script>
    import { Link } from '@inertiajs/vue3'

    
    export default {
        components: { Link }
    }

</script>