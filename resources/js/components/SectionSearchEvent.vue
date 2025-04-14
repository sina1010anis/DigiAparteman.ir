<template>
    <div class="mb-3 mt-3  mx-1">
        <input type="text"  v-model="input_search" @keyup="search_zun" class="input-sa my-f-13-i" placeholder="موضوع رویداد خود را بنویسید...">
    </div>
    <div class=" p-2 overflow-y-scroll" style="max-height: 100%;height: 200px;min-height: auto">

        <div dir="rtl" v-for="(zun, index) in temp_zuns" :key="index" class="p-2 w-100 bo-sa-1 p-2 rounded-1  shadow my-3">
            <div class="d-flex justify-content-between align-items-center">

                <span class="d-flex align-items-center">
                    <div :style="'background-color:'+ zun.color+';width: 15px;height: 15px;border-radius: 50%;'"></div>
                    <div class="my-font-IYM my-f-10 bg-sa-4 rounded-1 p-1 co-sa-1 mx-1">{{ zun.title }}</div>
                </span>
                <span class="d-flex align-items-center">
                    <div dir="rtl" class="my-font-IYM my-f-9 bg-sa-6 rounded-1 p-1 co-sa-1 mx-1"> از <span dir="rtl">{{ dateFa(zun.date_s) }}</span>  </div>
                    <div dir="rtl" class="my-font-IYM my-f-9 bg-sa-6 rounded-1 p-1 co-sa-1 mx-1"> تا <span dir="rtl">{{ dateFa(zun.date_e) }}</span>  </div>
                </span>
            </div>
            <div v-if="admin" class="d-flex justify-content-end my-2">
                <a :href="'/panel/events/admin/delete/'+zun.id" class="btn-sa-vl"> <i class="bi bi-trash3"></i> حذف رویداد </a>
            </div>
            <!-- <div class="box-bill-type mx-2 my-pointer  d-flex align-items-center flex-column justify-content-center rounded-1 p-2" >
                <div class="my-font-IYL my-f-15 co-sa-1 text-center"> {{zun.title}}</div>
                <i v-if="zun.hidden == 'true'" class="bi bi-eye p-1 rounded-1 co-sa-1"></i>
                <i v-else  class="bi bi-eye-slash p-1 rounded-1 co-sa-1"></i>
            </div> -->

        </div>

        <!-- {{ temp_zuns }} -->

    </div>
    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>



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
        zuns:Object,
        admin:Boolean,
      },created(){

        this.temp_zuns = this.zuns



      }
  }
  </script>

  <style>

  </style>
