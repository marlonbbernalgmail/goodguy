<template> 
    <div class="flex justify-center mt-6">
        <router-link 
        :to="{ name: 'vue.main' }"
        class="cuwi_btn1"
        >
        Back
        </router-link>
    </div>
    <div class="flex justify-center mt-6">
        <router-link 
        :to="{ name: 'vue.delivery.new.batch' }"
        class="cuwi_btn1"
        >
        New Batch
        </router-link>        
    </div>
    <div class="flex justify-center mt-6">
        <router-link 
        :to="{ name: 'vue.delivery.new.customer' }"
        class="cuwi_btn1"
        >
        New Customer
        </router-link>        
    </div>
</template>
<script>
    export default {
        
    }
</script>  