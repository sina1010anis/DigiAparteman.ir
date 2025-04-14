<?php

namespace Database\Seeders;

use App\Models\IndexFooter;
use App\Models\IndexFooterItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public $title = ['دسترسی سریع','ارتباط سریع', 'دیجیتال آپارتمان چیست؟', 'اطلاع از آخرین اخبار'];

    public $items = [

        ['address' => '/index', 'desc' => 'صفحه اصلی', 'index_footer_id' => 1],
        ['address' => '/login', 'desc' => 'صفحه ورود', 'index_footer_id' => 1],
        ['address' => '/register', 'desc' => 'صفحه ثبت نام کدیر', 'index_footer_id' => 1],
        ['address' => '/help', 'desc' => 'آموزش نرم افزار', 'index_footer_id' => 1],
        ['address' => null, 'desc' => '0993-917-6172 98+', 'index_footer_id' => 2],
        ['address' => null, 'desc' => '939-523-1890 98+', 'index_footer_id' => 2],
        ['address' => null, 'desc' => '    دیجیتال آپارتمان، راهکاری نوآورانه برای کسانی است که می‌خواهند بدون دردسر، مدیریت ساختمان را به ساده‌ترین و حرفه‌ای‌ترین شکل ممکن انجام دهند. فرقی نمی‌کند که ساختمان شما مسکونی، اداری، تجاری یا حتی یک مرکز پزشکی باشد؛ این پلتفرم همه چیز را در یک فضای یکپارچه و هوشمند برایتان فراهم می‌کند. دیگر نیازی به چندین نرم‌افزار مختلف نیست! با دیجیتال آپارتمان، تمام فرآیندهای مدیریتی را در یک محیط کاربرپسند و پیشرفته انجام دهید. اما جذاب‌تر از همه این است که این سیستم فقط برای مدیریت ساختمان نیست! می‌توانید کارهای شخصی خود را هم با آن سامان دهید و زندگی‌تان را نظم بشتر بی‌دغدغه‌تر پیش ببرید.', 'index_footer_id' => 3],
        ['address' => null, 'desc' => 'برای اطلاع از اخرین اخر میتواند شماره موبایل خود را نزد ما به امانت نگدارید.', 'index_footer_id' => 4],

    ];



    public function run(): void
    {

        foreach($this->title as $item){

            IndexFooter::create([
                'title' => $item
            ]);

        }

        foreach($this->items as $item){

            IndexFooterItem::create($item);

        }

    }
}
