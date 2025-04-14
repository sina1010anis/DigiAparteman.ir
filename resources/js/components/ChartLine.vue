<template>

    <div class="d-flex justify-content-center align-items-center" style="height: 400px">
        <Bar :data="data" :options="options" />
    </div>

  </template>

  <script>
    import axios from 'axios';
    import DatePicker from 'vue3-persian-datetime-picker'
    import moment from 'jalali-moment';
    import $ from 'jquery'
    import {getCurrentInstance,ref, nextTick } from 'vue';
    import { Bar } from 'vue-chartjs'
    import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale
} from 'chart.js'
ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend)



    export default {
        name:'ChartLine',
        data:()=>({
            numberVersion:3,
            da:'',
            data : {
                labels: [],
                datasets: [
                    {
                    label: 'گزارش روزانه',
                    backgroundColor: '#0a3981',
                    data: []
                    }
                ]
            },
            options : {
                responsive: true,
                maintainAspectRatio: false
            },
        }),

        components:{
            DatePicker, Bar,
        },
        props:{
            datas:Object,
            labels:Object,
        },
        created(){

            this.data.datasets[0].data = this.datas

            this.data.labels = this.labels

            console.log(this.data);



        }
    }
  </script>

  <style>

  </style>
