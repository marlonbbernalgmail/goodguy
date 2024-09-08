<template> 
<section class="flex flex-row min-h-screen justify-center items-center">
    <div class="w-48 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        <Link as="button" type="button" href="/customer-create" class="block w-full px-4 py-2 text-white bg-blue-700 border-b border-gray-200 rounded-t-lg cursor-pointer dark:bg-gray-800 dark:border-gray-600">
            Create Customer
        </Link>
        <Link as="button" type="button" href="/batches" class="block w-full px-4 py-2 border-b border-gray-200 cursor-pointer hover:bg-gray-100 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:border-gray-600 dark:hover:bg-gray-600 dark:hover:text-white dark:focus:ring-gray-500 dark:focus:text-white">
            Batch
        </Link>
        <Link 
            as="button" type="button" href="/delivery-products" 
            class="block w-full px-4 py-2 border-b border-gray-200 cursor-pointer hover:bg-gray-100 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:border-gray-600 dark:hover:bg-gray-600 dark:hover:text-white dark:focus:ring-gray-500 dark:focus:text-white">
            Products
        </Link>
        <a href="#" class="block w-full px-4 py-2 rounded-b-lg cursor-pointer hover:bg-gray-100 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:border-gray-600 dark:hover:bg-gray-600 dark:hover:text-white dark:focus:ring-gray-500 dark:focus:text-white">
            Batches
        </a>
    </div>
    <div>
    scanner here
    <StreamQrcodeBarcodeReader
  capture="shoot"
  @loaded="onLoaded"
  @onloading="onLoading"
  @result="onResult"
/>
</div>
</section>


<Tav/>
</template>
<script setup>
    import Tav from './Tav.vue'
</script>
<script>

    import { Link } from '@inertiajs/vue3';
    import { StreamQrcodeBarcodeReader} from 'vue3-barcode-qrcode-reader';

    export default {
        components: { Link },
        methods: {
            onLoaded: function() {

            },
            onLoading: function() {

            },            
            onResult: function(x) {
                alert(x.text);
            },
        }
    }
</script>