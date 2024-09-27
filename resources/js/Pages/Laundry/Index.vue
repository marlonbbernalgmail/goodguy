<template> 

    <div class="flex items-center justify-center h-screen">
      <div>
          <div class="flex flex-col justify-center gap-4">
            <Link
                as="button"
                href="/laundry/drop_off"
                class="cuwi_btn1"
            >Drop Off
            </Link>
            <Link
                href="/laundry/pick_up"
                class="cuwi_btn1"
            >Pick up
            </Link>
          </div>
      </div>
    </div>
</template> 
    
    
<script>
    import { Link } from '@inertiajs/vue3'

    export default {
        components: { Link }
    }

</script>