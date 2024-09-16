<template>
    <Tav/>
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <Back/>
    </div>
    

    <section class="grid place-items:center mt-6">
        <form @submit.prevent="submit" class="mx-auto p-4 mt-8">   
            <button type="submit" :disabled="form.processing" class="px-6 py-3.5 text-base font-medium text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Generate New Batch</button>
            <div v-if="form.wasSuccessful" class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                <span class="font-medium">batch generated successfully!</span>
            </div>
        </form>

        <section class="mx-auto p-4 mt-6">
            <div class="w-50 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <Link v-for="batch in batches" :key="batch.id" 
                    as="button" type="button" :href="'/batch?id=' + batch.id"
                    class="w-full px-4 py-2 text-xl text-left rtl:text-right border-b border-gray-200 cursor-pointer hover:bg-gray-100 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:border-gray-600 dark:hover:bg-gray-600 dark:hover:text-white dark:focus:ring-gray-500 dark:focus:text-white">
                    {{ batch.name }}
                </Link>            
            </div>
        </section>
    </section>
</template>
<script setup>
    import Back from '../Back.vue'
    import Tav from '../Tav.vue'
    import { useForm } from '@inertiajs/vue3'

    const form = useForm({

    });

    function submit() {
        form.post('/batch-create', {
            preserveScroll: true,
        });
    }

    const props = defineProps({
        batches: Object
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
