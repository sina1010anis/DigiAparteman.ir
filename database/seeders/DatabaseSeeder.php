<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Role;
use App\Models\Rolue;
use App\Models\SubMenu;
use App\Models\User;
use App\Models\World;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */

     const Bills = [

        'برق',
        'گاز',
        'اب',
        'تلفن',
        'خلافی',
        'دیگر قبوض',

    ];
    const MENUS = [
        ['هزینه ها', 'bi-cash-stack', 1],
        ['قوانین', 'bi-card-list', 1],
        ['اخطار ها', 'bi-info-circle', 1],
        ['قبوض', 'bi-receipt', 1],
        ['رای گیری', 'bi-award', 1],
        ['اطلاعیه ها', 'bi-bell', 1],
        ['نظافت', 'bi-stars', 1],
        ['گفتوگو', 'bi-chat', 1],
        ['پایگاه دانش','bi-door-open', 1],
        ['مدیریت حسابداری','bi-person-check', 2],
        ['مدیریت رای گیری','bi-person-check', 3],
        ['مدیریت اطلاعیه ها','bi-person-check', 4],
        ['مدیریت نظافت ','bi-person-check', 5],
        ['مدیریت اخطار ها ','bi-person-check', 6],
        ['مدیریت اصلی','bi-person-check', 8],
        ['باغبانی ','bi-person-check', 9],
        ['سرایداری ','bi-person-check', 7],
        ['مدیریت قبوض ','bi-person-check', 11],
        ['درخواست ها ','bi-stickies', 1],
        ['یادداشت ها ','bi-card-list', 1],
        ['نگهبانی','bi-shield-exclamation', 1],
        ['ساختمان من','bi-info-circle', 1],
    ];

    const SUBMENUS = [
        [['هزینه ها', '/costs', 1], ['درخواست هزینه', '/costs/request', 19], ['پیگیری درخواست هزینه', '/costs/follow', 19]],
        [['قوانین عمومی اپارتمان نشینی', 'https://dadista.org/blog/rules-of-apartment-living-law/', 2], ['قانوانین ثبت شده مدیریت', '/rules/admin', 2]],
        [['اخطار ساکنین', '/warning/', 3]],
        [['تمامی قبض های ساختمان', '/bill', 4],['قبوض شخصی', '/bill', 4]],
        [ ['رای گیری درخواست ها', '/vote/my', 5], ['درخواست های رای گیری', '/vote/request', 19],],
        [['اطلاعیه فرایند ها', '/notife/public', 6], ['اطلاعیه های ساختمان', '/notife/private', 6], ],
        [['بخش نظافت', '/clean/public', 7]],
        [['گفتوگو عمومی', '/chat/public', 8], ['پیام های مدیریت', '/chat/admin', 8]],
        [[' اموزش نرم افزار', '/help', 9]],
        [['مدیریت پرداختی ها', '/costs/admin', 10]],
        [['ایجاد بستر جدید رای گیری', '/vote/admin/create', 11]],
        [['ثبت نظافت کلی', '/cleaning/admin/create', 13], ['ثبت ایجاد درخواست', '/cleaning/admin/request', 13]],
        [['ثبت در خواست هزینه', '/admin/admin/cost/request', 15], ['ثبت در خواست رای گیری', '/admin/admin/vote/request', 15], [' پیام ها تکی  ', '/panel/chat/admin', 15],['مدیریت منوها', '/admin/admin/menu', 15],['مدیریت نقش ها', '/admin/admin/roles/', 15],['مدیریت  رویدادها', '/admin/admin/events/', 15]],
        [['ثبت ایجاد درخواست', '/gardener/admin/request', 16]],
        [['ثبت ایجاد درخواست', '/janitor/admin/request', 17]],
        [['قبض های ساختمان', '/bill/admin', 18]],
        [['یادداشت های شخصی', '/notes', 20]],
        [['برسی ورودی خروجی ها', '/guard', 21]],
        [['رزرو مشاعات و رویداد ها', '/events', 24], ['صندوق ساختمان شما', '/safe', 24], ['نرم افزار/ساختمان/ساکنین', '/info', 24], ['اسناد ساختمان', '/documnets', 24]],

    ];

    const Roles = ['کاربر عادی', 'حسابدار', 'مدیر ارآ', 'مدیر رویداد', 'مدیر نظافتی','مدیریت اخطار ها', 'مدیر اصلی', 'دارای نقش', 'مدیریت قبوض', 'نگهبانی'];

    const Rolues = ['این یک متن ازمایشی برای بخش قوانین ساختمان است و لطفا این متن را در نظر نگیرید که باعث گمراهی نشود'];

    const CATEGORYS = [

        ['تعمیر', Null],
        ['نطافت', Null],
        ['زیبایی', Null],
        ['شارژ', Null],
        ['جایگیزین', Null],
        ['رفاهی', Null],
        ['جریمه', Null],
        ['متفرقه', Null]

    ];


    public function run(): void
    {
        // User::factory(10)->create();

        World::factory()->create([
            'name' => 'ساختمان ارایا ',
            'expire' => '2024-11-30 08:13:24'
        ]);

        foreach (self::Bills as $bill) {

            Bill::create([

                'name' => $bill,

            ]);

        }

        foreach (self::Roles as $role) {

            Role::create([

                'name' => $role,

            ]);

        }


        foreach (self::CATEGORYS as $category) {

            Category::create([

                'name' => $category[0],
                'world_id' => $category[1],

            ]);

        }

        foreach (self::Rolues as $rolue) {

            Rolue::create([

                'body' => $rolue,

            ]);

        }

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'world_id' => '1',
            'mobile' => '09395231890'
        ]);




        foreach (self::MENUS as $menu) {

            Menu::create([

                'name' => $menu[0],

                'icon' => $menu[1],

                'role_id' => $menu[2]

            ]);

        }



        foreach (self::SUBMENUS as $menus) {

            foreach ($menus as $menu) {

                SubMenu::create([

                    'name' => $menu[0],

                    'address' => $menu[1],

                    'menu_id' => $menu[2],

                ]);

            }

        }

        Menu::where('id', 12)->delete();
        Menu::where('id', 14)->delete();
        Menu::where('id', 23)->delete();
        Menu::where('id', 22)->delete();

    }
}
