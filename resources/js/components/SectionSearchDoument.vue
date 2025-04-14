<template>
    <div class="mb-3 mx-1">
        <input type="text"  v-model="input_search" @keyup="search_zun" class="input-sa my-f-13-i" placeholder="موضوع سند خود را بنویسید...">
    </div>
    <div class=" p-1 overflow-y-scroll d-flex flex-column align-items-center" style="max-height: 100%;height: 350px;min-height: auto">

        <div v-for="(bill, index) in temp_zuns" :key="index" class="w-100 p-2 my-2 bo-sa-1 rounded-1">

            <div @click="open_bill_desc_v(bill.id)" class="d-flex justify-content-between align-items-center my-pointer">
                <i class="bi bi-arrow-down-up p-1 bg-sa-4 rounded-1 co-sa-1 mr-auto"></i>
                <i class="bi bi-eye bg-sa-6 p-1 rounded-1 co-sa-1" v-if="bill.hidden == 'true'"></i>
                <i class="bi bi-eye-slash bg-sa-6 p-1 rounded-1 co-sa-1" v-else></i>
                <span class="p-1 bg-sa-4 rounded-1 my-font-IYM my-f-11 co-sa-1 mx-1 ">{{bill.title}}</span>
                <i class="bi bi-caret-left-fill mx-1 co-sa-1 my-f-11"></i>
            </div>
            <div dir="rtl" style="display: none" :id="'bill_desc_menu_v_'+bill.id" class="menu-item-doc">
                <div class="mt-3 d-flex">
                    <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                        توضیحات:
                    </p>
                    <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                        {{bill.desc}}
                    </p>
                </div>
                <div class="mt-3 d-flex">
                    <p class="m-1 p-0 my-font-IYM my-f-12 co-sa-1">
                        تاریخ ثبت:
                    </p>
                    <p class="m-1 p-0 pe-2 my-font-IYL my-f-11 co-sa-1">
                        {{bill.created_at}}
                    </p>
                </div>
                <div class="d-flex ">

                    <button @click="show_img_doc_v(bill.image)" type="button" class="btn-sa-h btn-lg mx-1"> <i class="bi bi-images my-f-13-i" style="position: relative;top:2px"></i>  تصویر </button>

                        <button v-if="admin" type="button" class="btn-sa-vl btn-lg mx-1" @click="edit_doc_v(bill.title, bill.desc, bill.hidden, bill.id)"> <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i>  ویرایش </button>
                        <button v-if="admin" type="button" class="btn-sa-vvl btn-lg mx-1" @click="delete_doc_v(bill.id)"><i class="bi bi-trash3 my-f-13-i" style="position: relative;top:2px"></i> حذف </button>


                </div>
            </div>

        </div>

        <!-- {{ temp_zuns }} -->

    </div>



</template>

  <script>
  export default {
      name:'SectionSearchDoument',
      data:()=>({
          numberVersion:3,
          input_search:'',
          temp_zuns: '',
          data_bill:[],
          id_comment:[],
          data_zun:''
      }),
      methods:{

        show_img_doc_v(id)
        {
            this.$root.show_img_doc(id)
        },
        edit_doc_v(title, desc, hidden, id)
        {
            this.$root.edit_doc(title, desc, hidden, id)
        },
        delete_doc_v(id)
        {
            this.$root.delete_doc(id)
        },
        search_zun()
        {

            console.log(this.temp_zuns);


            this.temp_zuns = this.zuns

            if (this.input_search) {

                const results = this.temp_zuns.filter(item => item.title.includes(this.input_search));

                this.temp_zuns = results

            }

        },
        open_bill_desc_v(id)
        {
            $('.menu-item-doc').stop().slideUp()
            $('#bill_desc_menu_v_'+id).stop().slideToggle()
        },
        open_page_show_zun_v(id) {
            $('.new-cost-public-page-10').fadeOut()

            this.$root.open_page_show_zun(id);

        }


      }
      ,props:{
        zuns:Object,
        admin:Boolean
      },created(){

        this.temp_zuns = this.zuns


      }
  }
  </script>

  <style>

  </style>
