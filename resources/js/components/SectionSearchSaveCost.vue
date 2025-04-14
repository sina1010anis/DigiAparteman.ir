<template>

<div class="mb-3 mt-2 mx-1">
    <input type="text" v-model="input_search" @keyup="search_zun" class="input-sa my-f-13-i" placeholder="موضوع ذخیره خود را بنویسید...">
</div>
<div class="overflow-y-scroll p-2" style="max-height: 300px;">

    <div dir="rtl" v-for="(save, index) in temp_zuns" :key="index" class="d-flex justify-content-between align-items-center p-2 shadow bg-sa-4 rounded-1 my-3 bo-sa-1">

        <div class="my-font-IYM my-f-10 co-sa-1">
            {{save.name}}
        </div>

        <div class="my-font-IYM my-f-10 co-sa-1 d-flex justify-content-end align-items-center flex-wrap ">
            <button @click="open_edit_save(save.id)" class="m-1 btn-sa-vl"> <i class="bi bi-search"></i> </button>
            <button @click="open_delete_save(save.id)" class="m-1 btn-sa-l"> <i class="bi bi-trash3"></i> </button>
            <button @click="open_ok_new_save(save.id)" class="m-1 btn-sa-l"> <i class="bi bi-plus-lg"></i> </button>
            <!-- <a :href="'/panel/costs/admin/new/cost/save/'+save.id" class="m-1 btn-sa-h"> <i class="bi bi-plus-lg"></i></a> -->
        </div>
    </div>
</div>

</template>

<script>
export default {
    name:'SectionSearchEvent',
    data:()=>({
        numberVersion:3,
        input_search:'',
        temp_zuns: '',
        data_bill:[],
        id_comment:[],
        data_zun:''
    }),
    methods:{
      cls_pages(){
          this.$root.cls_pages();
      },
      dateFa(dateString) {
          function gregorianToJalali(gy, gm, gd) {
              const g_d_m = [0, 31, (gy % 4 === 0 && (gy % 100 !== 0 || gy % 400 === 0)) ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
              let jy = (gy <= 1600) ? 0 : 979;
              gy -= (gy <= 1600) ? 621 : 1600;

              let gy2 = (gm > 2) ? (gy + 1) : gy;
              let days = (365 * gy) + Math.floor((gy2 + 3) / 4) - Math.floor((gy2 + 99) / 100) + Math.floor((gy2 + 399) / 400) - 80 + gd;
              for (let i = 0; i < gm; ++i) {
                  days += g_d_m[i];
              }

              jy += 33 * Math.floor(days / 12053);
              days %= 12053;
              jy += 4 * Math.floor(days / 1461);
              days %= 1461;

              if (days > 365) {
                  jy += Math.floor((days - 1) / 365);
                  days = (days - 1) % 365;
              }

              const jm = (days < 186) ? 1 + Math.floor(days / 31) : 7 + Math.floor((days - 186) / 30);
              const jd = 1 + ((days < 186) ? (days % 31) : ((days - 186) % 30));
              return [jy, jm, jd];
          }

          // Parse the input date string (assume format YYYY-MM-DD)
          const [year, month, day] = dateString.split('-').map(str => parseInt(str, 10)); // Ensure proper conversion to numbers

          if (isNaN(year) || isNaN(month) || isNaN(day)) {
              throw new Error("Invalid date format. Please use YYYY-MM-DD.");
          }

          const [jy, jm, jd] = gregorianToJalali(year, month, day);

          // Return the Jalali date in YYYY-MM-DD format
          return `${jy}-${jm.toString().padStart(2, '0')}-${jd.toString().padStart(2, '0')}`;
      },
    open_ok_new_save(id)
    {

        this.$root.open_ok_new_save(id)

    },
    open_edit_save(id)
    {

        this.$root.open_edit_save(id)

    },
    open_delete_save(id)
    {

        this.$root.open_delete_save(id)

    },
      search_zun()
      {

          console.log(this.temp_zuns);


          this.temp_zuns = this.zuns

          if (this.input_search) {

              const results = this.temp_zuns.filter(item => item.name.includes(this.input_search));

              this.temp_zuns = results

          }

      },
      open_page_show_zun_v(id) {
          $('.new-cost-public-page-10').fadeOut()

          this.$root.open_page_show_zun(id);

      }


    }
    ,props:{
      zuns:Object,
      admin:Boolean,
    },created(){

      this.temp_zuns = this.zuns



    }
}
</script>


