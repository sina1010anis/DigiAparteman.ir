<template>
    <!-- View Box Search (Start) -->
    <div class="bg-sa-3 p-1 mb-0 pb-0 rounded-1 rounded-bottom-0 d-flex box-search" >
        <div class="search-container mx-1 mt-1">
            <span @click="test" class="icon  my-pointer "><i class="bi bi-search co-sa-1 bg-sa-4 p-1 z-2 rounded-start-1"></i></span>
            <input type="text" class="input-sa rounded-start-3" placeholder=" جستوجو بر اساس نام کاربر...">
        </div>
        <div class="search-container mx-1 mt-1">
            <span @click="test" class="icon  my-pointer "><i class="bi bi-search co-sa-1 bg-sa-4 p-1 z-2 rounded-start-1"></i></span>
            <input type="text" class="input-sa rounded-start-3" placeholder=" جستوجو بر اساس نام هزینه...">
        </div>
    </div>
    <!-- View Box Search (End) -->

    <!-- View Data (Start) -->
    <div class="col-12 m-0 p-0 rounded-0 item-file" style="height: 93%">
        <div class="w-100 h-100 bg-sa-3 p-2 shadow rounded-1 overflow-y-scroll">


            <div v-for="(cost, index) in data" :key="index" class="bo-sa-2 bg-sa-3 p-2 my-3 rounded-1">
                    <div @click="open_cost_public(cost.id)" class=" my-pointer  d-flex align-items-center">
                        <div>
                            <i class="bi bi-arrow-down-up bg-sa-4 rounded-1 p-1 co-sa-1 my-f-15"></i>
                        </div>
                        <div class="ml-auto d-flex align-items-center">

                            <span v-if="cost.cost_breacks.length != 0" class="my-font-IYL-i co-sa-1 bg-sa-6 rounded-1 p-1 my-f-10-i mx-1 my-2">
                                <span>هزینه بسته</span>
                                <span>هزینه باز</span>
                                <!-- @if ($cost->costBreacks->where('status', '!=', 2)->count() == 0)

                                    هزینه بسته

                                @else

                                    هزینه باز

                                @endif -->
                            </span>


                            <span v-else class="my-font-IYL-i co-sa-1 bg-sa-6 rounded-1 p-1 my-f-10-i mx-1 my-2">
                                بدون کاربر
                            </span>

                            <span class="my-font-IYM bg-sa-4 rounded-1 p-1 my-f-12 co-sa-1 mx-1">{{cost.title}}</span>
                            <i class="bi bi-caret-left-fill co-sa-1 mx-1"></i>

                        </div>
                    </div>


                    <div :id="'box_cost_'+cost.id" class="menu-list-pay" style="display: none">
                        <div v-if="cost.img_cost != null || cost.img_pay != null" class="text-start p-2">

                            <i  class="bi bi-images co-sa-1 my-pointer" @click="show_img_cost('{{$cost->id}}')"></i>
                        </div>

                            <div v-for="(breack, index2) in cost.cost_breack" :key="index2">
                                <div v-if="user_id == breack.user.id" class="p-2 rounded-2 bg-sa-4 bo-sa-1-2 mt-2">

                                    <div dir="rtl" class="d-flex justify-content-between align-items-center ">

                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-play-circle mx-1 co-sa-1"></i>
                                            <span class="mx-1 my-font-IYM my-f-12 co-sa-1">{{breack.user.name}}</span>
                                        </div>

                                        <div>
                                            <span v-if="link_pay != null && breack.status != status_cost_ok">
                                                <button type="button" class="btn-sa-vl btn-lg mx-2" @click="open_page_pay(breack.price, `{{breack.title}}`)"> <i class="bi bi-bank my-f-13-i" style="position: relative;top:2px"></i> پرداخت  </button>
                                            </span>

                                            <span v-else class="bg-sa-5 rounded-1 co-sa-3 p-2 my-font-IYM my-f-9 text-decoration-none">پرداخت شما برسی شده</span>
                                        </div>

                                    </div>
                                    <div class="mt-2 d-flex justify-content-between align-items-center">

                                    </div>
                                </div>
                            </div>
                                <div class="p-2 rounded-2 bo-sa-5 mt-2">

                                    <div dir="rtl" class="d-flex justify-content-between align-items-center ">

                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-stop-circle mx-1 co-sa-1"></i>
                                        </div>


                                    </div>
                                    <div class="mt-2 d-flex justify-content-between align-items-center">

                                    </div>
                                </div>






                    </div>


                </div>


        </div>
    </div>
    <!-- View Data (End) -->

    <none-data></none-data>

</template>

  <script>
import  NoneData from './NoneData.vue'

  export default {
      name:'ItemCost',
      data:()=>({
          numberVersion:3
      }),
      components:{
        NoneData,
    },props:{
        data:Object,
        user_id:Number,
        link_pay:String,
        status_cost_ok:String,
    },
    methods:{
        open_cost_public(id){
            this.$root.open_cost_public(id)
        },

        open_page_pay(item1, item2){
            this.$root.open_page_pay(item1, item2)

        },
        open_page_pk_pay_cost(item1, item2){
            this.$root.open_page_pk_pay_cost(item1, item2)

        },
    }
  }
  </script>

  <style>

  </style>
