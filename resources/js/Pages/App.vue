<template> 
<Tav/>

<div class="flex items-center justify-center h-screen">
  <div>
      <div class="flex flex-col justify-center gap-4">
        <Link
            as="button"
            href="/delivery"
            class="cuwi_btn1"
        >Delivery
        </Link>
        <Link
            href="/laundry"
            class="cuwi_btn1"
        >Laundry
        </Link>
        <Link
            href="/grocery"
            class="cuwi_btn1"
        >Grocery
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