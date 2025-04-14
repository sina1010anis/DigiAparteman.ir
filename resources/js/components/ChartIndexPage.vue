<template>

    <div class="d-flex justify-content-center align-items-center">
        <Doughnut :data="data" :options="options" />
    </div>

  </template>

  <script>
    import axios from 'axios';
    import DatePicker from 'vue3-persian-datetime-picker'
    import moment from 'jalali-moment';
    import $ from 'jquery'
    import {getCurrentInstance,ref, nextTick } from 'vue';
    import { Doughnut } from 'vue-chartjs'
    import { Chart as ChartJS, ArcElement, Tooltip, Legend } from 'chart.js'
    ChartJS.register(ArcElement, Tooltip, Legend)



    export default {
        name:'ChartIndexPage',
        data:()=>({
            numberVersion:3,
            da:'',
            data : {
                labels: [],
                datasets: [
                    {
                    backgroundColor: ['#0a3981', '#0a2a81', '#4e77b5', '#3d61c3', '#28384f', '#4a5a87'],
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
            DatePicker, Doughnut,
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
