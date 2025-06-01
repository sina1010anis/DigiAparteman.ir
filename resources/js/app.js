import './bootstrap';
import {createApp, ref} from 'vue/dist/vue.esm-bundler';
import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-icons/font/bootstrap-icons.css'
import  Hello from './components/Hello.vue'
import  ChartIndexPage from './components/ChartIndexPage.vue'
import  ChartLine from './components/ChartLine.vue'
import  SectionSearch from './components/SectionSearch.vue'
import  SectionSearchDoument from './components/SectionSearchDoument.vue'
import  ItemCost from './components/ItemCost.vue'
import  DateVue from './components/DateVue.vue'
import  SectionSearchEvent from './components/SectionSearchEvent.vue'
import  SectionSearchUser from './components/SectionSearchUser.vue'
import  SectionSearchSaveCost from './components/SectionSearchSaveCost.vue'
import  NoneData from './components/NoneData.vue'
import  ChartReport from './components/ChartReport.vue'
import  PrintVue from './components/PrintVue.vue'
import $ from 'jquery'
import axios from 'axios';
import arraySort from 'array-sort'
import AOS from 'aos';
import 'aos/dist/aos.css';
import { QUARTER_PI } from 'chart.js/helpers';

const app = createApp({
    data:()=>({
        featrue_if_mode_add_user_for_cost:[
            'بزرگتر تر مساوی از متراژ x ',
            'کوچک تر مساوی از متراژ x ',
            'بزرگتر از متراژ x  و کوچکتر از متراژ y',
            'بزرگتر تر مساوی از تعداد خانواده x ',
            'کوچک تر مساوی از تعداد خانواده x ',
            'بزرگتر از تعداد خانواده x  و کوچکتر از تعداد خانواده y',
            'بر اساس انباری',
            'بر اساس پارکینگ',
            'بر اساس نوع مالکیت',
            'بزرگتر تر مساوی از تعداد خواب x ',
            'کوچک تر مساوی از تعداد خواب x ',
            'بزرگتر از تعداد خواب x  و کوچکتر از تعداد خواب y',
            'بر اساس بلوک',
        ],
        featrue_if_mode_add_user_for_cost_org:[
            'بزرگتر تر مساوی از متراژ x ',
            'کوچک تر مساوی از متراژ x ',
            'بزرگتر از متراژ x  و کوچکتر از متراژ y',
            'بزرگتر تر مساوی از تعداد خانواده x ',
            'کوچک تر مساوی از تعداد خانواده x ',
            'بزرگتر از تعداد خانواده x  و کوچکتر از تعداد خانواده y',
            'بر اساس انباری',
            'بر اساس پارکینگ',
            'بر اساس نوع مالکیت',
            'بزرگتر تر مساوی از تعداد خواب x ',
            'کوچک تر مساوی از تعداد خواب x ',
            'بزرگتر از تعداد خواب x  و کوچکتر از تعداد خواب y',
            'بر اساس بلوک',
        ],
        html_if_mode:{
            home_size_up : `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">مقدار بزرگتر از متراژ</p>
                <input type="text" class="input-sa mx-1" placeholder="130">
                <i class="bi bi-trash3 my-pointer" style="color: red"></i>
            </div>`,
            home_size_down : `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">مقدار کوچکتر از متراژ</p>
                <input type="text" class="input-sa mx-1" placeholder="130">
                <i class="bi bi-trash3 my-pointer" style="color: red"></i>
            </div>`,
            home_size_bet : `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                <div class="d-flex flex-column">
                    <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1 " >مقدار کوچکتر از متراژ</p>

                    <input type="text" class="input-sa mx-1" placeholder="150">
                </div>
                <div class="d-flex flex-column">
                    <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1 " >مقدار بزرگتر از متراژ</p>

                    <input type="text" class="input-sa mx-1" placeholder="130">
                </div>
                <i class="bi bi-trash3 my-pointer"  style="color: red"></i>
            </div>`,
            home_family_up : `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
            <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد خانواده بیشتر مساوی</p>
            <input type="text" class="input-sa mx-1" placeholder="130">
            <i class="bi bi-trash3 my-pointer" style="color: red"></i>
        </div>`,
        home_family_down : `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
            <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد خانواده کمتر مساوی</p>
            <input type="text" class="input-sa mx-1" placeholder="130">
            <i class="bi bi-trash3 my-pointer" style="color: red"></i>
        </div>`,
        home_family_bet : `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
            <div class="d-flex flex-column">
                <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1 " >تعداد خانواده بیشتر </p>

                <input type="text" class="input-sa mx-1" placeholder="150">
            </div>
            <div class="d-flex flex-column">
                <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1 " >تعداد خانواده کمتر مساوی</p>

                <input type="text" class="input-sa mx-1" placeholder="130">
            </div>
            <i class="bi bi-trash3 my-pointer"  style="color: red"></i>
        </div>`,
            home_store: `
                    <div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">بر اساس انباری</p>

                <select  class="select-sa" name="category_id" id="select_user_by_edit">
                    <option dir="rtl" value="1">انباری دار</option>
                    <option dir="rtl" value="2">بدون انباری</option>
                </select>
                <i class="bi bi-trash3 my-pointer" style="color: red"></i>

                </div>`,
            home_parking: `
            <div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
            <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">بر اساس انباری</p>

            <select  class="select-sa" name="category_id" id="select_user_by_edit">
                <option dir="rtl" value="1">پارکنیگ دار</option>
                <option dir="rtl" value="2">بدون پارکینگ</option>
            </select>
            <i class="bi bi-trash3 my-pointer" style="color: red"></i>

            </div>`,
            home_type: `
            <div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">بر اساس انباری</p>

                <select  class="select-sa" name="category_id" id="select_user_by_edit">
                    <option dir="rtl" value="1">مالک</option>
                    <option dir="rtl" value="2">اجاره</option>
                </select>
                <i class="bi bi-trash3 my-pointer" style="color: red"></i>

                </div>`,
                home_room_up : `                    <div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد اتاق بیشتر</p>

                        <input type="text" class="input-sa mx-1" placeholder="130">
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>

                    </div>`,
            home_room_down : `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد اتاق کمتر</p>
                <input type="text" class="input-sa mx-1" placeholder="130">
                <i class="bi bi-trash3 my-pointer" style="color: red"></i>
            </div>`,
            home_room_bet : `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                <div class="d-flex flex-column">
                    <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1 " >تعداد اتاق بیشتر</p>

                    <input type="text" class="input-sa mx-1" placeholder="150">
                </div>
                <div class="d-flex flex-column">
                    <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1 " >تعداد اتاق کمتر</p>

                    <input type="text" class="input-sa mx-1" placeholder="130">
                </div>
                <i class="bi bi-trash3 my-pointer"  style="color: red"></i>
            </div>`,

            home_block: `
            <div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">بر اساس بلوک</p>

                <select  class="select-sa" name="category_id" id="select_user_by_edit_block">
                    <option dir="rtl" value="1">مالک</option>
                    <option dir="rtl" value="2">اجاره</option>
                </select>
                <i class="bi bi-trash3 my-pointer" style="color: red"></i>

                </div>`,

        },
        value_if_mode_cost_add_user:'',
        user_local:'',
        pass_local:'',
        user_new:'',
        safe_pass:'',
        pass_new:'',
        id_if_mode:[],
        data_new_admin:[],
        data_search_event:[],
        data_chart_report:[],
        data_edit_user_by:[],
        data_factor:[],
        label_chart_report:[],
        output_excel_accept:[],
        data_block:[],
        output_excel_reject:[],
        data_support_admin:[],
        user_blocks:[],
        user_data_block:[],
        data_support_admin_2:[],
        data_cost_user:[],
        output_excel_error:[],
        hello:'Hello World ....!',
        msg_ai:'',
        total_price_cost_public: null,
        status_ai: true,
        title_art: null,
        title_art_2: '',
        title_art_3: '',
        category_art: null,
        mode_art: 'body',
        mode_save: null,
        save_name: null,
        value_editor: 'const noop = () => {}',
        code: 'const noop = () => {}',
        data_veriosn: null,
        error_save_name: null,
        price_save_cost_edit: null,
        name_edit_block: '',
        status_vi: true,
        data_det_save_cost: [],
        def_data: null,
        price_cost:"auto",
        cost_id: 0,
        off_excel: 0,
        next_price_off_new_price_excel: 0,
        block_id_edit: 0,
        id_cost_view_sub_cost: 0,
        user_block: 0,
        id_chat_admin: 0,
        id_chat_admin_2: 0,
        type_cost: 'public',
        price_edit_cost:0,
        id_edit_cost:0,
        id_save:0,
        cost_id_delete:0,
        id_save_item:0,
        delete_bill:"",
        data_det_cost_request:null,
        data_det_cost_request_error:null,
        status_file_upload:false,
        status_print:false,
        show_item_vi:false,
        img_bill:"",
        img_pay:"",
        user_vote_id:"",
        new_price_excel:'',
        user_warning_id:'all',
        user_voter_ids:[],
        request_id:"",
        user_voter_names:[],
        id_voter: null,
        id_user_search:0,
        def_select_doc_zun:0,
        id_block:0,
        id_user_search_one:0,
        user_id_search_all_temp:0,
        rule_id: null,
        poster_vi: '/index/BackGrundVidue.png',
        src_vi: '/index/1.mp4',
        sub_rule_text: null,
        txt_error: null,
        path_image_doc: null,
        txt_pass: null,
        input_search: null,
        id_user_search_name: null,
        load_status:false,
        data_bill:[],
        name_user_search: null,
        type_guard:'user',
        data_zun: null,
        user_id_search: null,
        user_id_search_all:[],
        status_user_search: false,
        status_user_search_all_ok: false,
        cost_request_title: null,
        cost_request_desc: null,
        cost_request_price: null,
        cost_request_time: null,
        cost_request_category:1,
        cost_request_category_user_by:0,
        role_id:0,
        cost_selector:[],
        set_form_url:'/panel/costs/admin/edit/status/all/no',
        status_select_all_cost:true,
        status_user_warning:false,
        data_warning_user:[],
        data_warning_user_one: null,
        number:0,
        title_clean_request: null,
        desc_clean_request: null,
        title_clean: null,
        desc_clean: null,
        price_clean: null,
        desc_clean: null,
        cost_id_new:0,
        img_alert: null,
        data_alert_title: null,
        data_alert_desc: null,
        id_alert:0,
        user_id_for_debt:0,
        image_comment: null,
        id_comment:0,
        text_comment: null,
        title_comment: null,
        desc_comment: null,
        title_comment_template_org: null,
        desc_comment_template_org: null,
        comment_template:false,
        hidden_doc:true,
        comment_template_id:0,
        title_doc: null,
        id_sub_zun:0,
        role_show_id:0,
        desc_doc: null,
        search_zun: null,
        search_doc: null,
        data_zuns: null,
        inputs: {
            input1: '',
            input2: '',
            input3: '',
            input4: '',
        },
        data_prfile:[],
        data_profile_roles:[],
        data_profile_new_role:[],
        data_profile_all_role:[],
        edit:{
            name:false
        },
        new_name: null,
        new_mobile: null,
        new_role_show:0,
        error_mobile: null,
        id_delete:0,
        id_role_fast:0,
        id_user:0,
        c_debt: null,
        p_debt: null,
        title_pay: null,
        price_pay: null,
        price_cart: null,
        name_cost: null,
        price_debt:0,
        data_delete_user:[],
        cal_price:[],
        v_p_family: null,
        v_p_size: null,
        p_size:'',
        p_family:'',
        data_price_cal:[],
        data_price_cal_no:[],
        cal_total_user:0,
        cal_total_user_if:0,
        data_notes:[],
        file_excel: null,
        src_vi: '',
        data_bills:[],
        status_bills:false,
        status_bills:false,
        price_auto_new_user:0,
        cost_id_art:0,
        new_name_world:'',
        error_name_world:'',
        error_all_mobile:'',
        text_search_learn:'',
        user_mobiles:[],
        status_new_mobile:true,
        chart_status:true,
        error_mobile:[],
        error_name:[],
        date_report_e:'',
        scr_vi:'',
        date_report_s:'',
        data_reports:[],
        data_report_data:[],
        data_report_label:[],
        help_search:[],
        article_search:[],
        data_debt_user:[],
        data_save_name:[],

    }),
    components:{
        Hello,
        ChartIndexPage,
        ChartLine,
        DateVue,
        SectionSearch,
        SectionSearchEvent,
        SectionSearchDoument,
        ChartReport,
        PrintVue,
        SectionSearchUser,
        ItemCost,
        SectionSearchSaveCost,
    },
    methods:{
        open_edit_licence(id, title, body)
        {

            this.cost_id = id
            this.title_art_3 = title
            this.title_art_2 = body

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()

        },
        cls_pages_go_to_password()
        {
            $('.new-cost-public-page-5').fadeOut()
            this.safe_pass = ''

        },
        safe_password()
        {

            const password = this.password(16)

            this.safe_pass = password

            $('.new-cost-public-page-5').fadeIn()


        },
        password(length = 16) {
            const charset = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=[]{}|;:,.<>?';
            const password = [];
            const array = new Uint32Array(length);
            window.crypto.getRandomValues(array);

            for (let i = 0; i < length; i++) {
                const index = array[i] % charset.length;
                password.push(charset.charAt(index));
            }

            return password.join('');
        },
        open_new_lic()
        {



            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()

        },
        cls_pages_go_to_admin()
        {

            $('.page-open').fadeOut()

            setTimeout(function () {
                window.location.href = '/';
            }, 2000);


        },
        copy_txt(id)
        {

            const text = document.getElementById(id).innerText

            navigator.clipboard.writeText(text)

        },
        cls_pages_ones_in()
        {
            $('.new-cost-public-page-3').fadeOut()
        },
        send_data_for_edit_admin(token)
        {
            if (this.pass_local != '' && this.pass_new != '' && this.user_local != '' && this.user_new != '') {

                axios.post('/admin/'+token+'/edit_admin', {'p_l':this.pass_local, 'p_n':this.pass_new, 'u_l':this.user_local, 'u_n':this.user_new}).then((res)=>{

                if (res.data == '404') {

                    $('.new-cost-public-page-2').fadeIn()

                    return

                } else {

                    if (Array.isArray(res.data)) {

                        this.data_new_admin = res.data

                        $('.new-cost-public-page-4').fadeIn()

                        return

                    }

                }

                }).catch(()=>{

                    $('.page-error').fadeIn();

                })

            }else {
                $('.new-cost-public-page-3').fadeIn()
            }
        },
        send_new_chat_ai_help_for_panel()
        {
            if (this.msg_ai != '') {

                this.status_ai = false;

                const model = document.getElementById('model_ai_input').value

                const data = document.getElementById('data_ai_input').value


                $('.chat-msg-ai').append(`
                    <div class="d-flex justify-content-end user-msg">
                        <div class="msg-ai my-2 bg-sa-6 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                            <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">${this.msg_ai}</p>
                        </div>
                    </div>
                `);

                axios.post('/panel/admin/admin/ai/report', {body:this.msg_ai, model:model, data:data}).then((res) => {

                    this.status_ai = true;
                    this.msg_ai = '';
                    if (res.data) {

                        $('.chat-msg-ai').append(`
                            <div class="d-flex justify-content-start si-msg">
                                <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                                    <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">${res.data}</p>
                                </div>
                            </div>
                        `);
                    } else {
                        $('.chat-msg-ai').append(`
                            <div class="d-flex justify-content-start si-msg">
                                <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                                    <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">در صورتی که سوالی دارد مجدد مطرح کنید</p>
                                </div>
                            </div>
                        `);
                    }

                    return;


                }).catch(() => {

                    this.status_ai = true;
                    this.msg_ai = '';
                    $('.chat-msg-ai').append(`
                        <div class="d-flex justify-content-start si-msg">
                            <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                                <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">خطای از سمت سرور رخ داده ابتدا مجدد صفحه را بارگذاری کند</p>
                            </div>
                        </div>
                    `);
                    return;
                })

            }
        },
        open_page_ai()
        {

            $('.page-report-show').fadeOut();
            $('.page-ai-for-report').fadeIn();

        },
        cls_alert_index_page()
        {

            axios.post('/show/alert').then((res) => {

                $('.pm-index-page').fadeOut();


            }).catch(() => {
                $('.page-open').fadeOut();
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();
            })
        },
        open_chat_ai_help()
        {

            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-4').fadeIn();
        },
        send_new_chat_ai()
        {
            if (this.msg_ai != '') {

                this.status_ai = false;

                $('.chat-msg-ai').append(`
                    <div class="d-flex justify-content-end user-msg">
                        <div class="msg-ai my-2 bg-sa-6 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                            <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">${this.msg_ai}</p>
                        </div>
                    </div>
                `);

                axios.post('/ai/index', {body:this.msg_ai}).then((res) => {

                    this.status_ai = true;
                    this.msg_ai = '';

                    if (res.data) {

                        $('.chat-msg-ai').append(`
                            <div class="d-flex justify-content-start si-msg">
                                <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                                    <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">${res.data}</p>
                                </div>
                            </div>
                        `);
                    } else {
                        $('.chat-msg-ai').append(`
                            <div class="d-flex justify-content-start si-msg">
                                <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                                    <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">در صورتی که سوالی دارد مجدد مطرح کنید</p>
                                </div>
                            </div>
                        `);
                    }

                    return;


                }).catch(() => {

                    this.status_ai = true;
                    this.msg_ai = '';
                    $('.chat-msg-ai').append(`
                        <div class="d-flex justify-content-start si-msg">
                            <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                                <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">خطای از سمت سرور رخ داده ابتدا مجدد صفحه را بارگذاری کند</p>
                            </div>
                        </div>
                    `);
                    return;
                })

            }
        },
        send_new_chat_ai_help()
        {
            if (this.msg_ai != '') {

                this.status_ai = false;

                $('.chat-msg-ai').append(`
                    <div class="d-flex justify-content-end user-msg">
                        <div class="msg-ai my-2 bg-sa-6 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                            <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">${this.msg_ai}</p>
                        </div>
                    </div>
                `);

                axios.post('/panel/ai/help', {body:this.msg_ai}).then((res) => {

                    this.status_ai = true;
                    this.msg_ai = '';
                    if (res.data) {

                        $('.chat-msg-ai').append(`
                            <div class="d-flex justify-content-start si-msg">
                                <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                                    <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">${res.data}</p>
                                </div>
                            </div>
                        `);
                    } else {
                        $('.chat-msg-ai').append(`
                            <div class="d-flex justify-content-start si-msg">
                                <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                                    <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">در صورتی که سوالی دارد مجدد مطرح کنید</p>
                                </div>
                            </div>
                        `);
                    }

                    return;


                }).catch(() => {

                    this.status_ai = true;
                    this.msg_ai = '';
                    $('.chat-msg-ai').append(`
                        <div class="d-flex justify-content-start si-msg">
                            <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2 shadow-sm animate__animated animate__fadeIn">
                                <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">خطای از سمت سرور رخ داده ابتدا مجدد صفحه را بارگذاری کند</p>
                            </div>
                        </div>
                    `);
                    return;
                })

            }
        },
        open_chat_ai()
        {
            $('.page-chat-ai').stop().fadeIn()

        },
        cls_chat_ai()
        {
            $('.page-chat-ai').stop().fadeOut()
        },
        cls_msg_ai()
        {
            $('#new_msg_ai').stop().fadeOut()
        },
        open_box_one_page()
        {
            var box = $('.box-one-page-index-page');
            var btn = $('.btn-show-all-item button');
            var currentMaxHeight = box.css('max-height');

            if (currentMaxHeight === '665px' || currentMaxHeight === '665px') {
              var fullHeight = box.prop('scrollHeight') + 'px';
              box.css('max-height', '665px');

              setTimeout(function() {
                box.css('max-height', fullHeight);
                btn.text('بستن نمایش ویژگی‌ها بیشتر...');
              }, 10);
            } else {
              box.css('max-height', '665px');
              btn.text('نمایش امکانات بیشتر دیجیتال آپارتمان...');
            }

        },
        edit_status_vi(mode){

            this.scr_vi = '/index/'+mode+'.mp4';
            this.$nextTick(() => {
                this.$refs.mainVideo.load();
            });
        },
        open_faq(id)
        {
            $('#item_faq_'+id).stop().slideToggle()

        },
        cls_pages_vi()
        {
            this.scr_vi = '/index/2.mp4';
            this.$nextTick(() => {
                this.$refs.mainVideo.load();
            });
            $('.page-alert-for-register').fadeOut();
            $('.new-cost-public-page-register-new').fadeOut();
        },

        show_vi()
        {
            this.scr_vi = '/index/2.mp4';
            this.$nextTick(() => {
                this.$refs.mainVideo.load();
            });
            $('.page-alert-for-register').fadeIn();
            $('.new-cost-public-page-register-new').fadeIn();
        },

        cls_pages_register()
        {


            axios.post('/iadmin').then((res) => {

                $('.page-alert-for-register').fadeOut();
                $('.new-cost-public-page-register-new').fadeOut();

            }).catch(() => {
                $('.page-open').fadeOut();
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();
            })


        },
        open_edit_art(title, category, id)
        {
            this.cost_id_art = id;
            this.title_art = title
            this.category_art = category
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-2').fadeIn();

        },
        open_new_crm()
        {
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-1').fadeIn();
        },
        open_new_art()
        {
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-4').fadeIn();
        },
        open_delete_art( id)
        {
            this.cost_id_delete = id;
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-3').fadeIn();

        },
        edit_art(token)
        {

            var currentContent = window.editorInstance.getValue();

            $('.page-open').fadeOut();

            $('.page-load-pro').fadeIn();

            axios.post('/admin/'+token+'/article/edit/'+this.cost_id, {body:currentContent, data:this.mode_art}).then((res) => {

                $('.page-load-pro').fadeOut();

                $('.page-ok-edit').fadeIn();

                setTimeout(()=>{
                    return location.reload();


                }, 1000)

            }).catch(() => {
                $('.page-open').fadeOut();
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();
            })

        },
        open_body_art(id, token)
        {
            $('.box-hiden').fadeIn();


                $('.page-load-pro').fadeIn();

                this.cost_id = id;
                this.mode_art = 'body';

                axios.post('/admin/'+token+'/article/body/'+id).then((res) => {

                    const htmlContent = res.data || '<p>محتوا دریافت نشد</p>';

                    // اگر ادیتور ساخته نشده بود، بسازش
                    if (!window.editorInstance) {
                        window.loadMonacoEditor(htmlContent);
                    } else {
                        // اگر از قبل ساخته شده، فقط مقدار رو آپدیت کن
                        window.updateMonacoContent(htmlContent);
                    }

                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeIn();

                }).catch(() => {
                    $('.page-open').fadeOut();
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                })



        },
        page_new_block()
        {

            $('.box-hiden').fadeIn();

            $('.new-cost-public-page-12').fadeOut();

            $('.new-cost-public-page-13').fadeIn();


        },

        open_delete_block(id)
        {
            this.id_block = id
            $('.page-open').fadeOut();
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-14').fadeIn();


        },
        open_edit_block(name, id)
        {
            this.id_block = id

            this.name_edit_block = name
            $('.page-open').fadeOut();
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-15').fadeIn();

        },
        show_user_block(id){

            $('.page-open').fadeOut();
            $('.box-hiden').fadeIn();
            $('.page-load-pro').fadeIn();

            if (this.user_block != id) {

                this.user_block = id

                axios.post('/panel/admin/admin/get/user/block/'+id).then((res) => {

                    $('.page-open').fadeOut();
                    this.user_data_block = res.data

                    $('.box-hiden').fadeIn();

                    $('.new-cost-public-page-16').fadeIn();



                }).catch(() => {
                    $('.page-open').fadeOut();
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                })

            } else {
                $('.box-hiden').fadeIn();

                $('.new-cost-public-page-16').fadeIn();
            }

        },
        ok_delete_block()
        {

            $('.page-open').fadeOut();
            $('.box-hiden').fadeIn();
            $('.page-load-pro').fadeIn();

            axios.post('/panel/admin/admin/delete/block/'+this.id_block).then((res) => {

                $('.page-open').fadeOut();

                $('.page-ok').fadeIn();


                setTimeout(()=>{
                    return location.reload();


                }, 2000)

            }).catch(() => {
                $('.page-open').fadeOut();
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();
            })

        },

        open_block()
        {

            $('.box-hiden').fadeIn();
            $('.page-load-pro').fadeIn();

            if (this.data_block) {

                axios.post('/panel/admin/admin/show/block').then((res) => {

                    this.data_block = res.data.data

                    $('.page-load-pro').fadeOut();

                    $('.new-cost-public-page-12').fadeIn();

                }).catch(() => {
                    $('.page-open').fadeOut();
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                })
            }else {
                $('.page-load-pro').fadeOut();

                $('.new-cost-public-page-12').fadeIn();
            }
        },

        open_script_art(id, token)
        {
            $('.box-hiden').fadeIn();


                $('.page-load-pro').fadeIn();

                this.cost_id = id;

                axios.post('/admin/'+token+'/article/script/'+id).then((res) => {

                    const htmlContent = res.data.script || '<p>محتوا دریافت نشد</p>';

                    // اگر ادیتور ساخته نشده بود، بسازش
                    if (!window.editorInstance) {
                        window.loadMonacoEditor(htmlContent);
                    } else {
                        // اگر از قبل ساخته شده، فقط مقدار رو آپدیت کن
                        window.updateMonacoContent(htmlContent);
                    }

                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeIn();

                }).catch(() => {
                    $('.page-open').fadeOut();
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                })


        },

        open_meta_art(id, token)
        {
            $('.box-hiden').fadeIn();


            $('.page-load-pro').fadeIn();

            this.cost_id = id;
            this.mode_art = 'meta';

            axios.post('/admin/'+token+'/article/meta/'+id).then((res) => {

                const htmlContent = res.data || '<p>محتوا دریافت نشد</p>';

                // اگر ادیتور ساخته نشده بود، بسازش
                if (!window.editorInstance) {
                    window.loadMonacoEditor(htmlContent);
                } else {
                    // اگر از قبل ساخته شده، فقط مقدار رو آپدیت کن
                    window.updateMonacoContent(htmlContent);
                }

                $('.page-load-pro').fadeOut();
                $('.new-cost-public-page-1').fadeIn();

            }).catch(() => {
                $('.page-open').fadeOut();
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();
            })


        },
        open_page_versions()
        {

            $('.box-hiden').fadeIn()

            if (this.data_veriosn == null) {

                $('.page-load-pro').fadeIn();

                axios.post('/panel/versions').then((res)=>{

                    this.data_veriosn = res.data

                    $('.page-load-pro').fadeOut();

                    $('.new-cost-public-page-new-version').fadeIn()

                }).catch(()=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    $('.page-error').fadeIn();

                })

            }else {

                $('.new-cost-public-page-new-version').fadeIn()

            }
        },
        open_edit_zarin_request(id){
            this.id_comment = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
        },
        open_new_link_pay()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()

        },
        open_det_world_admin(id, token)
        {
            $('.box-hiden').fadeIn();

            $('.page-load-pro').fadeIn();


            if (id != this.id_chat_admin_2) {

                this.id_chat_admin_2 = id

                axios.post('/admin/'+token+'/get/data/world/'+id).then((res)=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    this.data_support_admin_2 = res.data

                    $('.new-cost-public-page-2').fadeIn();

                }).catch(()=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    $('.page-error').fadeIn();

                })

            } else {

                $('.page-load-pro').fadeOut();


                $('.new-cost-public-page-2').fadeIn();

            }
        },
        show_det_user_admin(id, token)
        {


            $('.box-hiden').fadeIn();

            $('.page-load-pro').fadeIn();


            if (id != this.id_chat_admin) {

                this.id_chat_admin = id

                axios.post('/admin/'+token+'/get/data/user/'+id).then((res)=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    this.data_support_admin = res.data

                    $('.new-cost-public-page-1').fadeIn();

                }).catch(()=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    $('.page-error').fadeIn();

                })

            } else {

                $('.page-load-pro').fadeOut();


                $('.new-cost-public-page-1').fadeIn();

            }


        },
        show_det_plane_admin(id, token)
        {


            $('.box-hiden').fadeIn();

            $('.page-load-pro').fadeIn();


            if (id != this.id_chat_admin) {

                this.id_chat_admin = id

                axios.post('/admin/'+token+'/get/data/plane/'+id).then((res)=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    this.data_support_admin = res.data

                    $('.new-cost-public-page-1').fadeIn();

                }).catch(()=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    $('.page-error').fadeIn();

                })

            } else {

                $('.page-load-pro').fadeOut();


                $('.new-cost-public-page-1').fadeIn();

            }


        },
        open_tiket_admin(id, token)
        {

            $('.box-hiden').fadeIn();

            $('.page-load-pro').fadeIn();


            if (id != this.id_chat_admin) {

                this.id_chat_admin = id

                axios.post('/admin/'+token+'/tiket/public', {id:this.id_chat_admin}).then((res)=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    this.data_support_admin = res.data

                    $('.new-cost-public-page-1').fadeIn();

                }).catch(()=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    $('.page-error').fadeIn();

                })

            } else {

                $('.page-load-pro').fadeOut();


                $('.new-cost-public-page-1').fadeIn();

            }

        },
        is_null(data){


            if (data != null) {

                return true;

            } else {

                return false;

            }

        },
        open_login_admin()
        {
            $('.box-hiden').fadeIn();

            $('.new-cost-public-page-1').fadeIn();

        },
        open_help_admin(id, token)
        {

            $('.box-hiden').fadeIn();

            $('.page-load-pro').fadeIn();

            if (id != this.id_chat_admin) {

                this.id_chat_admin = id

                axios.post('/admin/'+token+'/chat/public', {id:this.id_chat_admin}).then((res)=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    this.data_support_admin = res.data

                    console.log(res.data);

                    $('.new-cost-public-page-1').fadeIn();

                }).catch(()=>{

                    $('.page-open').fadeOut();

                    $('.page-load-pro').fadeOut();

                    $('.page-error').fadeIn();

                })

            } else {

                $('.page-load-pro').fadeOut();


                $('.new-cost-public-page-1').fadeIn();

            }


        },
        open_menu_mobile_admin()
        {

            $('.menu-mobile').fadeToggle();

        },
        new_chat_admin()
        {
            $('.new-cost-public-page-1').fadeOut();
            $('.new-cost-public-page-2').fadeIn();

        },
        open_support_page()
        {

            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-1').fadeIn();

        },
        open_edit_name(){
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-11').fadeIn();

        },
        edit_item_save_cost(id, price){
            this.id_save_item = id
            this.price_save_cost_edit = price
            $('.page-open').fadeOut();
            $('.new-cost-public-page-25').fadeIn();
        },
        delete_item_save_cost(id){

            this.id_save_item = id
            $('.page-open').fadeOut();
            $('.new-cost-public-page-20').fadeIn();

        },
        open_edit_save(id)
        {


            this.id_save = id
            $('.new-cost-public-page-17').fadeOut();
            $('.page-load-pro').fadeIn();

            axios.post('/panel/costs/admin/get/det/save', {id:this.id_save}).then((res)=>{

                $('.page-open').fadeOut();
                $('.page-load-pro').fadeOut();
                this.data_det_save_cost = res.data
                console.log(this.data_det_save_cost);

                $('.new-cost-public-page-19').fadeIn();



            }).catch(()=>{

                $('.page-open').fadeOut();
                $('.page-load-pro').fadeOut();

                return $('.page-error').fadeIn();

            })


        },
        open_ok_new_save(id)
        {


            this.id_save = id
            $('.new-cost-public-page-17').fadeOut();
            $('.new-cost-public-page-16').fadeIn();

        },
        open_delete_save(id)
        {


            this.id_save = id
            $('.new-cost-public-page-17').fadeOut();
            $('.new-cost-public-page-18').fadeIn();

        },
        send_save_cost_admin()
        {
            $('.page-load-pro').fadeIn();
            if (this.save_name.length >= 5 && this.save_name.length <= 32) {

                if (this.save_name != null && this.save_name != '' ) {

                    axios.post('/panel/costs/admin/save/cost/one/'+this.cost_id, {name:this.save_name}).then((res)=>{

                        $('.page-open').fadeOut();
                        $('.page-load-pro').fadeOut();

                        $('.page-ok-new').fadeIn();

                        setTimeout(()=>{
                            return location.reload();


                        }, 2000)


                    }).catch(()=>{

                        $('.page-open').fadeOut();
                        $('.page-load-pro').fadeOut();

                        return $('.page-error').fadeIn();

                    })

                    return true;

                }else {


                    return this.error_save_name = 'لطفا در بستری درست مقدار وارد کنید. ابتدا صفحه را مجدد بارگذاری کنید سپس مجدد امتحان کنید.'


                }


            }else{
                return this.error_save_name = 'نام نمیتواند کمتر 5 کارکتر یا بیشتر از 32 کارکتر باشد.'

            }



        },
        open_save_page(id){
            $('.box-hiden').fadeIn();
            this.cost_id = id


            $('.new-cost-public-page-15').fadeIn();
        },
        open_save_page_cost()
        {
            $('.box-hiden').fadeIn();

            $('.page-load-pro').fadeIn();

            if (this.data_save_name.length == 0) {

                axios.post('/panel/costs/admin/get/save/cost').then((res)=>{

                    this.data_save_name = res.data
                    $('.page-load-pro').fadeOut();

                    $('.new-cost-public-page-17').fadeIn();

                }).catch(()=>{

                    $('.page-open').fadeOut();
                    $('.page-load-pro').fadeOut();

                    return $('.page-error').fadeIn();

                })
            } else {

                $('.new-cost-public-page-17').fadeIn();

                $('.page-load-pro').fadeOut();


            }


        },
        send_save_cost(mode)
        {

            this.error_save_name = null

            if (this.save_name.length >= 5 && this.save_name.length <= 32) {

                if (this.save_name != null && this.save_name != '') {


                    if (this.mode_save == 'size') {

                        axios.post('/panel/costs/admin/save/cost/'+this.mode_save, {data:this.data_price_cal, name:this.save_name}).then((res)=>{

                            $('.page-open').fadeOut();
                            $('.page-ok-new').fadeIn();

                            setTimeout(()=>{
                                return location.reload();


                            }, 2000)


                        }).catch(()=>{


                        })

                        return true;

                    }

                    if (this.mode_save == 'family') {

                        axios.post('/panel/costs/admin/save/cost/'+this.mode_save, {data:this.data_price_cal, name:this.save_name}).then((res)=>{

                            $('.page-open').fadeOut();
                            $('.page-ok-new').fadeIn();

                            setTimeout(()=>{
                                return location.reload();


                            }, 2000)


                        }).catch(()=>{



                        })
                        return true;

                    }

                    if (this.mode_save == 'all') {

                        axios.post('/panel/costs/admin/save/cost/'+this.mode_save, {data:this.data_price_cal, name:this.save_name}).then((res)=>{

                            $('.page-open').fadeOut();
                            $('.page-ok-new').fadeIn();

                            setTimeout(()=>{
                                return location.reload();


                            }, 2000)


                        }).catch(()=>{



                        })
                        return true;

                    } else {
                        return this.error_save_name = 'لطفا در بستری درست مقدار وارد کنید. ابتدا صفحه را مجدد بارگذاری کنید سپس مجدد امتحان کنید.'

                    }


                } else {
                    return this.error_save_name = 'لطفا در بستری درست مقدار وارد کنید. ابتدا صفحه را مجدد بارگذاری کنید سپس مجدد امتحان کنید.'

                }


            }else {
                return this.error_save_name = 'نام نمیتواند کمتر 5 کارکتر یا بیشتر از 32 کارکتر باشد.'

            }


        },
        text_fun(){

            alert('Ok Test')

        },
        open_edit_block_one(id){
            this.block_id_edit = id
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-17').fadeIn();



        },

        none_block_user()
        {

            axios.post('/panel/admin/admin/none/block/'+this.block_id_edit).then((res)=>{

                $('.page-open').fadeOut();
                $('.page-ok-edit').fadeIn();

                setTimeout(()=>{
                    return location.reload();


                }, 2000)


            }).catch(()=>{

                $('.page-open').fadeOut();
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();

            })

        },
         handleSelectChange(event) {
            const selectedValue = event.target.value;
            console.log("Selected value: ", selectedValue);
            alert('ok test')
        },
        set_if_mode() {


            const selectedIndex = this.value_if_mode_cost_add_user;
            if (!this.id_if_mode.includes(selectedIndex)) {
                this.id_if_mode.push(selectedIndex)
                var html_if_mode = {
                    home_size_up: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">مقدار بزرگتر از متراژ</p>
                        <input type="text" class="input-sa mx-1" name="if_mode[home_size_up]" placeholder="130">
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_size_down: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">مقدار کوچکتر از متراژ</p>
                        <input type="text" class="input-sa mx-1" name="if_mode[home_size_down]" placeholder="130">
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_size_bet: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <div class="d-flex flex-column">
                            <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">مقدار کوچکتر از متراژ</p>
                            <input type="text" class="input-sa mx-1" name="if_mode[home_size_bet][down]" placeholder="150">
                        </div>
                        <div class="d-flex flex-column">
                            <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">مقدار بزرگتر از متراژ</p>
                            <input type="text" class="input-sa mx-1" name="if_mode[home_size_bet][up]" placeholder="130">
                        </div>
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_family_up: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد خانواده بیشتر مساوی</p>
                        <input type="text" class="input-sa mx-1" name="if_mode[home_family_up]" placeholder="130">
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_family_down: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد خانواده کمتر مساوی</p>
                        <input type="text" class="input-sa mx-1"  name="if_mode[home_family_down]" placeholder="130">
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_family_bet: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <div class="d-flex flex-column">
                            <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد خانواده بیشتر</p>
                            <input type="text" class="input-sa mx-1"  name="if_mode[home_family_bet][up]" placeholder="2">
                        </div>
                        <div class="d-flex flex-column">
                            <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد خانواده کمتر </p>
                            <input type="text" class="input-sa mx-1"  name="if_mode[home_family_bet][down]" placeholder="6">
                        </div>
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_store: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">بر اساس انباری</p>
                        <select class="select-sa" name="if_mode[home_store]" id="select_user_by_edit">
                            <option dir="rtl" value="دارد">انباری دار</option>
                            <option dir="rtl" value="ندارد">بدون انباری</option>
                        </select>
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_parking: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">بر اساس پارکینگ</p>
                        <select class="select-sa" name="if_mode[home_parking]" id="select_user_by_edit">
                            <option dir="rtl" value="دارد">پارکینگ دار</option>
                            <option dir="rtl" value="ندارد">بدون پارکینگ</option>
                        </select>
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_type: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">بر اساس مالکیت</p>
                        <select class="select-sa" name="if_mode[home_type]" id="select_user_by_edit">
                            <option dir="rtl" value="مالک">مالک</option>
                            <option dir="rtl" value="اجاره">اجاره</option>
                        </select>
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_room_up: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد اتاق بیشتر</p>
                        <input type="text" class="input-sa mx-1" name="if_mode[home_room_up]" placeholder="5">
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_room_down: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد اتاق کمتر</p>
                        <input type="text" class="input-sa mx-1" name="if_mode[home_room_down]" placeholder="2">
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_room_bet: `<div class="d-flex justify-content-between align-items-center my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
                        <div class="d-flex flex-column">
                            <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد اتاق بیشتر</p>
                            <input type="text" class="input-sa mx-1" name="if_mode[home_room_bet][up]" placeholder="5">
                        </div>
                        <div class="d-flex flex-column">
                            <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">تعداد اتاق کمتر</p>
                            <input type="text" class="input-sa mx-1" name="if_mode[home_room_bet][down]" placeholder="4">
                        </div>
                        <i class="bi bi-trash3 my-pointer" style="color: red"></i>
                    </div>`,
                    home_block: `<div data-key="home_block" class="d-flex flex-column my-2 bg-sa-6 p-2 rounded-2" dir="rtl">
    <p class="my-f-9 my-font-IYM co-sa-1 text-center mx-1">بر اساس بلوک</p>
    <select class="select-sa" onchange="handleStackedSelect(event)">
        <option value=""></option>
        ${this.user_blocks.map(item => `<option value="${item.id}">${item.name}</option>`).join('')}
    </select>
    <input type="hidden" id="hidden_input_blocks" name="if_mode[home_block]">
    <div id="selected_block_names" class="mt-2 d-flex flex-wrap gap-1"></div>
    <i class="bi bi-trash3 my-pointer" style="color: red"></i>
</div>
                `
                };

                const html = document.getElementById('if_modes');
                this.value_if_mode_cost_add_user = null;

                let newDiv;

                switch (selectedIndex) {
                    case 0:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_size_up);
                        break;
                    case 1:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_size_down);
                        break;
                    case 2:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_size_bet);
                        break;
                    case 3:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_family_up);
                        break;
                    case 4:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_family_down);
                        break;
                    case 5:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_family_bet);
                        break;
                    case 6:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_store);
                        break;
                    case 7:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_parking);
                        break;
                    case 8:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_type);
                        break;
                    case 9:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_room_up);
                        break;
                    case 10:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_room_down);
                        break;
                    case 11:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_room_bet);
                        break;
                    case 12:
                        newDiv = document.createRange().createContextualFragment(html_if_mode.home_block);
                        break;
                    default:
                        console.log("Invalid selection");
                }

                // اضافه کردن عنصر جدید به داکیومنت
                if (newDiv) {
                    html.prepend(newDiv);



                    const deleteIcons = html.querySelectorAll('.bi-trash3');
                    deleteIcons.forEach((icon) => {
                        icon.addEventListener('click', this.removeElement);  // استفاده از تابع مجزا removeElement
                    });
                }
            }
        }
        ,
        removeElement(event) {
            const icon = event.target;  // آیکن سطل زباله
            const divToRemove = icon.closest('.d-flex');  // پیدا کردن div والد آیکن

            if (divToRemove) {
                // پیدا کردن ایندکس عنصر حذف‌شده
                const divIndex = Array.from(divToRemove.parentNode.children).indexOf(divToRemove);

                // حذف ایندکس از آرایه id_if_mode
                if (divIndex > -1) {
                    // حذف ایندکس از آرایه
                    this.id_if_mode.splice(divIndex, 1);
                }

                // حذف div از DOM
                divToRemove.remove();

                // اگر نیاز دارید که بعد از حذف دوباره آیتم‌های انتخاب‌شده رو بسازید، باید از اینجا تابعی برای ساخت دوباره استفاده کنید
                this.rebuildSelectOptions();
            }
        }
        ,

        rebuildSelectOptions() {
            const selectElement = document.getElementById('select_if_mode');
            if (!selectElement) return;

            // پاک کردن تمام گزینه‌ها
            selectElement.innerHTML = '';

            // اضافه کردن دوباره گزینه‌ها از `user_blocks`
            this.user_blocks.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                selectElement.appendChild(option);
            });
        },


        search_learn()
        {

            if (this.text_search_learn != '') {


                axios.post('/help/search', {data:this.text_search_learn}).then((res)=>{

                    if (res.data.length) {

                        this.help_search = res.data

                    }else {

                        this.help_search = []

                    }


                }).catch(()=>{
                    this.help_search = []

                })
            }

            this.help_search = []


        },
        get_category_article()
        {

            if (this.id_comment != 0) {


                axios.post('/article/search/category', {id:this.id_comment}).then((res)=>{

                    if (res.data.length) {

                        this.article_search = res.data

                    }else {

                        this.article_search = ['null']

                    }


                }).catch(()=>{
                    this.article_search = ['null']

                })
            }

            this.article_search = []

        },
        open_debt_user_page()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-19').fadeIn()

        },
        open_script_art(id, token)
        {
            $('.box-hiden').fadeIn();


                $('.page-load-pro').fadeIn();

                this.cost_id = id;
                this.mode_art = 'script';

                axios.post('/admin/'+token+'/article/script/'+id).then((res) => {

                    const htmlContent = res.data.script || '<p>محتوا دریافت نشد</p>';

                    // اگر ادیتور ساخته نشده بود، بسازش
                    if (!window.editorInstance) {
                        window.loadMonacoEditor(htmlContent);
                    } else {
                        // اگر از قبل ساخته شده، فقط مقدار رو آپدیت کن
                        window.updateMonacoContent(htmlContent);
                    }

                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeIn();

                }).catch(() => {
                    $('.page-open').fadeOut();
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                })


        },
        get_debt_user(){

            $('.page-load-pro').fadeIn()
            if (this.user_id_for_debt > 0) {



                axios.post('/panel/costs/get/debts', {id:this.user_id_for_debt}).then((res)=>{

                    if (res.data.length) {
                        this.data_debt_user = res.data

                    }else {

                        this.data_debt_user = []

                    }


                }).catch(()=>{

                    this.data_debt_user = []

                    $('.new-cost-public-page-19').fadeOut()

                    $('.page-error').fadeIn()

                })

                $('.page-load-pro').fadeOut()

            }

            this.data_debt_user = []

        },
        search_articel()
        {

            if (this.text_search_learn != '') {


                axios.post('/article/search', {data:this.text_search_learn}).then((res)=>{

                    if (res.data.length) {

                        this.help_search = res.data

                    }else {

                        this.help_search = []

                    }


                }).catch(()=>{
                    this.help_search = []

                })
            }

            this.help_search = []


        },
        open_list_menu_mobile()
        {
            $('#list_menu_mobile').stop().slideToggle()

        },
        open_list_help(id){
            $('.menu-profile-pc').stop().slideUp()
            $('#help_box_'+id).stop().slideToggle()
            $('#help_box_mobile_'+id).stop().slideToggle()
        },
        edit_status_by_user()
        {
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()

            if (this.data_edit_user_by.length) {

                setTimeout(()=>{

                    $('.page-load-pro').fadeOut()
                    $('.new-cost-public-page-14').fadeIn()

                }, 500)
            } else {

                axios.get('/panel/costs/admin/get/all').then((res) =>{

                    this.data_edit_user_by = res.data

                    setTimeout(()=>{

                        $('.page-load-pro').fadeOut()
                        $('.new-cost-public-page-14').fadeIn()

                    }, 500)


                }).catch(()=>{

                    $('.new-cost-public-page-14').fadeOut()
                    $('.page-error').fadeIn()

                })

            }



        },
        open_off_page()
        {

            $('.page-off').fadeIn()

        },
        cls_pages_page_off(){
            $('.page-off').fadeOut()
        },
        edit_plane(id)
        {
            $('.page-load-pro').fadeIn()
            $('.new-cost-public-page-3').fadeOut()

            axios.post('/panel/admin/admin/edit/plane', {id:id}).then((res) =>{

                this.data_factor = res.data
                $('.page-load-pro').fadeOut()
                $('.new-cost-public-page-3').fadeOut()
                $('.new-cost-public-page-10').fadeIn()


            }).catch(()=>{

                $('.page-load-pro').fadeOut()
                $('.new-cost-public-page-3').fadeOut()
                $('.page-error').fadeIn()

            })

        },
        export_user()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-9').fadeIn()
        },
        open_new_desc_user_only()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-6').fadeIn()

        },
        preview_files(e){
            if (e.target.files[0].size < 5000000) {

                if (e.target.files[0].type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {

                    return this.file_excel = e.target.files[0]

                }
                let $el = $('.file-upload-excel');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();


                return $('.page-error-one-format-excel').fadeIn()

            }

            let $el = $('.file-upload-excel');
            $el.wrap('<form>').closest('form').get(0).reset();
            $el.unwrap();

            return $('.page-error-one-size-excel').fadeIn()

        },
        send_ok_file_excel_licence()
        {

            $('.page-load-pro').fadeIn()
            $('.new-cost-public-page-21').fadeOut()
            $('.new-cost-public-page-20').fadeOut()

            axios.post('/licence/import/user/create', {users:this.output_excel_accept}).then((res) =>{

                if (res.data == 'OK') {

                    $('.page-load-pro').fadeOut()
                    $('.page-ok').fadeIn();

                    setTimeout(()=>{
                        return location.reload();


                    }, 2000)

                } else {



                    $('.page-load-pro').fadeOut()

                    $('.page-error').fadeIn()

                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()
                $('.new-cost-public-page-21').fadeOut()
                $('.page-error').fadeIn()

            })

        },
        send_ok_file_excel()
        {

            $('.page-load-pro').fadeIn()

            axios.post('/panel/admin/admin/pay/excel', {users:this.output_excel_accept}).then((res) =>{

                if (res.data == 'OK') {

                    $('.page-load-pro').fadeOut()
                    $('.new-cost-public-page-5').fadeOut()
                    $('.alert-pay-excel').fadeIn();

                } else {



                    $('.new-cost-public-page-5').fadeOut()
                    $('.page-load-pro').fadeOut()

                    $('.page-error').fadeIn()

                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()
                $('.new-cost-public-page-5').fadeOut()
                $('.page-error').fadeIn()

            })

        },
        send_ok_file_excel_cost()
        {

            $('.page-open').fadeOut()
            $('.page-load-pro').fadeIn()

            axios.post('/panel/costs/admin/import/user/cost/'+this.cost_id, {users:this.output_excel_accept}).then((res) =>{

                console.log(res.data);


                if (res.data == 'OK') {

                    $('.page-load-pro').fadeOut()
                    $('.new-cost-public-page-7').fadeOut()
                    $('.page-ok-edit').fadeIn();

                    setTimeout(()=>{
                        return location.reload();


                    }, 2000)

                } else {



                    $('.new-cost-public-page-5').fadeOut()
                    $('.page-load-pro').fadeOut()

                    $('.page-error').fadeIn()

                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()
                $('.new-cost-public-page-5').fadeOut()
                $('.page-error').fadeIn()

            })

        },
        send_ok_file_excel_only()
        {

            $('.page-load-pro').fadeIn();

            axios.post('/panel/admin/admin/import/user/det/excel', {users:this.output_excel_accept}).then((res) =>{

                console.log(res.data);


                if (res.data == 'OK') {

                    $('.page-load-pro').fadeOut()
                    $('.new-cost-public-page-7').fadeOut()
                    $('.page-ok-edit').fadeIn();

                    setTimeout(()=>{
                        return location.reload();


                    }, 2000)

                } else {



                    $('.new-cost-public-page-5').fadeOut()
                    $('.page-load-pro').fadeOut()

                    $('.page-error').fadeIn()

                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()
                $('.new-cost-public-page-5').fadeOut()
                $('.page-error').fadeIn()

            })

        },
        send_file_excel_cost()
        {

            if (this.file_excel) {
            if (this.file_excel.size < 5000000) {

                if (this.file_excel.type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {

                    $('.page-load-pro').fadeIn()

                    var formData = new FormData();

                    formData.append("excel_file", this.file_excel);

                    return axios.post('/panel/costs/admin/new/user/excel', formData, {
                        headers: {
                        'Content-Type': 'multipart/form-data'
                        }
                    }).then((res)=>{
                        if (res.data) {
                            $('.page-load-pro').fadeOut()

                            this.output_excel_accept = res.data.accept[0]
                            this.output_excel_reject = res.data.reject[0]
                            this.output_excel_error = res.data.error[0]
                            this.new_price_excel = res.data.price


                            $('.new-cost-public-page-2').fadeOut()


                            $('.new-cost-public-page-13').fadeIn()

                        }
                    }).catch((res)=>{

                        $('.page-load-pro').fadeOut()
                        $('.new-cost-public-page-2').fadeOut()

                        $('.page-error').fadeIn()

                    })


                }
                let $el = $('.file-upload-excel');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();


                return $('.page-error-one-format-excel').fadeIn()

            }               let $el = $('.file-upload-excel');
            $el.wrap('<form>').closest('form').get(0).reset();
            $el.unwrap();

            return $('.page-error-one-size-excel').fadeIn()             }



        },

        send_file_excel()
        {
            if (this.file_excel) {

            if (this.file_excel.size < 5000000) {


                if (this.file_excel.type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {

                    $('.page-load-pro').fadeIn()

                    var formData = new FormData();

                    formData.append("excel_file", this.file_excel);

                    return axios.post('/panel/admin/admin/new/user/excel', formData, {
                        headers: {
                        'Content-Type': 'multipart/form-data'
                        }
                    }).then((res)=>{
                        if (res.data) {
                            $('.page-load-pro').fadeOut()

                            this.output_excel_accept = res.data.accept[0]
                            this.output_excel_reject = res.data.reject[0]
                            this.output_excel_error = res.data.error[0]
                            this.new_price_excel = res.data.price
                            this.off_excel = res.data.off
                            this.next_price_off_new_price_excel = res.data.next_price_off_new_price_excel

                            $('.new-cost-public-page-4').fadeOut()


                            $('.new-cost-public-page-5').fadeIn()

                        }
                    }).catch((res)=>{

                        $('.page-load-pro').fadeOut()

                        $('.page-error').fadeIn()

                    })


                }
                let $el = $('.file-upload-excel');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();


                return $('.page-error-one-format-excel').fadeIn()

            }

            let $el = $('.file-upload-excel');
            $el.wrap('<form>').closest('form').get(0).reset();
            $el.unwrap();

            return $('.page-error-one-size-excel').fadeIn()
        }

        },

        send_file_excel_licence()
        {
            if (this.file_excel) {


            if (this.file_excel.size < 5000000) {


                if (this.file_excel.type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {

                    $('.page-load-pro').fadeIn()
                    $('.new-cost-public-page-20').fadeOut()

                    var formData = new FormData();

                    formData.append("excel_file", this.file_excel);

                    return axios.post('/licence/import/user', formData, {
                        headers: {
                        'Content-Type': 'multipart/form-data'
                        }
                    }).then((res)=>{
                        if (res.data) {
                            $('.page-load-pro').fadeOut()

                            this.output_excel_accept = res.data.accept[0]
                            this.output_excel_reject = res.data.reject[0]
                            this.output_excel_error = res.data.error[0]

                            $('.new-cost-public-page-20').fadeOut()


                            $('.new-cost-public-page-21').fadeIn()

                        }
                    }).catch((res)=>{

                        $('.page-load-pro').fadeOut()

                        $('.page-error').fadeIn()

                    })


                }
                let $el = $('.file-upload-excel');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();


                return $('.page-error-one-format-excel').fadeIn()

            }

            let $el = $('.file-upload-excel');
            $el.wrap('<form>').closest('form').get(0).reset();
            $el.unwrap();

            return $('.page-error-one-size-excel').fadeIn()
        }

        },


        send_file_excel_only()
        {

            if (this.file_excel) {

            if (this.file_excel.size < 5000000) {


                if (this.file_excel.type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {

                    $('.page-load-pro').fadeIn()

                    var formData = new FormData();

                    formData.append("excel_file", this.file_excel);

                    return axios.post('/panel/admin/admin/new/user/det', formData, {
                        headers: {
                        'Content-Type': 'multipart/form-data'
                        }
                    }).then((res)=>{

                        if (res.data) {
                            console.log(res.data);

                            $('.page-load-pro').fadeOut()

                            this.output_excel_accept = res.data.accept[0]
                            this.output_excel_reject = res.data.reject[0]
                            this.output_excel_error = res.data.error[0]

                            $('.new-cost-public-page-6').fadeOut()


                            $('.new-cost-public-page-7').fadeIn()

                        }
                    }).catch((res)=>{

                        $('.page-load-pro').fadeOut()

                        $('.page-error').fadeIn()

                    })


                }
                let $el = $('.file-upload-excel');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();


                return $('.page-error-one-format-excel').fadeIn()

            }

            let $el = $('.file-upload-excel');
            $el.wrap('<form>').closest('form').get(0).reset();
            $el.unwrap();

            return $('.page-error-one-size-excel').fadeIn()
        }

        },
        open_new_desc_user()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeIn()
        },
        cls_pages_yoy()
        {
            $('.page-error-one-format-excel').fadeOut()
        },
        cls_pages_yoy_2()
        {
            $('.page-error-one-size-excel').fadeOut()
        },
        render_excel()
        {

            $('.page-report-show').fadeOut()

            $('.page-load-pro').fadeIn()

            axios.post('/panel/report/excel', {data:this.data_reports}).then((res) =>{

                $('.page-load-pro').fadeOut()

                $('.excel-ok').fadeIn();

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })

        },
        view_report_chart()
        {

            this.chart_status = false

            $('.page-report-show').fadeOut()

            $('.box-hiden').fadeIn()

            axios.post('/panel/report/cost/chart', {date_e:this.date_report_e, date_s:this.date_report_s, model:this.date_report_model}).then((res) =>{

                $('.page-load-pro').fadeOut()

                if (res.data == 'Error:Days') {

                    $('.page-error-report').fadeIn();

                }else {

                    this.data_report_data = res.data.data

                    this.data_report_label = res.data.label

                    $('.new-page-show-report').fadeIn();

                    this.$nextTick(()=>{
                        this.chart_status = true
                    })
                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })



        },
        view_report_chart_all()
        {

            this.chart_status = false

            $('.page-report-show').fadeOut()

            $('.box-hiden').fadeIn()

            axios.post('/panel/report/chart/price', {date_e:this.date_report_e, date_s:this.date_report_s, model:this.date_report_model}).then((res) =>{

                $('.page-load-pro').fadeOut()

                if (res.data == 'Error:Days') {

                    $('.page-error-report').fadeIn();

                }else {

                    console.log(res.data);


                    this.data_report_data = res.data.data

                    this.data_report_label = res.data.label

                    $('.new-page-show-report').fadeIn();

                    this.$nextTick(()=>{
                        this.chart_status = true
                    })
                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })



        },

        view_report_chart_all_user()
        {

            this.chart_status = false

            $('.page-report-show').fadeOut()

            $('.box-hiden').fadeIn()

            axios.post('/panel/report/chart/user/price', {date_e:this.date_report_e, date_s:this.date_report_s, model:this.date_report_model}).then((res) =>{

                $('.page-load-pro').fadeOut()

                if (res.data == 'Error:Days') {

                    $('.page-error-report').fadeIn();

                }else {

                    console.log(res.data);


                    this.data_report_data = res.data.data

                    this.data_report_label = res.data.label

                    $('.new-page-show-report').fadeIn();

                    this.$nextTick(()=>{
                        this.chart_status = true
                    })
                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })



        },

        view_report_chart_all_payment()
        {

            this.chart_status = false

            $('.page-report-show').fadeOut()

            $('.box-hiden').fadeIn()

            axios.post('/panel/report/payment/chart', {date_e:this.date_report_e, date_s:this.date_report_s, model:this.date_report_model}).then((res) =>{

                $('.page-load-pro').fadeOut()

                if (res.data == 'Error:Days') {

                    $('.page-error-report').fadeIn();

                }else {

                    console.log(res.data);


                    this.data_report_data = res.data.data

                    this.data_report_label = res.data.label

                    $('.new-page-show-report').fadeIn();

                    this.$nextTick(()=>{
                        this.chart_status = true
                    })
                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })

        },

        report_data(model, id_e = 'date_report_e', id_s = 'date_report_s')
        {

            const date_e = document.getElementById(id_e).value;
            this.date_report_e = document.getElementById(id_e).value;

            const date_s = document.getElementById(id_s).value;
            this.date_report_s = document.getElementById(id_s).value;

            this.date_report_model = model;

            $('.page-report').fadeOut()

            $('.box-hiden').fadeIn()

            $('.page-load-pro').fadeIn()



            axios.post('/panel/report/cost', {date_e:date_e, date_s:date_s, model:model}).then((res) =>{

                $('.page-load-pro').fadeOut()

                if (res.data.length  == 0) {

                    $('.page-none-data').fadeIn()

                } else {


                    this.data_reports = res.data

                    $('.page-report-show').fadeIn()

                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })

        },

        report_data_all(model, id_e = 'date_report_e', id_s = 'date_report_s')
        {

            const date_e = document.getElementById(id_e).value;
            this.date_report_e = document.getElementById(id_e).value;

            const date_s = document.getElementById(id_s).value;
            this.date_report_s = document.getElementById(id_s).value;

            this.date_report_model = model;

            $('.page-report').fadeOut()

            $('.box-hiden').fadeIn()

            $('.page-load-pro').fadeIn()



            axios.post('/panel/report', {date_e:date_e, date_s:date_s, model:model}).then((res) =>{

                $('.page-load-pro').fadeOut()

                if (res.data.length  == 0) {

                    $('.page-none-data').fadeIn()

                } else {


                    this.data_reports = res.data

                    $('.page-report-show').fadeIn()

                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })

        },

        report_data_all_user(model, id_e = 'date_report_e', id_s = 'date_report_s')
        {

            const date_e = document.getElementById(id_e).value;
            this.date_report_e = document.getElementById(id_e).value;

            const date_s = document.getElementById(id_s).value;
            this.date_report_s = document.getElementById(id_s).value;

            this.date_report_model = model;

            $('.page-report').fadeOut()

            $('.box-hiden').fadeIn()

            $('.page-load-pro').fadeIn()



            axios.post('/panel/report/user', {date_e:date_e, date_s:date_s, model:model}).then((res) =>{

                $('.page-load-pro').fadeOut()

                if (res.data.length  == 0) {

                    $('.page-none-data').fadeIn()

                } else {


                    this.data_reports = res.data

                    $('.page-report-show').fadeIn()

                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })

        },

        report_data_all_payment(model, id_e = 'date_report_e', id_s = 'date_report_s')
        {

            const date_e = document.getElementById(id_e).value;
            this.date_report_e = document.getElementById(id_e).value;

            const date_s = document.getElementById(id_s).value;
            this.date_report_s = document.getElementById(id_s).value;

            this.date_report_model = model;

            $('.page-report').fadeOut()

            $('.box-hiden').fadeIn()

            $('.page-load-pro').fadeIn()



            axios.post('/panel/report/payment', {date_e:date_e, date_s:date_s, model:model}).then((res) =>{

                $('.page-load-pro').fadeOut()

                if (res.data.length  == 0) {

                    $('.page-none-data').fadeIn()

                } else {


                    console.log(res.data);


                    this.data_reports = res.data

                    $('.page-report-show').fadeIn()

                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })

        },

        report_data_all_factor(model, id_e = 'date_report_e', id_s = 'date_report_s')
        {

            const date_e = document.getElementById(id_e).value;
            this.date_report_e = document.getElementById(id_e).value;

            const date_s = document.getElementById(id_s).value;
            this.date_report_s = document.getElementById(id_s).value;

            this.date_report_model = model;

            $('.page-report').fadeOut()

            $('.box-hiden').fadeIn()

            $('.page-load-pro').fadeIn()



            axios.post('/panel/report/factors', {date_e:date_e, date_s:date_s, model:model}).then((res) =>{

                $('.page-load-pro').fadeOut()

                console.log(res.data);


                if (res.data.length  == 0) {

                    $('.page-none-data').fadeIn()

                } else {

                    this.data_reports = res.data

                    $('.page-report-show').fadeIn()

                }

            }).catch(()=>{

                $('.page-load-pro').fadeOut()

                $('.page-error').fadeIn()

            })

        },


        open_page_report()
        {

            $('.box-hiden').fadeIn()

            $('.page-report').fadeIn()

        },
        delete_mobile_index(index)
        {
            this.user_mobiles.splice(index, 1)

        },
        create_panel()
        {

            $('.page-load-pro').fadeIn()

            var mobiles = [];

            this.user_mobiles.map(function myFunction(data) {
                return mobiles.push(data[0]);
              });



            axios.post('/new/panel', {name: this.new_name_world, data:mobiles}).then((res) => {

                if (res.data.msg == 'error') {

                    const error_mobile = [...new Set(res.data.mobile)];
                    const error_name = [...new Set(res.data.name)];

                    this.error_mobile = error_mobile
                    this.error_name = error_name
                    $('.page-load-pro').fadeOut()
                    $('.page-install-8').fadeOut()
                    setTimeout(()=>{

                        $('.page-install-9').fadeIn()

                    }, 200)

                }

                if (res.data.msg == 'ok') {

                    $('.page-load-pro').fadeOut()
                    $('.page-install-8').fadeOut()
                    setTimeout(()=>{

                        $('.page-install-10').fadeIn()

                    }, 200)

                }

            }).catch(()=>{
                $('.page-load-pro').fadeOut()
                setTimeout(()=>{

                    $('.page-error').fadeIn()

                }, 200)

            })


        },

        create_panel_null()
        {

            $('.page-load-pro').fadeIn()

            var mobiles = [];

            this.user_mobiles.map(function myFunction(data) {
                return mobiles.push(data[0]);
              });



            axios.post('/user/panel', {name: this.new_name_world, data:mobiles}).then((res) => {

                if (res.data.msg == 'error') {

                    const error_mobile = [...new Set(res.data.mobile)];
                    const error_name = [...new Set(res.data.name)];

                    this.error_mobile = error_mobile
                    this.error_name = error_name
                    $('.page-load-pro').fadeOut()
                    $('.page-install-8').fadeOut()
                    setTimeout(()=>{

                        $('.page-install-9').fadeIn()

                    }, 200)

                }

                if (res.data.msg == 'ok') {

                    $('.page-load-pro').fadeOut()
                    $('.page-install-8').fadeOut()
                    setTimeout(()=>{

                        $('.page-install-10').fadeIn()

                    }, 200)

                }

            }).catch(()=>{
                $('.page-load-pro').fadeOut()
                setTimeout(()=>{

                    $('.page-error').fadeIn()

                }, 200)

            })


        },

        page_install_3(){

            this.status_new_mobile = true
            this.error_all_mobile = ''

            for (let x in this.user_mobiles) {

                this.user_mobiles[x][1] = ''

                const mobile = Number(this.user_mobiles[x][0])

                if (!Number.isInteger(mobile)) {

                    this.user_mobiles[x][1] = 'شماره باید به صورت عددی وارد شود'

                    this.status_new_mobile = false

                    continue

                }
                if (this.user_mobiles[x][0].length != 11) {


                    this.user_mobiles[x][1] = 'شماره همراه باید 11 رقمی باشد'

                    this.status_new_mobile = false

                    continue

                }

            }


            if (this.status_new_mobile) {

                $('.page-install-4').fadeOut('fast')

                setTimeout(()=>{

                    $('.page-install-5').fadeIn()

                }, 200)

            } else {

                this.error_all_mobile = 'خطا در شماره همراه های وارد شده'

            }


        },

        page_install_3_null(){

            this.status_new_mobile = true
            this.error_all_mobile = ''

            for (let x in this.user_mobiles) {

                this.user_mobiles[x][1] = ''

                const mobile = Number(this.user_mobiles[x][0])

                if (!Number.isInteger(mobile)) {

                    this.user_mobiles[x][1] = 'شماره باید به صورت عددی وارد شود'

                    this.status_new_mobile = false

                    continue

                }
                if (this.user_mobiles[x][0].length != 11) {


                    this.user_mobiles[x][1] = 'شماره همراه باید 11 رقمی باشد'

                    this.status_new_mobile = false

                    continue

                }

            }


            if (this.status_new_mobile) {

                $('.page-install-4').fadeOut('fast')

                setTimeout(()=>{

                    $('.page-install-5').fadeIn()

                }, 200)

            } else {

                this.error_all_mobile = 'خطا در شماره همراه های وارد شده'

            }


        },
        new_mobile_user()
        {
            this.user_mobiles.push(['',''])
        },
        delete_mobile_user()
        {
            this.user_mobiles.pop()
        },
        page_install_2(){
            this.error_name_world = ''

            if (this.new_name_world == '') {

                this.error_name_world = 'نام ساختمان نمی تواند خالی باشد'

                return true;

            }

            if (this.new_name_world.length <= 4 || this.new_name_world.length > 35) {

                this.error_name_world = 'نام ساختمان نمیتواند کمتر 4 کارکتر یا بیشتر از 35 کارکتر باشد'

                return true;

            }

            $('.page-install-2').fadeOut('fast')
            setTimeout(()=>{

                $('.page-install-3').fadeIn()
            }, 200)

        },
        page_install(next, page)
        {
            $('.page-install-'+page).fadeOut('fast')
            setTimeout(()=>{

                $('.page-install-'+next).fadeIn()
            }, 200)

        },

        open_list_image_pc()
        {
            $('.menu-profile-pc').stop().slideUp()
            $('#menu_list_edit_profile_image_pc').stop().slideToggle()
        },
        open_list_image_mobile()
        {
            $('.menu-profile').stop().slideUp()
        $('#menu_list_edit_profile_image_mobile').stop().slideToggle()
        },
        open_page_close(id)
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()
            this.id_comment = id
        },
        open_new_tiket()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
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
        auth_price_new_user()
        {

            $('.new-cost-public-page-10').fadeOut()
            $('.page-load-pro').fadeIn()

            axios.post('/panel/costs/admin/new/user/price', {id:this.user_voter_ids, price:parseInt(this.price_auto_new_user/this.user_id_search_all_temp.length)}).then((res) => {

                $('.page-load-pro').fadeOut()
                $('.page-ok-edit').fadeIn()

                setTimeout(()=>{
                    return location.reload();


                }, 2000)


            }).catch((res)=>{
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();


            })

        },
        open_user_list_cost_price_box()
        {
            $('.menu-profile').stop().slideUp()
            $('#menu_list_cost_price_box').stop().slideToggle()
        },
        open_user_list_cost_price_box_auto()
        {
            $('.menu-profile').stop().slideUp()
            $('#menu_list_cost_price_box_auto').stop().slideToggle()
        },
        open_user_list_cost_price(){

            $('.menu-profile').stop().slideUp()
            $('#menu_list_cost_price').stop().slideToggle()

        },
        open_page_view_note()
        {

            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-2').fadeIn();

        },
        open_edit_plane()
        {
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-3').fadeIn();


        },
        edit_profile_mobile()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeOut()
            $('.page-load-pro').fadeIn()

            axios.post('/licence/new/plane/'+id).then((res) => {

                if (res.data == 'Error:test_plane') {

                    $('.page-load-pro').fadeOut()
                    $('.new-cost-public-page-9').fadeOut()


                } if (res.data=='Ok:ok'){
                    $('.page-load-pro').fadeOut();
                    $('.page-ok-edit').fadeIn()

                    setTimeout(()=>{
                        return location.reload();


                    }, 2000)
                }

            }).catch((res)=>{
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();


            })

        },
        open_list_login()
        {
            $('.menu-profile').stop().slideUp()
            $('#menu_list_edit_profile_login').stop().slideToggle()
        },
        open_list_role()
        {
            $('.menu-profile').stop().slideUp()
            $('#menu_list_edit_profile_role').stop().slideToggle()
        },
        open_list_home_list()
        {
            $('.menu-profile').stop().slideUp()
            $('#menu_list_edit_profile_home').stop().slideToggle()
        },
        open_if_mode()
        {
            $('.list-profile').stop().slideUp()
            $('#if_mode').stop().slideToggle()
        },
        open_list_login_pc()
        {
            $('.menu-profile-pc').stop().slideUp()
            $('#menu_list_edit_profile_login_pc').stop().slideToggle()
        },
        open_list_role_pc()
        {
            $('.menu-profile-pc').stop().slideUp()
            $('#menu_list_edit_profile_role_pc').stop().slideToggle()
        },
        open_list_home_list_pc()
        {
            $('.menu-profile-pc').stop().slideUp()
            $('#menu_list_edit_profile_home_pc').stop().slideToggle()
        },
        open_list_bale_pc()
        {
            $('.menu-profile-pc').stop().slideUp()
            $('#menu_list_bale_pc').stop().slideToggle()
        },
        open_list_bale_mobile()
        {
            $('.menu-profile-mobile').stop().slideUp()
            $('#menu_list_bale_mobile').stop().slideToggle()
        },
        open_profile_user()
        {
            $('.profile-user').stop().fadeToggle()
        },
        open_profile_user_mobile()
        {
            $('.profile-user-mobile').stop().fadeToggle()
        },
        set_new_plane(id)
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeOut()
            $('.page-load-pro').fadeIn()

            axios.post('/licence/new/plane/'+id).then((res) => {

                if (res.data == 'Error:test_plane') {

                    $('.page-load-pro').fadeOut()
                    $('.new-cost-public-page-9').fadeOut()


                } if (res.data=='Ok:ok'){
                    $('.page-load-pro').fadeOut();
                    $('.page-ok-edit').fadeIn()

                    setTimeout(()=>{
                        return location.reload();


                    }, 2000)
                }

            }).catch((res)=>{
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();


            })

        },

        open_list_plane_null_end_plane()
        {

            $('.menu-list-null').stop().slideUp()
            $('#menu_list_plane_null').stop().slideToggle()

        },
        open_list_factor_null_end_plane()
        {

            $('.menu-list-null').stop().slideUp()
            $('#menu_list_factor_null').stop().slideToggle()

        },
        open_new_panel(){

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeToggle()

        },
        list_end_user(){

            $('.menu-list-null').stop().slideUp()
            $('#menu_list_user_null').stop().slideToggle()

        },
        open_bill_user_null()
        {
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()
            if (!this.status_bills) {
                this.data_bills = []

                axios.get('/licence/bills').then((res) => {

                    console.log(res.data);
                    this.data_bills = res.data

                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-2').fadeIn()
                    this.status_bills = true

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();


                })
            } else {
                $('.page-load-pro').fadeOut();
                $('.new-cost-public-page-2').fadeIn()
            }
            // $('.new-cost-public-page-1').fadeIn()
        },
        open_note_user_null()
        {
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()
            if (!this.status_notes) {
                this.data_notes = []

                axios.get('/licence/notes').then((res) => {

                    this.data_notes = res.data

                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeIn()
                    this.status_notes = true

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();


                })
            } else {
                $('.page-load-pro').fadeOut();
                $('.new-cost-public-page-1').fadeIn()
            }
            // $('.new-cost-public-page-1').fadeIn()
        },
        cls_pages_new_user(){
            $('.box-hidden').fadeIn();
            $('.new-cost-public-page-8').fadeOut()
        },
        open_det_new_user()
        {
            $('.det_new_user').stop().slideToggle()
        },
        open_new_user(){

            $('.box-hiden').fadeIn();

            $('.page-load-pro').fadeIn();

            axios.post('/panel/admin/admin/get/price/user').then((res) => {

                console.log(res.data);


                $('.page-load-pro').fadeOut();

                $('.new-cost-public-page-18').fadeIn()

                this.data_bills = res.data

            }).catch((res)=>{

                $('.page-load-pro').fadeOut();

                $('.page-error').fadeIn();

            })

        },

        open_pay_one_user(){
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-18').fadeOut()
            $('.new-cost-public-page-8').fadeIn()
        },
        open_new_user_excel(){
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-20').fadeIn()
            $('.new-cost-public-page-4').fadeOut()
        },
        open_bill_user_null_null()
        {
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()
            if (!this.status_bills) {
                this.data_bills = []

                axios.get('/get/bills').then((res) => {

                    console.log(res.data);
                    this.data_bills = res.data

                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-2').fadeIn()
                    this.status_bills = true

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();


                })
            } else {
                $('.page-load-pro').fadeOut();
                $('.new-cost-public-page-2').fadeIn()
            }
            // $('.new-cost-public-page-1').fadeIn()
        },
        open_note_user_null_null()
        {
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()
            if (!this.status_notes) {
                this.data_notes = []

                axios.get('/get/notes').then((res) => {

                    this.data_notes = res.data

                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeIn()
                    this.status_notes = true

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();


                })
            } else {
                $('.page-load-pro').fadeOut();
                $('.new-cost-public-page-1').fadeIn()
            }
            // $('.new-cost-public-page-1').fadeIn()
        },
        open_price_no()
        {

            $('.menu_list_price_no').stop().slideToggle()

        },

        save_cost(mode)
        {

            this.mode_save = mode
            $('.page-open').fadeOut();
            $('.new-cost-public-page-31').fadeIn()


        },
        open_price_ok()
        {

            $('.menu_list_price').stop().slideToggle()

        },
        filterPrice(str) {
            // ابتدا کاماها رو حذف می‌کنیم
            let cleanedStr = str.replace(/,/g, '');

            // سپس رشته‌ی تمیز شده رو به عدد صحیح تبدیل می‌کنیم
            return parseInt(cleanedStr, 10);
          },
        cal_price_function()
        {
            this.v_p_size = null
            this.data_price_cal = []
            this.data_price_cal_no = []
            if (this.p_size == '' || this.p_family == '') {

                this.v_p_size = 'قیمت واحد هر متر مربع یا قیمت واحد هر نفر از خانواده خالی است'

            } else {

                axios.post('/panel/admin/admin/cal/all', {p_size:this.filterPrice(this.p_size), p_family:this.filterPrice(this.p_family)}).then((res) => {

                    this.data_price_cal = res.data.res.data
                    this.data_price_cal_no = res.data.res_no_data.data
                    this.cal_total_user = res.data.total_user
                    this.cal_total_user_if = res.data.total_user_ok


                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeIn()

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                    this.data_price_cal = []
                    this.data_price_cal_no = []

                })

            }

            this.p_family = null
            this.p_size = null
            this.v_p_size = null



        },
        cal_price_function_family()
        {
            this.v_p_size = null
            this.data_price_cal = []
            this.data_price_cal_no = []

            if (this.p_family == '') {

                this.v_p_size = 'قیمت واحد هر بر اساس هر نفر نباید خالی است'

            } else {

                axios.post('/panel/admin/admin/cal/family', {p_family:this.filterPrice(this.p_family)}).then((res) => {

                    console.log(res.data);


                    this.data_price_cal = res.data.res.data
                    this.data_price_cal_no = res.data.res_no_data.data
                    this.cal_total_user = res.data.total_user
                    this.cal_total_user_if = res.data.total_user_ok


                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeIn()

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                    this.data_price_cal = []

                })

            }

            this.p_family = null
            this.p_size = null
            this.v_p_size = null
            this.data_price_cal_no = []



        },

        cal_price_function_size()
        {
            this.v_p_size = null
            this.data_price_cal = []
            this.data_price_cal_no = []

            if (this.p_size == '') {

                this.v_p_size = 'قیمت واحد هر متر مربع نباید خالی است'

            } else {

                axios.post('/panel/admin/admin/cal/size', {p_size:this.filterPrice(this.p_size)}).then((res) => {

                    this.data_price_cal = res.data.res.data
                    this.data_price_cal_no = res.data.res_no_data.data
                    this.cal_total_user = res.data.total_user
                    this.cal_total_user_if = res.data.total_user_ok


                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeIn()

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                    this.data_price_cal = []
                    this.data_price_cal_no = []


                })

            }

            this.p_family = null
            this.p_size = null
            this.v_p_size = null



        },

        cal_size_family()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-27').fadeOut()
            $('.new-cost-public-page-28').fadeIn()

        },
        cal_family(){
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-27').fadeOut()
            $('.new-cost-public-page-29').fadeIn()
        },
        cal_size(){
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-27').fadeOut()
            $('.new-cost-public-page-30').fadeIn()
        },
        open_page_cal()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-27').fadeIn()
        },
        delete_user(id)
        {

            this.data_delete_user = []
            this.id_comment = null
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()
            axios.post('/panel/admin/admin/get/data/user/delete', {id:id}).then((res) => {
                if (res.data == 'is_admin') {
                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-2').fadeIn()

                } else {
                    this.data_delete_user = res.data
                    this.id_comment = id

                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeIn()
                    // setTimeout(()=>{
                    //     $('.box-hiden').fadeOut()
                    //     $('.page-ok-edit').fadeOut()

                    // }, 2000)

                }



            }).catch((res)=>{
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();
                this.data_delete_user = []

            })
            // $('.new-cost-public-page-1').fadeIn()

        },
        delete_user_null(id)
        {
            this.data_delete_user = []
            this.id_comment = null
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()
            axios.post('/licence/get/data/user/delete', {id:id}).then((res) => {
                if (res.data == 'is_admin') {
                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-6').fadeIn()

                } else {
                    this.data_delete_user = res.data
                    this.id_comment = id

                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-5').fadeIn()
                    // setTimeout(()=>{
                    //     $('.box-hiden').fadeOut()
                    //     $('.page-ok-edit').fadeOut()

                    // }, 2000)

                }

                console.log(res.data);


            }).catch((res)=>{
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();
                this.data_delete_user = []

            })
            // $('.new-cost-public-page-1').fadeIn()

        },
        open_payment_page()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-5').fadeIn()

        },
        open_payment_page_cost()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-26').fadeIn()

        },
        op_pay_request()
        {

            $('.page-load-pro').fadeIn();
            $('.new-cost-public-page-13').fadeOut()
            axios.post('/panel/costs/new/pay').then((res) => {
                $('.page-load-pro').fadeOut();

                $('.page-ok-edit').fadeIn()
                setTimeout(()=>{
                    $('.box-hiden').fadeOut()
                    $('.page-ok-edit').fadeOut()

                }, 2000)

            }).catch((res)=>{
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();
                this.c_debt = null

            })

        },
        op_pay_request_cost()
        {

            $('.page-load-pro').fadeIn();
            $('.new-cost-public-page-13').fadeOut()
            axios.post('/panel/costs/new/pay/cost', {data:this.name_cost, id:this.id_comment}).then((res) => {
                $('.page-load-pro').fadeOut();
                $('.page-open').fadeOut();

                $('.page-ok-edit').fadeIn()
                setTimeout(()=>{
                    $('.box-hiden').fadeOut()
                    $('.page-ok-edit').fadeOut()

                }, 2000)

            }).catch((res)=>{
                $('.page-load-pro').fadeOut();
                $('.page-error').fadeIn();
                this.c_debt = null

            })

        },
        open_page_pk_pay()
        {
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-13').fadeIn()
        },
        open_page_pk_pay_cost(name_cost, id)
        {
            this.name_cost = name_cost
            this.id_comment = id
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-13').fadeIn()
        },
        open_page_pay(price, title)
        {
            this.title_pay = title
            this.price_pay = price

            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-12').fadeIn()
        },
        open_page_pay_bill(price, title, cart)
        {
            this.title_pay = title
            this.price_pay = price
            this.price_cart = cart

            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-22').fadeIn()
        },
        cls_pages_one_to()
        {
            $('.new-cost-public-page-22').fadeOut()

        },
        cls_pages_one_to_private()
        {
            $('.box-hiden').fadeOut();
            $('.new-cost-public-page-22').fadeOut()

        },
        open_page_pay_debt(price)
        {

            this.price_debt = 0
            this.price_debt = price
            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-3').fadeIn()
        },
        open_page_pay_debt_cost(price)
        {

            $('.box-hiden').fadeIn();
            $('.new-cost-public-page-4').fadeIn()

        },
        edit_new_home(name)
        {
            if (this.new_name != null) {

                $('.page-load-pro').fadeIn();
                $('.new-cost-public-page-1').fadeOut()
                axios.post('/panel/admin/admin/edit/home/'+name, {id:this.id_comment, input:this.new_name}).then((res) => {
                    $('.page-load-pro').fadeOut();

                    $('.page-ok').fadeIn()
                    setTimeout(()=>{
                        return location.reload();
                    }, 2000)

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                    this.c_debt = null

                })
            }
        },
        open_list_home_user(id){
            this.new_name = null
            $('.edit_input').stop().slideUp()
            $('#home_user_'+id).stop().slideToggle()
        },
        edit_debt(mode){

            if (mode == 'down'){
                $('.page-load-pro').fadeIn();
                $('.new-cost-public-page-2').fadeOut()

                axios.post('/panel/debt/admin/down', {id:this.id_user, price:this.c_debt}).then((res) => {
                    if (res.data != 'error' && res.data != 'errorprice'){
                        $('.page-load-pro').fadeOut();
                        $('.page-ok').fadeIn()
                        setTimeout(()=>{
                            return location.reload();
                        }, 2000)
                    } if (res.data == 'errorprice') {
                        $('.page-load-pro').fadeOut();
                        $('.page-error').fadeIn();
                        $('.page-error-price').fadeIn();
                        this.c_debt = null
                    } else {
                        $('.page-load-pro').fadeOut();
                        $('.page-error').fadeIn();
                        this.c_debt = null
                    }


                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                    this.c_debt = null

                })

            } else {
                $('.page-load-pro').fadeIn();
                $('.new-cost-public-page-1').fadeOut()

                axios.post('/panel/debt/admin/up', {id:this.id_user, price:this.p_debt}).then((res) => {
                    $('.page-load-pro').fadeOut();
                    $('.page-ok').fadeIn()
                    setTimeout(()=>{
                        return location.reload();
                    }, 2000)

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();
                    this.p_debt = null

                })

            }

        },

        open_clear_debt(id)
        {

            this.id_user = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()

        },

        open_up_debt(id)
        {

            this.id_user = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()

        },

        new_role_fase(id)
        {
            this.id_role_fast = id
            $('.new-cost-public-page-4').fadeOut()
            $('.new-cost-public-page-5').fadeIn()


        },
        open_view_admins()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeIn()
        },
        delete_role_admin_user()
        {
            if (this.id_delete > 0) {
                $('.page-load-pro').fadeIn()
                $('.new-cost-public-page-3').fadeOut()
                axios.post('/panel/admin/admin/delete/role', {id:this.id_delete}).then((res) => {
                    $('.page-load-pro').fadeOut();
                    $('.new-cost-public-page-1').fadeOut()
                    $('.page-ok').fadeIn()
                    setTimeout(()=>{
                        return location.reload();
                    }, 2000)

                }).catch((res)=>{
                    $('.page-load-pro').fadeOut();
                    $('.page-error').fadeIn();

                })
            }


        },
        cls_pages_delete(){
            this.id_delete = 0
            $('.new-cost-public-page-3').fadeOut()
        },
        delete_role_as_user(id)
        {
            this.id_delete = id
            $('.new-cost-public-page-3').fadeIn()

        },
        edit_admin()
        {
           $('.page-open').fadeOut();
           $('.page-load-pro').fadeIn();

           axios.post('/panel/admin/admin/edit/admin', {id:this.id_comment}).then((res) => {
            $('.page-load-pro').fadeOut();
            $('.page-ok-edit').fadeIn()
            setTimeout(()=>{
                return window.location.replace("/panel/");
            }, 2000)

        }).catch((res)=>{
            $('.page-load-pro').fadeOut();
            $('.page-error').fadeIn();

        })

        },
        edit_admin_null()
        {
           $('.page-open').fadeOut();
           $('.page-load-pro').fadeIn();

           axios.post('/licence/edit/admin', {id:this.id_comment}).then((res) => {
            $('.page-load-pro').fadeOut();
            $('.page-ok-edit').fadeIn()
            setTimeout(()=>{
                return window.location.replace("/panel/");
            }, 2000)

        }).catch((res)=>{
            $('.page-load-pro').fadeOut();
            $('.page-error').fadeIn();

        })

        },
        open_edit_admin()
        {
            $('.new-cost-public-page-2').fadeIn()

        },
        open_edit_admin_null(id)
        {

            this.id_comment= id
            $('.new-cost-public-page-7').fadeIn()

        },
        edit_new_role_new()
        {

            if (this.new_role_show > 0) {

                $('.page-get-load').fadeIn()

                axios.post('/panel/admin/admin/edit/role/view', {id:this.id_comment, input:this.new_role_show}).then((res) => {

                    $('.page-get-load').fadeOut()
                    $('.new-cost-public-page-1').fadeOut()

                    $('.page-ok-edit').fadeIn()
                    setTimeout(()=>{
                        return location.reload()
                    }, 2000)

                }).catch((res)=>{
                    $('.page-get-load').fadeOut()

                })

            }
        },
        edit_new_mobile(){

            this.error_mobile = null

            if (this.new_mobile != null) {

                $('.page-get-load').fadeIn()

                axios.post('/panel/admin/admin/edit/mobile', {id:this.id_comment, mobile:this.new_mobile}).then((res) => {

                    $('.page-get-load').fadeOut()
                    $('.new-cost-public-page-1').fadeOut()

                    $('.page-ok-edit').fadeIn()
                    setTimeout(()=>{
                        return location.reload()
                    }, 2000)

                }).catch((res)=>{
                    $('.page-get-load').fadeOut()

                    this.error_mobile = (res.response.data.errors.mobile[0]) ? res.response.data.errors.mobile[0] : 'خطای رخ داده'

                })

            }
        },
        edit_new_name()
        {

            if (this.new_name != null) {

                $('.page-get-load').fadeIn()

                axios.post('/panel/admin/admin/edit/name', {id:this.id_comment, input:this.new_name}).then((res) => {

                    $('.page-get-load').fadeOut()
                    $('.new-cost-public-page-1').fadeOut()

                    $('.page-ok-edit').fadeIn()
                    setTimeout(()=>{
                        return location.reload()
                    }, 2000)

                }).catch(()=>{
                    $('.page-get-load').fadeOut()
                    $('.page-error').fadeIn()

                })

            }

        },
        cls_pages_sing_one(){
            $('.new-cost-public-page-2').fadeOut()

        },
        cls_pages_sing_one_null(){
            $('.new-cost-public-page-7').fadeOut()

        },
        open_input_alert(mode)
        {

            $('.edit_input').stop().slideUp()
            $('#input_'+mode).stop().slideToggle()

        },
        open_input(mode)
        {

            $('.edit_input').stop().slideUp()
            $('#input_'+mode).stop().slideToggle()

        },
        open_det_user(id)
        {
            this.error_mobile = null
            $('.box-hiden').fadeIn()
            $('.page-get-load').fadeIn()
            axios.post('/panel/get/user', {id:id}).then((res)=>{

                if (res.data == 'error') {

                    $('.page-get-load').fadeOut()
                    $('.page-error').fadeIn()

                } else {

                    this.id_comment = id
                    this.data_prfile = res.data.data
                    this.data_profile_roles = res.data.data.roles.data
                    this.data_profile_new_role = res.data.data.new_role
                    this.data_profile_all_role = res.data.data.all_role

                    $('.page-get-load').fadeOut()
                    $('.new-cost-public-page-1').fadeIn()

                }

            })



        },
        open_list_home()
        {
            $('.list-profile').stop().slideUp()
            $('#list_home').stop().slideToggle()
        },
        open_user_list()
        {
            $('.list-profile').stop().slideUp()
            $('#list_user').stop().slideToggle()
        },
        open_role_new()
        {
            $('.list-profile').stop().slideUp()
            $('#list_roles_new').stop().slideToggle()
        },
        open_role_list()
        {
            $('.list-profile').stop().slideUp()
            $('#list_roles').stop().slideToggle()
        },
        open_new_event_delete(id)
        {
            this.id_comment = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeIn()
        },
        open_new_event(){
            $('.new-cost-public-page-4').fadeOut()
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()
        },
        open_page_new_note()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
        },
        pluck(){

            return this.inputs.input1+' '+this.inputs.input2+' '+this.inputs.input3+' - ایران '+this.inputs.input4

        },
        checkAndMove(inputId, maxLength, nextInputId, prevInputId) {
            const currentValue = this.inputs[inputId];

            // اگر مقدار کامل شد، به اینپوت بعدی برو
            if (currentValue.length === maxLength) {
                this.$nextTick(() => {
                    const nextInput = document.getElementById(nextInputId);
                    if (nextInput) {
                        nextInput.focus();
                    }
                });
            }

            // اگر مقدار خالی شد، به اینپوت قبلی برو
            if (currentValue.length === 0 && prevInputId) {
                this.$nextTick(() => {
                    const prevInput = document.getElementById(prevInputId);
                    if (prevInput) {
                        prevInput.focus();
                    }
                });
            }
        },
        open_new_guard()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
        },
        open_page_search_doc()
        {
            $('.new-cost-public-page-4').fadeOut()
            $('.new-cost-public-page-11').fadeIn()
        },
        open_search_zun()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-10').fadeIn()
        },
        search_name_user_for_cost(){


            if (this.input_search == '') {

                this.user_id_search_all = this.user_id_search_all_temp

            }

            if (this.input_search) {

                const results = this.user_id_search_all.filter(item => item.name.includes(this.input_search));

                this.user_id_search_all = results

            }

        },
        open_new_zun()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-9').fadeIn()
        },
        open_page_edit_zun()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeOut()
            $('.new-cost-public-page-8').fadeIn()
        },
        edit_doc(title, desc, hidden, id)
        {
            this.title_doc = title
            this.desc_doc = desc
            this.hidden_doc = hidden
            this.id_sub_zun = id
            $('.new-cost-public-page-4').fadeOut()
            $('.new-cost-public-page-6').fadeIn()

        },
        open_page_delete_zun()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeOut()
            $('.new-cost-public-page-7').fadeIn()
        },
        open_page_new_doc()
        {
            this.hidden_doc=true

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeOut()
            $('.new-cost-public-page-5').fadeIn()

        },
        delete_doc(id)
        {
            this.id_comment = id
            $('.new-cost-public-page-4').fadeOut()
            $('.new-cost-public-page-2').fadeIn()



        },
        open_page_show_zun(id){
            this.id_comment = id
            this.data_bill = []
            $('.box-hiden').fadeIn()
            $('.page-get-load').fadeIn()
            axios.post('/panel/document/get/sub', {id:id}).then((res)=>{
                $('.page-get-load').fadeOut()
                this.data_bill = res.data.data
                this.data_zun = res.data.zun
                this.data_zuns = res.data.zuns
                this.def_select_doc_zun = res.data.zun.id

                $('.new-cost-public-page-4').fadeIn()
            }).catch(()=>{
                $('.page-get-load').fadeOut()
                $('.page-error').fadeIn()
                this.data_bill = []
            })

        },
        open_page_edit_note(id, title, desc)
        {
            this.id_comment = id
            this.title_comment  = title
            this.desc_comment  = desc
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()
        },
        open_page_delete_note(id)
        {

            this.id_comment = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()

        },
        open_note(id)
        {
            $('.menu-list-note').stop().slideUp()
            $('#menu_list_notes_'+id).stop().slideToggle()
        },
        open_page_new_note()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
        },
        set_template(e)
        {
            if (this.comment_template_id == 0) {

                this.title_comment_template_org = null
                this.desc_comment_template_org = null

            } else {
                this.desc_comment_template_org = this.comment_template_id
                const selectElement = document.getElementById('comment_template');
                const selectedText = selectElement.options[selectElement.selectedIndex].text;
                this.title_comment_template_org = selectedText


            }



        },
        open_page_comment_template()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeIn()

        },
        open_edit_page_comment_admin(id, title, desc)
        {
            this.id_comment = id
            this.title_comment = title
            this.desc_comment = desc
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()


        },
        open_delete_page_admin(id){
            this.id_comment = id

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()
        },
        open_page_comment_admin()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()

        },
        open_page_edit()
        {
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()
            $('.new-cost-public-page-2').fadeOut()

            axios.get('/panel/chat/get/'+this.id_comment).then((res)=>{

                $('.page-load-pro').fadeOut()
                this.text_comment = res.data
                $('.new-cost-public-page-5').fadeIn()


            }).catch(()=>{
                $('.page-load-pro').fadeOut()
                $('.page-error').fadeIn()
            })
        },
        open_page_delete_admin(id)
        {
            this.id_comment = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeIn()

        },

        delete_comment_end(){

            $('.new-cost-public-page-4').fadeOut()
            $('.page-load-pro').fadeIn()

            axios.get('/panel/chat/delete/'+this.id_comment).then((res)=>{

                $('.page-load-pro').fadeOut()
                $('.page-ok').fadeIn()
                setTimeout(()=>{
                    return location.reload()
                }, 2000)

            }).catch(()=>{
                $('.page-load-pro').fadeOut()
                $('.page-error').fadeIn()
            })

        },
        open_image(path)
        {
            this.image_comment = path
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-6').fadeIn()

        },

        open_page_delete()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeOut()
            $('.new-cost-public-page-4').fadeIn()
        },
        open_page_reply()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeOut()
            $('.new-cost-public-page-3').fadeIn()
        },
        open_page_reply_this(id)
        {
            this.id_comment = id;
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeOut()
            $('.new-cost-public-page-3').fadeIn()
        },
        open_page_my_comment(id){
            this.id_comment = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()
        },
        open_page_new_comment()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()

        },
        view_alert(id)
        {
            axios.post('/panel/view/alert', {id:id}).then(()=>{

                $('.box-hiden').fadeOut()
                $('.page-view-alert').fadeOut()

            }).catch(()=>{
                $('.page-error').fadeIn()

            })
        },
        open_view_image(image)
        {
            this.img_alert = image
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()
        },
        open_new_page_alert()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()

        },
        edit_alert(id){

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeOut()
            $('.page-load-pro').fadeIn()

            axios.post('/panel/admin/admin/edit/get/alert', {id:id}).then((res)=>{

                this.data_alert_title = res.data.title
                this.data_alert_desc = res.data.desc
                this.id_alert = id
                $('.page-load-pro').fadeOut()
                $('.new-cost-public-page-4').fadeIn()

            }).catch(()=>{
                $('.page-load-pro').fadeOut()
                $('.page-error').fadeIn()

            })
        },
        delete_alert_page()
        {

            $('.new-cost-public-page-1').fadeOut()
            $('.page-load-pro').fadeIn()

            axios.post('/panel/admin/admin/delete/alert', {id:this.cost_id_new}).then(()=>{

                $('.page-load-pro').fadeOut()
                $('.page-ok').fadeIn()
                setTimeout(()=>{
                    return location.reload()
                }, 2000)

            }).catch(()=>{
                $('.page-load-pro').fadeOut()
                $('.page-error').fadeIn()

            })

        },
        delete_alert(id)
        {
            this.cost_id_new = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
        },
        open_list_alert(id)
        {

            $('.menu-list-all').stop().slideUp()
            $('#menu_list_alert_'+id).stop().slideToggle()

        },
        open_page_new_clean_request()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-10').fadeIn()

        },
        open_page_new_cleaner()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-9').fadeIn()

        },
        send_for_acco(id){
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()

            axios.post('/panel/clean/admin/send/acco', {id:id}).then((res)=>{

                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-5').fadeIn()
                setTimeout(()=>{
                    return location.reload()
                }, 2000)

            }).catch(()=>{
                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-4').fadeIn()

            })
        },

        send_for_admin(id)
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()

            axios.post('/panel/clean/admin/send/admin', {id:id}).then((res)=>{

                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-5').fadeIn()
                setTimeout(()=>{
                    return location.reload()
                }, 2000)

            }).catch(()=>{
                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-4').fadeIn()

            })


        },

        open_edit_cleaner(id){

            this.id_user_search = id

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()

            axios.post('/panel/clean/admin/get/one', {id:this.id_user_search}).then((res)=>{

                console.log(res.data);

                this.title_clean = res.data.title
                this.desc_clean = res.data.desc
                this.price_clean = res.data.price
                this.status_clean = res.data.status
                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-8').fadeIn()


            }).catch(()=>{
                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-4').fadeIn()

            })

        },
        open_edit_clean_request(id)
        {
            this.id_user_search_one = id

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()

            axios.post('/panel/clean/admin/get/request/one', {id:this.id_user_search_one}).then((res)=>{

                this.title_clean_request = res.data.title
                this.desc_clean_request = res.data.desc
                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-7').fadeIn()


            }).catch(()=>{
                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-4').fadeIn()

            })
        },
        delete_cleaner(){

            $('.new-cost-public-page-6').fadeOut()
            $('.new-cost-public-page-1').fadeIn()

            axios.post('/panel/clean/admin/delete', {id:this.id_user_search_one}).then(()=>{

                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-5').fadeIn()
                setTimeout(()=>{
                    return location.reload()
                }, 2000)

            }).catch(()=>{
                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-4').fadeIn()

            })

        },
        open_delete_cleaner(id){
            this.id_user_search_one = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-6').fadeIn()
        },
        delete_clean_page(){

            $('.new-cost-public-page-2').fadeOut()
            $('.new-cost-public-page-1').fadeIn()

            axios.post('/panel/clean/admin/delete/request', {id:this.id_user_search}).then(()=>{

                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-5').fadeIn()
                setTimeout(()=>{
                    return location.reload()
                }, 2000)

            }).catch(()=>{
                $('.new-cost-public-page-1').fadeOut()
                $('.new-cost-public-page-4').fadeIn()

            })


        },
        open_delete_clean_request(id)
        {

            this.id_user_search = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()

        },
        open_list_clean(id){

            $('.menu-clean').stop().slideUp()
            $('#menu_list_clean_'+id).stop().slideToggle()

        },
        open_list_cleans(id){

            $('.menu-cleans').stop().slideUp()
            $('#menu_list_cleans_'+id).stop().slideToggle()

        },
        test_print()
        {

            window.print()

        },
        get_data_for_warning(){
            if (this.user_warning_id == 'all') {
                this.data_warning_user_one = null
            } else{

                axios.post('/panel/warning/get/one', {id:this.user_warning_id}).then((res)=>{

                    this.data_warning_user_one = res.data

                }).catch(()=>{
                    $('.new-cost-public-page-7').fadeOut()
                    $('.new-cost-public-page-5').fadeIn()

                })
            }
        },
        sort_data_warning(mode){

            if (this.number) {

                if (this.mode == 'name') {

                    arraySort(this.data_warning_user['data'], 'name', {reverse: true})

                } if (mode == 'w_not') {

                    arraySort(this.data_warning_user['data'], 'warnings_not', {reverse: true})

                } if (mode == 'w_yes') {

                    arraySort(this.data_warning_user['data'], 'warnings_yes', {reverse: true})

                }


            } else {

                if (mode == 'name') {

                    arraySort(this.data_warning_user['data'], 'name')

                } if (mode == 'w_not') {

                    arraySort(this.data_warning_user['data'], 'warnings_not')

                } if (mode == 'w_yes') {

                    arraySort(this.data_warning_user['data'], 'warnings_yes')
                }



            }

            if (this.number == 1) {

                this.number = 0

            } else {

                this.number = 1
            }

        },
        get_data()
        {
            axios.get('/panel/print').then((res)=>{
                console.log(arraySort(res.data, 'world_id', {reverse: true}));

            })

        },
        view_warnings()
        {
            $('.box-hiden').fadeIn()

            $('.new-cost-public-page-1').fadeIn()

            if (this.data_warning_user.length == 0) {

                axios.post('/panel/warning/get').then((res)=>{

                    this.data_warning_user = res.data

                    $('.new-cost-public-page-7').fadeIn()

                }).catch(()=>{

                    $('.new-cost-public-page-1').fadeOut()

                    $('.new-cost-public-page-5').fadeIn()

                })

            } else {

                $('.new-cost-public-page-7').fadeIn()

            }



        },
        delete_warning_page()
        {

            $('.new-cost-public-page-3').fadeOut()
            $('.new-cost-public-page-4').fadeIn()
            axios.get('/panel/warning/delete/'+this.cost_id).then(()=>{

                $('.new-cost-public-page-4').fadeOut()
                $('.new-cost-public-page-6').fadeIn()
                setTimeout(()=>{
                    return location.reload()
                }, 2000)


            }).catch(()=>{
                $('.new-cost-public-page-4').fadeOut()
                $('.new-cost-public-page-5').fadeIn()
            })


        },
        delete_warning(id)
        {

            this.cost_id = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()

        },
        print(){


            axios.post('/panel/print').then((res)=>{
                var page = document.getElementById('box').innerHTML
                const WinPrint = window.open('', '', '');
                WinPrint.document.write(page);
                WinPrint.document.close();
                WinPrint.focus();
                WinPrint.print();
                WinPrint.close();
            })


        },


        PrintElem(elem)
        {
            this.Popup($(elem).html());
        },

        Popup(data)
        {
            var mywindow = window.open('', 'my div', 'height=400,width=600');
            mywindow.document.write('<html><head><title>my div</title>');
            /*optional stylesheet*/ mywindow.document.write('<link rel="stylesheet" href="main.css" type="text/css" />');
            mywindow.document.write('</head><body >');
            mywindow.document.write(data);
            mywindow.document.write('</body></html>');

            mywindow.print();
            mywindow.close();

            return true;
        },


        select_all_box(id)
        {

            // var checked = !$(this).data('checked');

            // $('.check-select-'+id).prop('checked', checked);

            // $(this).data('checked', checked);

            $('.check-sa').prop('checked', !$('check-sa').removeProp('checked'));
            if (this.status_select_all_cost) {

                $('.check-select-'+id).prop('checked', !$('.check-select-'+id).prop('checked'));
                this.status_select_all_cost = false
            } else {
                $('.check-select-'+id).prop('checked', !$('.check-select-'+id).removeProp('checked'));
                this.status_select_all_cost = true
            }



        },
        open_list_warning(id)
        {
            $('.menu-warning').stop().slideUp()
            $('#menu_list_warnint_'+id).stop().slideToggle()
        },
        set_user_id(id, name)
        {
            this.id_user_search = id
            this.id_user_search_name = name
            this.status_user_search = true
        },
        search_user_for_name()
        {

            const text = this.name_user_search



        },
        open_bill_desc(id)
        {
            $('.menu-item-doc').stop().slideUp()
            $('.menu-list-notes').stop().slideUp()
            $('.bill-desc-show').stop().slideUp()
            $('#bill_desc_menu_'+id).stop().slideToggle()
        },
        open_bill_2_desc(id)
        {
            $('.menu-item-doc').stop().slideUp()
            $('.menu-list-bills').stop().slideUp()
            $('#bill_desc_2_menu_'+id).stop().slideToggle()
        },
        open_page_show_bills(id){
            this.data_bill = []
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeIn()
            axios.post('/panel/bill/get/my/bills', {id:id}).then((res)=>{
                $('.new-cost-public-page-4').fadeOut()
                this.data_bill = res.data
                $('.new-cost-public-page-6').fadeIn()
            }).catch(()=>{
                $('.new-cost-public-page-5').fadeIn()
                this.data_bill = []
            })
        },
        show_menu_list(){

            $('.meun-list-btn').stop().slideToggle('faste')

        },
        get_body_and_page(id)
        {

            // return alert(id)

            this.txt_error = null
            this.txt_pass = null
            this.load_status = true
            this.rule_id = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeIn()

            // axios.get('/panel/admin/admin/text/edit/sub_rule/'+id).thne((res)=>{
            //     console.log(res.data);

            //     this.sub_rule_text = res.data
            //     this.load_status = false

            // }).catch((res)=>{
            //     this.load_status = false
            //     this.txt_error = 'در فرایند دریافت اطلاعات خطای رخ داده است'
            //     this.txt_pass = null
            // })

            axios.get('/panel/admin/admin/text/edit/sub_rule/'+id).then((res)=>{
                this.txt_error = null
                this.load_status = false
                this.sub_rule_text = res.data

            }).catch((res)=>{
                this.load_status = false
                this.txt_error = 'در فرایند ویرایش کردن زیر قانون خطای رخ داده است'
                this.txt_pass = null


            })




        },
        edit_sub_rule(){
            this.txt_error = null
            this.txt_pass = null
            this.load_status = true

            axios.post('/panel/admin/admin/edit/rule/sub', {rule_id:this.rule_id, body:this.sub_rule_text}).then((res)=>{

                this.txt_error = null
                this.load_status = false

                this.txt_pass = 'فرایند ویرایش زیر قانون با موفقیت انجام شد'

                setTimeout(()=>{
                    window.location.reload()

                }, 1000)

            }).catch((res)=>{
                this.load_status = false
                this.txt_error = 'در فرایند ویرایش کردن زیر قانون خطای رخ داده است'
                this.txt_pass = null


            })


        },
        new_sub_rule()
        {
            this.txt_error = null
            this.txt_pass = null
            this.load_status = true

            axios.post('/panel/admin/admin/new/rule/sub', {rule_id:this.rule_id, body:this.sub_rule_text}).then((res)=>{
                this.txt_error = null
                this.load_status = false

                this.txt_pass = 'فرایند ایجاد زیر قانون با موفقیت انجام شد'
                setTimeout(()=>{
                    window.location.reload()

                }, 1000)

                console.log(res.data);

            }).catch((res)=>{
                this.load_status = false
                this.txt_error = 'در فرایند اضافه کردن زیر قانون خطای رخ داده است'
                this.txt_pass = null


            })

        },
        open_new_rule(){

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()

        },
        open_edit_page_rule(id){
            this.sub_rule_text = null

            this.rule_id = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()
        },
        open_delete_page(id){
            this.rule_id = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
        },
        open_page_new_vote_admin(id){
            this.id_voter = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()
        },
        open_new_request_vote()
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-6').fadeIn()

        },
        open_list_vote_request(id){
            $('.menu-vote-all').stop().slideUp()
            $('#list_vote_request_'+id).stop().slideToggle()

        },
        open_list_vote(id){
            $('.menu-bst-vote').stop().slideUp()

            $('#list_vote_'+id).stop().slideToggle()

        },
        set_id_request(id)
        {

            this.request_id = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()

        },

        open_inc_user_vote(id){

            this.id_voter = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()
        },
        delete_usr_vote(id)
        {
            var end_id = (id <= 0) ? 1 : id
            this.user_voter_ids.splice(id, end_id)
            this.user_voter_names.splice(id, end_id)
        },
         includesValue(array, value) {
            return array.includes(value);
        },
        send_id(){

            if (!this.includesValue(this.user_voter_ids, Number(this.user_vote_id))) {

                axios.post('/panel/vote/send/user', {id:this.user_vote_id}).then((res)=>{


                    this.user_voter_names.push(res.data.name)

                    this.user_voter_ids.push(res.data.id)


                }).catch((res)=>{

                })
            }


        },

        get_user_for_admin(){

            if (!this.includesValue(this.user_voter_ids, Number(this.user_vote_id))) {

                axios.post('/panel/admin/admin/get/user', {id:this.user_vote_id}).then((res)=>{

                    this.user_voter_names.push(res.data.name)

                    this.user_voter_ids.push(res.data.id)


                }).catch((res)=>{

                })
            }


        },
        redy_print()
        {

            this.status_print = true

        },
        delete_all_user(){
            this.user_voter_names = []
            this.user_voter_ids = []
            this.user_vote_id = ""
        },
        new_user_voter(id){

            console.log(id);


        },
        open_new_voter()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
        },

        open_vote(id)
        {
            $('.detaile-vote').slideUp()
            $('#menu_vote_'+id).stop().slideToggle()
        },
        open_vote_user(id)
        {
            $('#menu_vote_user_'+id).stop().slideToggle()
        },
        cls_img_bill()
        {
            $('.view-img-bill').stop().slideToggle()
        },
        cls_img_bill_pay(){
            $('.view-img-bill-pay').stop().slideToggle()

        },
        show_img_cost(id)
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-7').fadeIn()
            this.img_bill = ""
            this.img_pay = ""
            axios.post('/panel/costs/admin/view/image', {id:id}).then((res)=>{
                this.img_bill = res.data.img_bill
                this.img_pay = res.data.img_pay
                $('.new-cost-public-page-7').fadeOut()
                $('.box-hiden').fadeIn()
                $('.new-cost-public-page-6').fadeIn()
            }).catch((res)=>{
                this.img_bill = ""
                this.img_pay = ""
                $('.new-cost-public-page-8').fadeIn()
            })
        },
        show_img_doc(path){

            this.path_image_doc = path
            $('.new-cost-public-page-3').fadeIn()
        },
        show_img_bill(id)
        {
            $('.new-cost-public-page-4').fadeIn()
            this.img_bill = ""
            this.img_pay = ""
            axios.post('/panel/bill/view/image/public', {id:id}).then((res)=>{
                this.img_bill = res.data.img_bill
                this.img_pay = res.data.img_pay
                $('.new-cost-public-page-4').fadeOut()
                $('.box-hiden').fadeIn()
                $('.new-cost-public-page-3').fadeIn()
            }).catch((res)=>{
                this.img_bill = ""
                this.img_pay = ""
                $('.new-cost-public-page-5').fadeIn()
            })
        },

        show_img_bill_private(id)
        {
            $('.box-hiden').fadeIn()

            $('.new-cost-public-page-4').fadeIn()
            this.img_bill = ""
            axios.post('/panel/bill/view/image', {id:id}).then((res)=>{
                this.img_bill = res.data.img_bill
                $('.new-cost-public-page-4').fadeOut()
                $('.box-hiden').fadeIn()
                $('.new-cost-public-page-3').fadeIn()
            }).catch((res)=>{
                this.img_bill = ""
                this.img_pay = ""
                $('.new-cost-public-page-5').fadeIn()
            })
        },
        formatNumber(number) {
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        },
        statusCodeCost(code)
        {
            switch (code) {
                case 1:
                    return 'در حالی برسی';
                case 2:
                    return 'تایید شده';
                case 3:
                    return 'رد شده';
                default:
                    return 'خطا اطلاعات';
            }
        },
        number_price(number) {
            if (number){

                return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }
        },
        open_det_cost_request(id)
        {
            this.data_det_cost_request = ""
            this.data_det_cost_request_error = "";

            axios.post('/panel/costs/show/request', {id:id}).then((res)=>{

                this.data_det_cost_request = res.data
                this.data_det_cost_request_error = "";


            }).catch(()=>{
                this.data_det_cost_request = ""

                this.data_det_cost_request_error = 'خطای رخ داده لطفا پس از بارگذاری صفحه مجدد امتحان کنید';
            })

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
        },
        open_delete_bill(id)
        {
            this.delete_bill = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()
        },
        open_new_bill()
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-1').fadeIn()
        },
        open_menu_bill(id)
        {
            $('.box-menu-bill').stop().slideUp()
            $('#menu_bill_'+id).stop().slideToggle()
        },
        open_menu_bill_private(id)
        {
            $('#menu_bill_private_'+id).stop().slideToggle()
        },
        open_edit_cost(id, price){

            this.price_edit_cost = price
            this.id_edit_cost = id
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-4').fadeIn()

        },
        new_cost_admin_link(){

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-5').fadeIn()

        },
        new_cost_admin_vote(){

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-9').fadeIn()

        },
        new_warning_user(){
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()
        },
        send(){
            $('#box').stop().slideToggle()
        },
        open_menu_mobile(){
            $('.icon-menu-mobile').stop().fadeOut()
            $('.menu-mobile').stop().fadeIn()
        },
        cls_menu_mobile(){
            $('.icon-menu-mobile').stop().fadeIn()
            $('.menu-mobile').stop().fadeOut()
        },
        open_menu_item(id){
            $('.menu-items').stop().slideUp()
            $('#menu_'+id).stop().slideToggle()
            $('#menu_mobile_'+id).stop().slideToggle()
        },
        test(){
            alert('test')

        },
        open_cost_public_org(id){
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()
            if (id != this.id_cost_view_sub_cost) {

                this.id_cost_view_sub_cost = id

                axios.get('/panel/costs/get/data/'+id).then((res)=>{

                    this.data_cost_user = res.data
                    $('.page-load-pro').fadeOut()
                    $('.new-cost-public-page-21').fadeIn()



                }).catch((res)=>{

                    $('.page-open').fadeOut()
                    $('.page-error').fadeIn()


                })

            } else {

                $('.page-load-pro').fadeOut()
                $('.new-cost-public-page-21').fadeIn()

            }
        },
        open_cost_public_admin(id){
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()
            if (id != this.id_cost_view_sub_cost) {

                this.id_cost_view_sub_cost = id

                axios.get('/panel/costs/get/data/'+id).then((res)=>{

                    this.data_cost_user = res.data
                    $('.page-load-pro').fadeOut()
                    $('.new-cost-public-page-22').fadeIn()



                }).catch((res)=>{

                    $('.page-open').fadeOut()
                    $('.page-error').fadeIn()


                })

            } else {

                $('.page-load-pro').fadeOut()
                $('.new-cost-public-page-22').fadeIn()

            }
        },
        open_cost_public(id){
            $('.menu-list-pay').stop().slideUp() // ORG
            $('.cost-request-admin').stop().slideUp() // ORG
            $('#box_cost_'+id).stop().slideToggle() // ORG


        },
        cls_pages_page_oen(){
            $('.new-cost-public-page-6').fadeOut()

        },
        ok_delete_cost_request()
        {

            $('.new-cost-public-page-11').fadeOut()
            $('.new-cost-public-page-7').fadeIn()
            axios.post('/panel/costs/admin/delete/request', {cost_id:this.cost_id_new}).then((res)=>{

                $('.new-cost-public-page-7').fadeOut()

                $('.new-cost-public-page-1').fadeIn()


            }).catch(()=>{
                $('.new-cost-public-page-7').fadeOut()
                $('.new-cost-public-page-8').fadeIn()
            })

        },
        new_cost_adminـone(){
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-9').fadeOut()

            $('.new-cost-public-page-1').fadeIn()
        },
        new_cost_admin(title, desc, price, time, category, id)
        {

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-9').fadeOut()
            $('.new-cost-public-page-11').fadeIn()
            this.cost_request_title = title
            this.cost_request_desc = desc
            this.cost_request_price = price
            this.cost_request_time = time
            this.cost_request_category = category
            this.cost_id_new = id
            // $('.box-hiden').fadeIn()
            // $('.new-cost-public-page-9').fadeOut()

            // $('.new-cost-public-page-1').fadeIn()
        },
        open_new_user_for_cost_publicـone(id)
        {
            $('.box-hiden').fadeIn()
            $('.page-load-pro').fadeIn()

            this.user_voter_ids = id

            axios.post('/panel/costs/admin/search/user/all', {id:this.user_voter_ids}).then((res)=>{

                if (res.data.length > 0) {
                    this.user_id_search_all = res.data
                    this.user_id_search_all_temp = res.data
                    $('.page-load-pro').fadeOut()
                    $('.new-cost-public-page-10').fadeIn()


                }


            }).catch((res)=>{

                $('.page-open').fadeOut()
                $('.page-error').fadeIn()


            })
        },
        ToRial(str) {
            return str.toLocaleString("en");;
        },
        cls_pages(){



            this.featrue_if_mode_add_user_for_cost = this.featrue_if_mode_add_user_for_cost_org
            $('.box-hiden').fadeOut()
            $('.box-hiden-one').fadeOut()
            $('.page-error-one-format').fadeOut()
            $('.page-open ').fadeOut()
                this.p_family = null
                this.p_size = null
                this.data_det_save_cost = []
                this.cal_total_user_if = null
                this.output_excel_error = []
                this.id_if_mode = []
                this.output_excel_reject = []
                this.output_excel_accept = []
                this.data_search_event = []
                this.data_chart_report=[]
                this.label_chart_report=[]
                this.data_report_data=[]
                this.data_report_label=[]
                this.data_reports = []
                this.user_id_search_all = []
                this.v_p_size = null
                this.data_price_cal = []
                this.user_vote_id   = null
                this.data_zun   = null
                this.title_pay   = null
                this.price_pay   = null
                this.name_cost   = null
                this.data_delete_user = []
                this.load_status = false
                this.id_alert=0
                this.id_save=0
                this.text_comment=null
                this.id_comment=0
                this.title_comment=null
                this.desc_comment=null
                this.path_image_doc=null
                this.title_doc = null
                this.desc_doc = null
                this.error_mobile = null
                $('.edit_input').stop().slideUp()

                this.hidden_doc = true
                this.data_prfile=[]
                this.data_profile_roles=[]
                this.data_profile_new_role=[]
                this.data_profile_all_role=[]
                let $el = $('.file-upload-excel');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();

                $('.check-sa').prop('checked', !$('check-sa').removeProp('checked'));
                $('.check-select-'+id).prop('checked', !$('.check-select-'+id).prop('checked'));
                this.status_select_all_cost = false
        },



        cls_pages_img_bill(){

            $('.new-cost-public-page-3 ').fadeOut()

                this.path_image_doc=null

        },
        cls_msg(){
            $('.msg-view').fadeOut()
        },
        open_new_user_for_cost_public(id)
        {


                axios.post('/panel/costs/admin/get/block').then((res)=>{

                    this.user_blocks = res.data;
                    console.log(this.user_blocks);
                }).catch(()=>{
                    console.log("Error");

                })

            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-2').fadeIn()
            this.cost_id = id
        },
        open_delete_cost(id)
        {
            $('.box-hiden').fadeIn()
            $('.new-cost-public-page-3').fadeIn()
            this.cost_id = id
        }

    },mounted:()=>{


        setTimeout(()=>{
            $('.msg-view').fadeOut()
        }, 3500)



    },


})

app.mount('#app')
AOS.init();


