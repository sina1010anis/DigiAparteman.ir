<template>
    <div class="new-page-show-report shadow bo-sa-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 my-3 mt-0 pb-0 text-center co-sa-1">گزارش روزانه نموداری</p>
        <hr>
        <div v-if="status_chart" class=" p-1" style="max-height: 350px;height: 350px;">
            <Line :data="data" :options="options"  />
        </div>
        <div v-else class="my-f-10 co-sa-1 my-font-IYM text-end my-2">
            برای دیدن نمودار لطفا دکمه تبدیل را بزنید
        </div>
        <div>
            <button type="button" class="btn-sa-vvl btn-lg mx-1" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vl btn-lg mx-1" @click="reload_componennt">تبدیل <i class="bi bi-arrow-clockwise my-f-13-i" style="position: relative;top:2px"></i> </button>
        </div>

    </div>
</template>

<script>
    import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend
} from 'chart.js'
import { Line } from 'vue-chartjs'
ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend
)
    export default {
        name:'ChartReport',
        data:()=>({
            numberVersion:3,
            status_chart:false,
            options : {
                responsive: true,
                maintainAspectRatio: false
            },
            data : {
                labels: [],
                datasets: [
                    {
                        label: 'جمع کل هزینه ها در هر روز',
                        backgroundColor: '#0A3981',
                        data: []
                    }
                ]
            }
        })
        ,methods:{
            cls_pages(){
                this.status_chart = false

                this.$root.cls_pages()
            },
            reload_componennt(){
                this.status_chart = false
                this.data.datasets[0].data = this.datas

                this.data.labels = this.labels
                this.$nextTick(()=>{
                    this.status_chart = true
                })
            }
        },
        components:{
            Line,
        },
        props:{
            datas:Object,
            labels:Object,
        },
        created(){




            // console.log(this.data);


        }
    }
</script>

  <style>

  </style>
