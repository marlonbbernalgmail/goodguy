<template> 
    <div class="flex justify-center mt-6">
        <router-link 
        :to="{ name: 'vue.delivery.main' }"
        class="cuwi_btn1"
        >
        Back
        </router-link>
    </div>
    <div class="flex justify-center mt-6">
        <div class="flex items-center justify-center p-5">
            <div class="rounded bg-gray-200 p-5">
                <div class="flex">

                <input type="text" class="w-full max-w-[160px] bg-white pl-2 text-base font-semibold outline-0" placeholder="Customer Name" id="">
                <input type="button" value="Save" class="bg-blue-500 p-2 rounded-tr-lg rounded-br-lg text-white font-semibold hover:bg-blue-800 transition-colors">
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    export default {
        
    }
</script>  