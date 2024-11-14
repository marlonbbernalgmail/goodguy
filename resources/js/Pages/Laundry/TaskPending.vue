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
                    <Link href="/laundry/task" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Task</Link>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <a href="#" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Pending</a>
                </div>
            </li>
        </ol>
    </nav>

    <div class="flex items-center justify-center h-screen">
      <div>
          <div class="flex flex-col justify-center gap-4">
            <div class="mb-3">
                <label class="block pr-4 text-sm font-medium text-gray-900 dark:text-white ">Pending Tasks w({{ wash }}) d({{ dry }}) f({{ fold }})</label>
            </div>
            <div class="mb-2">
                <ul class="max-w-md space-y-2 text-gray-500 list-inside dark:text-gray-400">
                    <li class="flex items-center" v-for="list in lists" @click="setStatus(list)" >
                        <svg class="w-3.5 h-3.5 me-2 text-green-500 dark:text-green-400 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                        </svg>
                        {{ list.name }} | w{{ list.wash }} | d{{ list.dry }} | f{{ list.fold }} | de{{ list.detergent }} | fa{{ list.fabcon }} | bl{{ list.bleach }}
                    </li>
                </ul>
            </div>
          </div>
      </div>
    </div>

    <dialog id="set_status" class="modal relative p-4 w-full max-w-md max-h-full">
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
                    <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">Set Status<svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                    </button>

                    <!-- Dropdown menu -->
                    <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
                        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton">
                            <li>
                                <button @click="clickedStatus('ongoing')" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Ongoing</button>
                            </li>
                            <li>
                                <button @click="deleteRecord" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Delete</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </dialog>
</template> 
    
<script setup>
import { computed } from 'vue'
import { initFlowbite } from 'flowbite'

const props = defineProps({
    lists: Object
});

const wash = computed(() => {
    var count = 0;
    props.lists.forEach((list) => {
        count += list.wash;
    });
    return count;
})

const dry = computed(() => {
    var count = 0;
    props.lists.forEach((list) => {
        count += list.dry;
    });
    return count;
})

const fold = computed(() => {
    var count = 0;
    props.lists.forEach((list) => {
        count += list.fold;
    });
    return count;
})

</script>

<script>
    import { Link } from '@inertiajs/vue3'
    import { router, useForm } from '@inertiajs/vue3'

    export default {
        components: { Link },
        data() {
            return {
                wash : 0,
                set_status_data : null
            } 
        },
        methods: {
            setStatus: function (list) {
                this.set_status_data = list.id;
                set_status.showModal();
            },
            clickedStatus: function (status) {

                const form = useForm({
                    id: this.set_status_data,
                    status: status
                });

                form.post('/laundry/set_status', {
                    preserveScroll: true,
                    onSuccess: () => router.reload({ only: ['lists'] })
                });
                set_status.close();                
            },
            deleteRecord: function(){
                const form = useForm({
                    id: this.set_status_data
                });
                form.post('/laundry/delete_record', {
                    preserveScroll: true,
                    onSuccess: () => router.reload({ only: ['lists'] })
                });
                set_status.close();               
            }
        },
        mounted() {
            initFlowbite();
        }
    }

</script>