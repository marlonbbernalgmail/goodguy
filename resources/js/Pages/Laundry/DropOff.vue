<template> 

    <div class="flex items-center justify-center h-screen">
      <div>
          <div class="flex flex-col justify-center gap-4">
            <Link
                href="/laundry/drop_new"
                class="cuwi_btn1"
            >New
            </Link>
                <button class="cuwi_btn1">
                    Existing
                </button>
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