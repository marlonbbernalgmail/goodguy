import { createRouter, createWebHistory } from "vue-router";
import Main from "./vue/Main.vue";
import DeliveryMain from "./vue/delivery/DeliveryMain.vue";
import DeliveryNewBatch from "./vue/delivery/DeliveryNewBatch.vue";
import DeliveryNewCustomer from "./vue/delivery/DeliveryNewCustomer.vue";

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
        {
            path: '/dashboard/delivery-new-customer',
            name: 'vue.delivery.new.customer',
            component: DeliveryNewCustomer
        }, 
    ]
})

export default router