import { createRouter, createWebHistory } from "vue-router";
import Main from "./vue/Main.vue";
import DeliveryMain from "./vue/delivery/DeliveryMain.vue";
import DeliveryNewBatch from "./vue/delivery/DeliveryNewBatch.vue";

const router = createRouter({
    history: createWebHistory(),
    routes: [

        {
            path: '/dashboard',
            name: 'vue.main',
            component: Main
        },
        {
            path: '/dashboard/delivery-main',
            name: 'vue.delivery.main',
            component: DeliveryMain
        },
        {
            path: '/dashboard/delivery-new-batch',
            name: 'vue.delivery.new.batch',
            component: DeliveryNewBatch
        }, 
    ]
})

export default router