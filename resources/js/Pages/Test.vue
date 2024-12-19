<template>

    <div class="fixed top-10 right-5 w-64 p-4 sticky-note rounded-md">
        <h1 class="text-lg font-bold mb-3 text-center">Reminders</h1>
        <ul class="list-disc pl-5 space-y-2 text-sm">
            <li v-for="reminder in reminders">{{ reminder.title }}</li>
        </ul>
        <a href="/reminder" class="btn btn-primary btn-sm w-100 mt-4">Add/Edit</a>
    </div>



  </template>
  
<script>
import MenuGrid from './Grocery/MenuGrid.vue';

export default {
    components: {
        MenuGrid,
    },
};
</script>
  