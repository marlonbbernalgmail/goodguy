<template> 

    <div class="flex items-center justify-center h-screen">
      <div>
          <div class="flex flex-col justify-center gap-4">
            pick up
          </div>
      </div>
    </div>
</template> 
    
<script setup>
    import { useForm } from '@inertiajs/vue3'

    const form = useForm({
        name: null
    });

    function submit() {
        form.post('/laudry/create_customer', {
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