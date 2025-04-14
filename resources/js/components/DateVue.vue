<template>
    <jalaliCalendar
            :eventsList="temp_events"
           :disablePastDays="false"

           :hide-event-times="true"
           :hide-past-days-shadow="true"
           @on-event-click="showEventModal"
    />

    <div class="w-100 h-100 box-hiden" @click="cls_pages_v"></div>
    <div class="new-cost-public">
        <div class="page-show-time page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">زمان رویداد</p>
        <hr>
        <div class=" p-1 d-flex justify-content-center" >
            <p class="text-center my-font-IYL my-f-12 co-sa-1 d-flex flex-column" dir="rtl">
                <span class="my-font-IYM my-1"> نام رویداد ‌</span>
                <span class="bg-sa-6 p-1 rounded-1 mx-1 my-1">{{ (title_e) ? title_e : 'وارد نشده' }}</span>
            </p>
        </div>
        <div class=" p-1 d-flex justify-content-between" style="max-height: 350px;">
            <p class="text-center my-font-IYL my-f-12 co-sa-1 d-flex flex-column" dir="rtl">
                <span class="my-font-IYM my-1"> ساعت ‌پایان</span>
                <span class="bg-sa-6 p-1 rounded-1 mx-1 my-1">{{ (time_e) ? time_e : 'وارد نشده' }}</span>
            </p>
            <p class="text-center my-font-IYL my-f-12 co-sa-1 d-flex flex-column" dir="rtl">
                <span class="my-font-IYM my-1">ساعت شروع</span>
                <span class="bg-sa-6 p-1 rounded-1 mx-1 my-1">{{ (time_s) ? time_s : 'وارد نشده' }}</span>
            </p>
        </div>
        <div class=" p-1 d-flex justify-content-between" style="max-height: 350px;">
            <p class="text-center my-font-IYL my-f-12 co-sa-1 d-flex flex-column" dir="rtl">
                <span class="my-font-IYM my-1">تاریخ ‌پایان</span>
                <span class="bg-sa-6 p-1 rounded-1 mx-1 my-1">{{ (date_e) ? dateFa(date_e) : 'وارد نشده' }}</span>
            </p>
            <p class="text-center my-font-IYL my-f-12 co-sa-1 d-flex flex-column" dir="rtl">
                <span class="my-font-IYM my-1">تاریخ ‌شروع ‌</span>
                <span class="bg-sa-6 p-1 rounded-1 mx-1 my-1">{{ (date_s) ? dateFa(date_s) : 'وارد نشده' }}</span>
            </p>
        </div>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages_v">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>
    </div>
</template>



   <script>
   import { ref } from "vue";
   import { jalaliCalendar } from "vue3-jalali-calendar";
   import $ from 'jquery'


   import moment from "jalali-moment";
import { event } from "jquery";



//    const events = ref();

   export default {
      name:'DateVue',
      data:()=>({
        temp_events:[
        ],
        temp_events_2:'',
        time:moment("2025-01-02"),
        time_s:'',
        time_e:'',
        title_e:'',
      }),
      components:{
        jalaliCalendar
      },props:{

        events:Object

      },methods:{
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
         showEventModal(e){
            this.title_e = e.title
            this.time_e = e.time_e
            this.time_s = e.time_s
            this.date_e = e.date_e
            this.date_s = e.date_s
            $('.box-hiden').stop().fadeIn();
            $('.page-show-time').stop().fadeIn();
         },
         cls_pages_v()
         {
            this.title_e = null
            this.time_e = null
            this.time_s = null
            this.date_s = null
            this.date_e = null
            this.$root.cls_pages()
         }


      },
      created(){

        this.temp_events_2 = this.events

        for (let i in this.temp_events_2 ) {

            this.temp_events.push({
                title: this.temp_events_2[i].title,
                time_e: this.temp_events_2[i].time_e,
                time_s: this.temp_events_2[i].time_s,
                date_e: this.temp_events_2[i].date_e,
                date_s: this.temp_events_2[i].date_s,
                color: this.temp_events_2[i].color,
                startDateTime: moment(this.temp_events_2[i].date_s),
                endDateTime: moment(this.temp_events_2[i].date_e),
            })

        }
      }
  }

   </script>
