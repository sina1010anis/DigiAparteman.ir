<?php

namespace App\Repo\Notife\Messages;

trait StatusMessages
{

    public string $cost_request = 'یک درخواست جدید از سمت کاربر ثبت شد';

    public string $pay_request = 'یک کاربر درخواست برسی پرداختی هزینه خود را دارد';

    public string $pay_request_cost = 'یک کاربر درخواست برسی پرداختی بدهی خود را دارد';

    public string $new_rule_message =  'یک قوانون جدید توسط مدیریت ساختمان ثبت شد';

    public string $delete_comment = 'یک پیام مدیریت توسط مدیر حذف شد';

    public string $new_comment = 'یک پیام جدید توسط مدیریت ثبت شد';

    public string $edit_comment = 'یک پیام توسط مدیریت ویرایش شد';

    public string $edit_rule_message = 'یک قوانون توسط مدیریت ساختمان ویرایش شد';

    public string $delete_rule_message = 'یک قوانون توسط مدیریت ساختمان حذف شد';

    public string $edit_alert_message = 'یک اطلاعیه توسط مدیریت ساختمان ویرایش شد';

    public string $view_alert_user = 'یک اطلاعیه توسط کاربر ساختمان برسی شد';

    public string $new_alert_message = 'یک اطلاعیه توسط مدیریت ساختمان ایجاد شد';

    public string $delete_alert_message ='یک اطلاعیه توسط مدیریت ساختمان حذف شد';

    public string $edit_status_request = 'وضعیت درخواست هزینه توسط مدیریت تغییر کرد';

    public string $edit_status_vote_request_no =  'وضعیت درخواست رای گیری توسط مدیریت رد شد';

    public string $new_user_one =  'یک کاربر جدید به ساختمان شما اضافه شد';

    public string $new_user_excel =  'کاربران جدیدی از طریق اکسل اضافه شده انند';

    public string $edit_plane =  'پلن نرم افزار شما توسط مدیریت اصلی تغییر کرد';

    public string $new_revival =  'اشتراک پلن شما شارژ شد';

    public string $edit_status_vote_request_yes = 'وضعیت درخواست رای گیری توسط مدیریت تایید شد';

    public string $edit_link_pay = 'لینک پرداخت توسط مدیر حسابداری تغییر کرد';

    public string $edit_follow_vote = 'وضعیت درخواست هزینه توسط مدیریت تغییر کرد و اماده رای گیری است';

    public string $edit_follow_aco = 'وضعیت درخواست هزینه توسط مدیریت تایید شد و اماده ایجاد هزینه است';

    public string $new_vote_request ='یک بستر جدید رای گیری توسط مدیریت ساختمان ثبت شد';

    public string $new_vote_request_user = 'یک درخواست جدید رای گیری توسط کاربر ثبت شد';

    public string $new_block = 'یک بلوک جدید ایجاد شد.';

    public string $new_voter_request ='یک رای ثبت شد';

    public string $new_cost ='هزینه جدید توسط مدیریت حسابداری ثبت شد';

    public string $new_cost_sub ='ریز هزینه برای ساکنین تعریف شد';

    public string $delete_cost_sub ='یک هزینه توسط مدیر حسابداری حذف شد';

    public string $delete_cost_reuqest_sub ='یک درخواست توسط حسابدار حذف شد و اماده سازی برای ایجاد هزینه شد';

    public string $edit_cost_sub = 'یک زیر هزینه توسط مدیر حسابداری ویرایش شد';

    public string $edit_cost_status =  'وضعیت یک پرداختی هزینه توسط مدیر حسابداری تغییر کرد';

    public string $edit_cost_status_auto =  'هزینه برای افراد جدید به صورت اتومات اضافه شد';

    public string $new_bill =  'یک قبض جدید توسط مدیریت قبوض ثبت شد';

    public string $send_vote_aco = 'رای گیری تایید شده و به پایان رسیده و به حسابدار برای ایجاد هزینه برای حسابدار ارسال شد';

    public string $delete_bst_vote =  'یک بستر رای گیری توسط مدیر رای گیری حذف شد';

    public string $delete_bill = 'یک قبض توسط مدیریت قبوض حذف شد';

    public string $delete_clean_request = 'یک درخواست متصدی نظافت توسط مدیریت نظافت حذف شد';

    public string $delete_clean = 'یک درخواست نظافتی توسط مدیریت نظافت حذف شد';

    public string $edit_bill = 'یک قبض توسط مدیریت قبوض ویرایش شد';

    public string $edit_clean_request ='یک درخواست متصدی نظافت ویرایش شد';

    public string $edit_clean ='یک درخواست نظافتی ویرایش شد';

    public string $new_event ='رویداد جدید اضافه شد';

    public string $null_debt ='یک بدهی توسط مدیریت یا حسابدار صفر شد';

    public string $check_debt ='یک بدهی دستی وارد شده توسط مدیریت برسی شد';

    public string $check_cost ='یک پرداخت هزینه توسط مدیریت برسی شد';

    public string $down_debt ='یک بدهی توسط مدیریت یا حسابدار کسر شد';

    public string $up_debt ='یک بدهی توسط مدیریت یا حسابدار اضافه شد';

    public string $send_clean_admin ='یک درخواست نظافتی توسط مدیریت نظافت به مدیریت ساختمان ارسال شد';

    public string $send_clean_acco ='یک درخواست نظافتی توسط مدیریت نظافت به مدیریت حسابداری ارسال شد';

    public string $new_clean_request ='یک درخواست جدید توسط مدیریت نطافتی ایجاد شد';

    public string $new_clean = 'یک درخواست نظافت توسط مدیریت نطافتی ایجاد شد';

    public string $edit_profile = 'اطلاعات یک کاربر توسط مدیریت ساختمان ویرایش شد';

    public string $edit_admin_send = 'مدیریت ساختمان تغییر کرد';


}
