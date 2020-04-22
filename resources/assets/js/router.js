// main.js

import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);

import Home from './components/Home.vue';
import About from './components/About.vue';
import Category from './components/Category.vue';
import Basket from './components/Basket.vue';
import Product from './components/Product.vue';

const router = new VueRouter({
  mode: 'history',
  base: __dirname,
  routes: [
    { path: '/', component: Home },
    { path: '/about', component: About },
    { path: '/category', component: Category },
    { path: '/basket', component: Basket }
  ]
});

$().ready(function() {

    /*
    new Vue({
      router,
    }).$mount('#app');
    */

});