<template>

    <div class="fixed reminder-section top-10 right-5 w-64 p-4 sticky-note rounded-md">
        <h1 class="text-lg font-bold mb-3 text-center">Reminders</h1>
        <ul class="list-disc pl-5 space-y-2 text-sm">
            <li v-for="reminder in reminders">{{ reminder.title }}</li>
        </ul>
        <a href="/reminder" class="btn btn-primary btn-sm w-100 mt-4">Add/Edit</a>
    </div>

    <MenuGrid :sales="today_sales" :markUp="mark_up" />

</template>

<style scoped>
    @media (max-width: 768px) {
        .reminder-section {
            display: none;
        }
    }
</style>

  
<script setup>

    const props = defineProps({
        today_sales: String,
        mark_up: String,
        reminders: Object
    });
</script>

<script>

    import MenuGrid from './MenuGrid.vue';

    export default {
        components: {
            MenuGrid
        },
    };

</script>
