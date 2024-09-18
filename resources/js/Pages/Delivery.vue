<template> 
<Tav/>

<div class="flex items-center justify-center h-screen">
  <div>
      <div class="flex flex-col justify-center gap-4">
        <Link as="button" type="button" href="/customer-create" 
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Create Customer
        </Link>
        <Link as="button" type="button" href="/batches" 
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Batch
        </Link>
        <Link 
            as="button" type="button" href="/delivery-products" 
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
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