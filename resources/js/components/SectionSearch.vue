<template>
    <div class="mb-3 mx-1">
        <input type="text"  v-model="input_search" @keyup="search_zun" class="input-sa my-f-13-i" placeholder="موضوع زونکن خود را بنویسید...">
    </div>
    <div class=" p-1 overflow-y-scroll d-flex flex-column align-items-center" style="max-height: 100%;height: 350px;min-height: auto">

        <div v-for="(zun, index) in temp_zuns" :key="index" class="p-2">

            <div @click="open_page_show_zun_v(zun.id)" class="box-bill-type mx-2 my-pointer  d-flex align-items-center flex-column justify-content-center rounded-1 p-2" :style="'background-color:'+ zun.color">
                <i class="bi bi-file-text co-sa-1" style="font-size: 55px"></i>
                <div class="my-font-IYL my-f-15 co-sa-1 text-center"> {{zun.title}}</div>
                <i v-if="zun.hidden == 'true'" class="bi bi-eye p-1 rounded-1 co-sa-1"></i>
                <i v-else  class="bi bi-eye-slash p-1 rounded-1 co-sa-1"></i>
            </div>

        </div>

        <!-- {{ temp_zuns }} -->

    </div>



</template>

  <script>
  export default {
      name:'SectionSearch',
      data:()=>({
          numberVersion:3,
          input_search:'',
          temp_zuns: '',
          data_bill:[],
          id_comment:[],
          data_zun:''
      }),
      methods:{

        search_zun()
        {

            console.log(this.temp_zuns);


            this.temp_zuns = this.zuns

            if (this.input_search) {

                const results = this.temp_zuns.filter(item => item.title.includes(this.input_search));

                this.temp_zuns = results

            }

        },
        open_page_show_zun_v(id) {
            $('.new-cost-public-page-10').fadeOut()

            this.$root.open_page_show_zun(id);

        }


      }
      ,props:{
        zuns:Object
      },created(){

        this.temp_zuns = this.zuns



      }
  }
  </script>

  <style>

  </style>
