<template> 
    <div class="flex items-center justify-center h-screen">
      <div>
          <div class="flex flex-col justify-center gap-4">
            <form @submit.prevent="submit" class="mx-auto p-4 mt-8">   
                <div class="mb-6">
                    <label for="customer_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
                    <input type="text" id="customer_name" v-model="form.name" class="block w-full p-4 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-base focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                </div>
                <div class="mb-6">
                    <label for="customer_contact" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Contact No</label>
                    <input type="text" id="customer_contact" v-model="form.contact" class="block w-full p-4 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-base focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                </div>
                <div class="mb-6 flex justify-center">
                    <button class="cuwi_btn1">Submit</button>
                </div>
            </form>
          </div>
      </div>
    </div>
</template>
    
<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
    name: null,
    contact: null
});

function submit() {
    form.post('/laundry/create_customer', {
        preserveScroll: true
    });
}

</script>
  
<script>
    import { Link } from '@inertiajs/vue3'

    export default {
        components: { Link }
    }

</script>