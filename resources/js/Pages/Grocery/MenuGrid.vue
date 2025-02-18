<template>
    <div class="container">
      <!-- Counters Row -->
      <div class="counters">
        <div class="counter sales">
          <span class="counter-title">Sales</span>
          <span class="counter-value">{{ sales }}</span>
        </div>
        <div class="counter profit">
          <span class="counter-title">Other</span>
          <span class="counter-value">{{ markUp }}</span>
        </div>
      </div>
  
      <!-- Grid Container -->
      <div class="grid-container">
        <div v-for="(item, index) in menuItems" :key="index" class="grid-item">

            <Link 
                v-if="item.disabled == 'false' && item.is_inertial_link == 'true'"
                as="button"
                :href="item.route"
                class="menu-button"
            >
            <!-- Font Awesome Icon -->
                <i :class="item.icon" class="menu-icon"></i>
                <span class="menu-text">{{ item.name }}</span>
            </Link>

            <a 
                v-if="item.disabled == 'false' && item.is_inertial_link == 'false'"
                :href="item.route"
                class="menu-button"
            >
                <!-- Font Awesome Icon -->
                <i :class="item.icon" class="menu-icon"></i>
                <span class="menu-text">{{ item.name }}</span>
            </a>


          <button 
            v-if="item.disabled == 'true'"
            @click="handleClick(item.name)" 
            class="menu-button">
            <!-- Font Awesome Icon -->
            <i :class="item.icon" class="menu-icon"></i>
            <span class="menu-text">{{ item.name }}</span>
          </button>
        </div>
      </div>
    </div>
  </template>
  


<script setup>
  const props = defineProps({
    sales: Number,
    markUp: Number
  });
</script>

<script>

  import { Link } from '@inertiajs/vue3'

  export default {

    components: { Link },

    data() {
      return {
        salesCounter: 2500, // Example sales counter value
        profitCounter: 1500, // Example profit counter value
        menuItems: [
          { name: 'Transact', icon: 'fas fa-cash-register', route: '/grocery/transact_new', disabled: 'false', is_inertial_link: 'true', is_inertial_link: 'true' },
          { name: 'Stocks', icon: 'fas fa-th', route: '/stocks', disabled: 'false', is_inertial_link: 'false' },
          { name: 'Finances', icon: 'fas fa-calculator', route: '/finances', disabled: 'false', is_inertial_link: 'false' },
          { name: 'Reports', icon: 'fas fa-chart-line', route: '/grocery/reports', disabled: 'false', is_inertial_link: 'false' },
          { name: 'Employees', icon: 'fas fa-user-friends', route: '/employee', disabled: 'false', is_inertial_link: 'false' },
          { name: 'Suppliers', icon: 'fas fa-user-tie', route: '/suppliers', disabled: 'false', is_inertial_link: 'false' },
          { name: 'Deliveries', icon: 'fas fa-motorcycle', route: '/delivery', disabled: 'false', is_inertial_link: 'false' },
          { name: 'Logs', icon: 'fas fa-history', route: '/logs', disabled: 'false', is_inertial_link: 'false' },
          { name: 'Logout', icon: 'fas fa-sign-out-alt', route: '#', disabled: 'true', is_inertial_link: 'true' }, 
        ],
      };
    },
    methods: {
      handleClick(name) {
        alert(`You clicked on ${name}`);
      },
    },
  };
</script>
  
<style scoped>
  /* Overall Container */
  .container {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
  }
  
  /* Counters Row */
  .counters {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    background-color: #f8f8f8;
    padding: 10px 15px;
    border-radius: 10px;
    box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
  }
  
  .counter {
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  
  .counter-title {
    font-size: 14px;
    font-weight: bold;
    color: #555;
  }
  
  .counter-value {
    font-size: 20px;
    font-weight: bold;
    color: #333;
  }
  
  .sales {
    color: #4caf50; /* Green for sales */
  }
  
  .profit {
    color: #ff9800; /* Orange for profit */
  }
  
  /* Grid Container */
  .grid-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    background-color: #f8f8f8;
    padding: 20px;
    border-radius: 10px;
  }
  
  /* Individual Grid Item */
  .grid-item {
    display: flex;
    justify-content: center;
    align-items: center;
  }
  
  /* Button Styling */
  .menu-button {
    width: 100%;
    height: 120px;
    background-color: #848cd1;
    border: none;
    border-radius: 10px;
    color: #ffffff;
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    transition: all 0.3s ease;
    cursor: pointer;
  }
  
  .menu-button:hover {
    background-color: #6a76c0;
    transform: scale(1.05);
  }
  
  /* Icon Styling */
  .menu-icon {
    font-size: 40px;
    margin-bottom: 10px;
    color: white;
  }
  
  /* Text Styling */
  .menu-text {
    font-size: 16px;
  }
  
  /* Mobile-Friendly Adjustments */
  @media (max-width: 768px) {
    .counters {
      flex-direction: column;
      text-align: center;
    }
  
    .grid-container {
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      padding: 10px;
    }
  
    .menu-button {
      height: 100px;
      font-size: 14px;
    }
  
    .menu-icon {
      font-size: 30px;
    }
  }
  
  @media (max-width: 480px) {
    .grid-container {
      grid-template-columns: repeat(1, 1fr);
      gap: 8px;
      padding: 5px;
    }
  
    .menu-button {
      height: 80px;
      font-size: 12px;
    }
  
    .menu-icon {
      font-size: 24px;
    }
  }
  </style>
  