<template>

    <nav class="flex p-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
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
            <li class="inline-flex items-center">
                <Link
                    href="/grocery/inventory"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white"
                >
                <svg class="rtl:rotate-180 block w-3 h-3 mx-1 text-gray-400 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                    Inventory
                </Link> 
            </li>
        </ol>
    </nav>

    <div class="flex items-center justify-center h-screen">
        <div>
          <div class="flex flex-col justify-center gap-4">
            <div>
                <label  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Enter Barcode</label>
                <input type="text" v-model="bcode" v-on:keyup.enter="submitBcode" ref='focusMe' class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
          </div>
      </div>
    </div>
</template> 
    
    
<script>
    import { Link, useForm } from '@inertiajs/vue3'

    export default {
        components: { Link },
        mounted () {
            setTimeout(() => {
                this.$refs.focusMe.focus();
            }, 10);

        },
        data() {
            return {
                bcode: ""
            };
        },
        methods: {
            submitBcode: function () {

                if(this.bcode == ""){
                    return false;
                }

                const form = useForm({
                    'barcode' : this.bcode
                });

                form.post('/grocery/inventory/get_or_create', {
                    preserveScroll: true
                });

            },           
        }
    }

</script>