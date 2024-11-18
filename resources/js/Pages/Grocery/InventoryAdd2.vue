<template>

    <nav class="flex p-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <Link
                    href="/grocery"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white"
                >
                    <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                    </svg>
                    Home
                </Link> 
            </li>
            <li class="inline-flex items-center">
                <Link
                    href="/grocery/inventory"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white"
                >
                <svg class="rtl:rotate-180 block w-3 h-3 mx-1 text-gray-400 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                    Inventory
                </Link> 
            </li>
        </ol>
    </nav>

    <div class="flex items-center justify-center h-screen">
        <div>
          <div class="flex flex-col justify-center">
            <div>
                <input type="text" :value="item.barcode" disabled  class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                <label class="block mb-2 text-sm font-small text-gray-900 dark:text-white">Name</label>
                <input type="text" v-model="item_name" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Total Amount</label>
                <input @input="totalChange" v-model="supplier_total" type="number" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Total Pcs</label>
                <input @input="totalCount" v-model="count" type="number" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Price/Pc</label>
                <input type="number" disabled v-model="per_pc" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">%</label>
                <input type="number" v-model="percent_add" @input="percentChange" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bundle</label>
                <input type="number" v-model="bundle" @input="bundleChange" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Srp  ({{ item.item_price }})</label>
                <input type="number" v-model="srp" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
            <div>
                <button @click="submit"  class="w-full mt-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
            </div>
          </div>
      </div>
    </div>
</template> 
    
   
<script setup>

    const props = defineProps({
        item: Object
    });

</script>

<script>
    import { Link, useForm } from '@inertiajs/vue3';

    export default {
        components: { Link },
        mounted () {


        },
        data() {
            return {
                supplier_total: 0,
                count: 0,
                percent_add: this.item.mark_up_percent,
                per_pc: 0,
                bundle: this.item.bundle,
                srp: 0,
                item_name: this.item.item_name
            };
        },
        methods: {
            processChange: function(){
                this.per_pc = this.supplier_total / this.count;
                let price_bundle = this.per_pc * this.bundle;
                let srp = price_bundle * (1 + this.percent_add / 100);
                this.srp = srp.toFixed(2);
            },
            validArgs: function(){
                if(this.supplier_total != 0 && this.count != 0 && this.supplier_total > this.count ){
                    return true;
                }else {
                    return false;
                }
            },
            totalChange: function(){
                if(this.validArgs()){
                    this.processChange();
                }
            },
            totalCount: function(){
                if(this.validArgs()){
                    this.processChange();
                }
            },
            bundleChange(){
                if(this.validArgs()){
                    this.processChange();
                }
            },
            percentChange(){
                if(this.validArgs()){
                    this.processChange();
                }
            },
            submit: function(){
                const form = useForm({
                    supplier_total : this.supplier_total,
                    count: this.count,
                    mark_up_percent: this.percent_add,
                    bundle: this.bundle,
                    item_price: this.srp,
                    item_name: this.item_name,
                    stock_id: this.item.stock_id,
                    item_id: this.item.id,
                    orig_price: this.per_pc
                });                
                form.post('/grocery/inventory/update', {
                    preserveScroll: true
                });   
            }
        }
    }

</script>