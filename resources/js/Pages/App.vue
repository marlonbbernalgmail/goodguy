<template> 
<Tav/>

<div class="flex items-center justify-center h-screen">
  <div>
      <div class="flex flex-col justify-center gap-4">
        <Link
            href="/"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold text-center py-2 px-4 rounded"
        >Home
        </Link>
        <Link
            as="button"
            href="/delivery"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold text-center py-2 px-4 rounded"
        >Delivery
        </Link>
      </div>
  </div>
</div>



</template> 


<script>
    import { Link } from '@inertiajs/vue3'
    import Tav from './Tav.vue'

    export default {
        components: { Link,Tav }
    }

</script>