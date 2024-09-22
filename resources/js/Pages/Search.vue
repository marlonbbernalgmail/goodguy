<template>
    <input type="text" v-model="input" placeholder="Type Product Name" class="input input-bordered border-gray-400 w-full max-w-xs" />
    <ul v-if="input.length > 2" class="border border-gray-200 bg-gray-100 rounded-lg mt-2 text-lg font-bold">
        <li v-for="datum in filteredList()" class="w-full px-4 py-2 border-gray-400" @click="$emit('searchResult', datum)">{{ datum.name }}</li>
    </ul>
   <div class="item error" v-if="input&&!filteredList().length">
      <p>No results found!</p>
   </div>
 </template>

<script setup>

    import { ref } from "vue";
    let input = ref("");
    const props = defineProps(['data'])
    const emit = defineEmits(['searchResult'])

    // const fruits = ["apple", "banana", "orange"];

    function filteredList() {
        return props.data.filter((datum) =>
            datum.name.toLowerCase().includes(input.value.toLowerCase())
        );
    }

</script>
