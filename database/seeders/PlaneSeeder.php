<?php

namespace Database\Seeders;

use App\Models\IndexPlane;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlaneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    public $featrues = [
        ['plane_id' => 1, 'title' => 'تعداد کاربران', 'has' => 'نامحدود'],
        ['plane_id' => 1, 'title' => ' پشتیبانی', 'has' => 'نامحدود'],
        ['plane_id' => 1, 'title' => ' مدیریت هزینه', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' قوانین', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => 'پریت و گزارش', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' اخطار', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' قبوض', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' رای گیری', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' اطلاعیه', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' نظافت', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' گفتوگو', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' درخوسات ها', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' شخصی', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' نگهبانی', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' رزرو و مشاعات', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' استاد ساختمان', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 1, 'title' => ' نوع اطلاع رسانی', 'has' => 'داخلی'],
        ['plane_id' => 2, 'title' => 'تعداد کاربران', 'has' => 'نامحدود'],
        ['plane_id' => 2, 'title' => ' پشتیبانی', 'has' => 'نامحدود'],
        ['plane_id' => 2, 'title' => ' مدیریت هزینه', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' قوانین', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => 'پریت و گزارش', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' اخطار', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' قبوض', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' رای گیری', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' اطلاعیه', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' نظافت', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' گفتوگو', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' درخوسات ها', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' شخصی', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' نگهبانی', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' رزرو و مشاعات', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' استاد ساختمان', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 2, 'title' => ' نوع اطلاع رسانی', 'has' => 'داخلی'],
        ['plane_id' => 3, 'title' => 'تعداد کاربران', 'has' => 'نامحدود'],
        ['plane_id' => 3, 'title' => ' پشتیبانی', 'has' => 'نامحدود'],
        ['plane_id' => 3, 'title' => ' مدیریت هزینه', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' قوانین', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => 'پریت و گزارش', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' اخطار', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' قبوض', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' رای گیری', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' اطلاعیه', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' نظافت', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' گفتوگو', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' درخوسات ها', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' شخصی', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' نگهبانی', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' رزرو و مشاعات', 'has' => '<span><i class="bi bi-x-circle-fill mx-2 my-f-14" style="color: red;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' استاد ساختمان', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 3, 'title' => ' نوع اطلاع رسانی', 'has' => 'پیام رسان بله'],
        ['plane_id' => 4, 'title' => 'تعداد کاربران', 'has' => 'نامحدود'],
        ['plane_id' => 4, 'title' => ' پشتیبانی', 'has' => 'نامحدود'],
        ['plane_id' => 4, 'title' => ' مدیریت هزینه', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' قوانین', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => 'پریت و گزارش', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' اخطار', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' قبوض', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' رای گیری', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' اطلاعیه', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' نظافت', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' گفتوگو', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' درخوسات ها', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' شخصی', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' نگهبانی', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' رزرو و مشاعات', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' استاد ساختمان', 'has' => '<span><i class="bi bi-check-circle-fill mx-2 my-f-14" style="color: green;position: relative;top: 3px"></i></span>'],
        ['plane_id' => 4, 'title' => ' نوع اطلاع رسانی', 'has' => 'پیامک/sms'],
    ];



    public function run(): void
    {
        foreach($this->featrues as $item) {

            IndexPlane::create($item);

        }
    }
}
