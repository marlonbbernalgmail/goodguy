<template> 
<Tav/>

<div class="flex items-center justify-center h-screen">
  <div>
      <div class="flex flex-col justify-center gap-4">
        <Link as="button" type="button" href="/customer-create" 
            class="cuwi_btn1">
            Create Customer
        </Link>
        <Link as="button" type="button" href="/batches" 
            class="cuwi_btn1">
            Batch
        </Link>
        <Link 
            as="button" type="button" href="/delivery-products" 
            class="cuwi_btn1">
            Products
        </Link>
      </div>
  </div>
</div>

</template>

<script>

    import { Link } from '@inertiajs/vue3'
    import Tav from './Tav.vue'

    export default {
        components: { Link,Tav },
        mounted(){

        }
    }
</script>