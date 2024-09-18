<template> 
    <Tav/>
    <div class="flex items-center justify-center h-screen">
        <div>
            <form @submit.prevent="submit" class="mx-auto p-4 mt-8">   
                <label for="search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Create Customer</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">

                    </div>
                    <input v-model="form.name" id="search" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Customer Name" required />
                    <button type="submit" :disabled="form.processing" class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Create</button>
                </div>
                <div v-if="form.wasSuccessful" class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                    <span class="font-medium">Customer saved successfully!</span>
                </div>
            </form>


            <section class="mx-auto p-4 mt-6">
                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">
                                    Name
                                </th>
                                <th scope="col" class="px-6 py-3">

                                </th>                        
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="customer in customers.data" :key="customer.id" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4">{{ customer.name }}</td>
                                <td class="px-6 py-4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <nav aria-label="Page navigation example" class="mt-8 mx-auto">
                    <ul class="inline-flex -space-x-px text-sm">
                        <li v-for="(link, index) in customers.links" :key="index" :class="`page-item ${link.active ? 'active' : ''}`">
                            <Link class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                                v-if="link.url !== null"
                                :href="link.url"
                                v-html="link.label">
                            </Link>
                            <div class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                                v-else
                                v-html="link.label">
                            </div>
                        </li>
                    </ul>
                </nav>        
            </section>
        </div>
    </div>

</template>
<script setup>
    import Tav from './Tav.vue'
    import { useForm } from '@inertiajs/vue3'

    const form = useForm({
        name: null
    });

    function submit() {
        form.post('/customer-create', {
            preserveScroll: true,
            onSuccess: () => form.reset('name'),
        });
    }

    const props = defineProps({
        customers: Object
    });
</script>

<script>
    import { Link } from '@inertiajs/vue3'
    export default {
        components: { Link }
    }  
</script>
<style scoped>
</style>