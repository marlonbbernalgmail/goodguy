<template>
    <nav class="flex p-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="#" >

                </a>
                <Link
                    href="/laundry"
                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white"
                >
                    <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                    </svg>
                    Home
                </Link> 
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <Link href="/laundry/task" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Task</Link>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <a href="#" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2 dark:text-gray-400 dark:hover:text-white">Ready 4 PU</a>
                </div>
            </li>
        </ol>
    </nav>

    <div class="flex items-center justify-center h-screen mt-6">
      <div>
          <div class="flex flex-col justify-center gap-4">
            <div class="mb-3">
                <label class="block pr-4 text-sm font-medium text-gray-900 dark:text-white ">Ready 4 PU w({{ wash }}) d({{ dry }}) f({{ fold }})</label>
            </div>
            <div class="mb-2">
                <ul class="max-w-md space-y-2 text-gray-500 list-inside dark:text-gray-400">
                    <li class="flex items-center" v-for="list in lists" @click="clickedPU(list.id)">
                        <svg class="w-3.5 h-3.5 me-2 text-green-500 dark:text-green-400 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                        </svg>
                        {{ list.name }} | w{{ list.wash }} | d{{ list.dry }} | f{{ list.fold }} | de{{ list.detergent }} | fa{{ list.fabcon }} | bl{{ list.bleach }}
                    </li>
                </ul>
            </div>
          </div>
      </div>
    </div>
</template> 
    
<script setup>
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    lists: Object
});

const wash = computed(() => {
    var count = 0;
    props.lists.forEach((list) => {
        count += list.wash;
    });
    return count;
})

const dry = computed(() => {
    var count = 0;
    props.lists.forEach((list) => {
        count += list.dry;
    });
    return count;
})

const fold = computed(() => {
    var count = 0;
    props.lists.forEach((list) => {
        count += list.fold;
    });
    return count;
})

function clickedPU(list_id){
    router.visit('/laundry/list', {
    method: 'get',
        data: {
            list_id : list_id
        },
    })
}

</script>

<script>
    import { Link } from '@inertiajs/vue3'

    export default {
        components: { Link }
    }

</script>