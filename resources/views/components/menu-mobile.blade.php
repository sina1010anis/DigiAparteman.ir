<div class="d-grid d-md-none">
    <div class="row">
        <div class=" col-md-2 p-1 bg-sa-3 menu-mobile" style="height: 100vh;position: fixed">
            <i @click="cls_menu_mobile" class="bi bi-x-lg co-sa-3 bo-sa-3 bg-sa-5 p-2 rounded-2" style="position: fixed"></i>
            <div class="my-2 p-1 rounded-2" style="height: 10%">
                <a href="{{route('panel.index')}}" class="d-block d-flex w-100 h-100 justify-content-center align-items-center">
                    <img src="/logo_note.png" style="height: 100%" alt="لگو">
                </a>
            </div>
            <div class="w-100 rounded-3 p-2 overflow-y-scroll" style="height: 80%">

                @foreach ($public_menus as $menu)
                <div class="bg-sa-5 p-1 rounded-2 my-2">
                    <div dir="rtl" class="d-flex justify-content-between align-items-center my-pointer py-1">
                        <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                            {!!$menu->icon!!} <span class="my-f-10 my-font-IYB co-sa-4" > {{$menu->name}}</span>
                        </div>
                        <div>
                            <i class="bi bi-arrow-down-up my-f-12 co-sa-4 position-relative" id="box_menu_1"></i>
                        </div>
                    </div>
                    <div class="menu-items" id="menu_mobile_{{$menu->id}}">
                        <ul class="border-top w-100 p-0 m-0" dir="rtl">
                            @foreach ($menu->sub_menus as $sub_menu)
                                <li class=" menu-item my-font-IYM my-f-9 w-100 co-sa-4 p-1 py-2 my-pointer">

                                    <a class="text-decoration-none co-sa-4" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
            <hr>

            @if (auth()->user()->isAdmin())
                @foreach ($private_menus as $menu)
                    <div class="bg-sa-2 p-1 rounded-2 my-2">
                        <div dir="rtl" class="d-flex justify-content-between align-items-center my-pointer py-1">
                            <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                                {!!$menu->icon!!} <span class="my-f-10 my-font-IYB co-sa-4" > {{$menu->name}}</span>
                            </div>
                            <div>
                                <i class="bi bi-arrow-down-up my-f-12 co-sa-4 position-relative" id="box_menu_1"></i>
                            </div>
                        </div>
                        <div class="menu-items" id="menu_mobile_{{$menu->id}}">
                            <ul class="border-top w-100 p-0 m-0" dir="rtl">
                                @foreach ($menu->sub_menus as $sub_menu)
                                    <li class=" menu-item my-font-IYM my-f-9 w-100 co-sa-4 p-1 py-2 my-pointer">

                                        <a class="text-decoration-none co-sa-4" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            @else
                @foreach ($private_menus as $menu)
                    @foreach (get_permmistion() as $per)
                        @if ($per == $menu->role_id)
                            <div class="bg-sa-2 p-1 rounded-2 my-2">
                                <div dir="rtl" class="d-flex justify-content-between align-items-center my-pointer py-1">
                                    <div @click="open_menu_item('{{$menu->id}}')" class="box-menu" >
                                        {!!$menu->icon!!} <span class="my-f-10 my-font-IYB co-sa-4" > {{$menu->name}}</span>
                                    </div>
                                    <div>
                                        <i class="bi bi-arrow-down-up my-f-12 co-sa-4 position-relative" id="box_menu_1"></i>
                                    </div>
                                </div>
                                <div class="menu-items" id="menu_mobile_{{$menu->id}}">
                                    <ul class="border-top w-100 p-0 m-0" dir="rtl">
                                        @foreach ($menu->sub_menus as $sub_menu)
                                            <li class=" menu-item my-font-IYM my-f-9 w-100 co-sa-4 p-1 py-2 my-pointer">

                                                <a class="text-decoration-none co-sa-4" href="{{$sub_menu->address}}">{{$sub_menu->name}}</a>

                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endforeach
            @endif
            </div>
            <div dir="rtl" class="my-2  d-flex bg-sa-2 p-1 rounded-2 justify-content-between align-items-center" style="height: 5%">
                <a dir="rtl" href="/" class="d-flex text-decoration-none">
                    <div class="box-image-user bg-sa-4 rounded-full  overflow-hidden shadow">
                        <img src="/profile_none.png" class="w-100 h-100" alt="تصویر پروفایل">
                    </div>
                    <div class="mx-2">
                        <p class="co-sa-3 m-0 p-0 my-f-11 my-font-IYM">{{auth()->user()->name}}</p>
                        <p class="co-sa-3 m-0 mt-1 p-0 my-f-9 my-font-IYL">{{auth()->user()->mobile}}</p>
                    </div>
                </a>
                <div>
                    <span class="my-f-10 my-font-IYB co-sa-2 btn-sa-vvl">
                        نقش کاربری : {{auth()->user()->role->name}}
                    </span>
                </div>
            </div>
        </div>
        <span  class="d-md-none p-3 icon-menu-mobile">
            <span @click="open_menu_mobile" class="p-2 rounded-2 co-sa-3 bo-sa-3 bg-sa-5">
                <i class="bi bi-list"></i>
            </span>
        </span>
        <div class="col-12 bg-sa-4 p-2 " style="height: 100vh">

            <div class="w-100 row m-0 p-0 h-100 overflow-y-scroll sha-box-panel rounded-2">

                @yield('index')

            </div>

        </div>
    </div>
</div>
