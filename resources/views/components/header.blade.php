<div class="col-12 p-0 row m-0 mb-3" >
    @if(!auth()->check())
        <div class="col-8 col-md-3 p-1 d-flex order-md-0 order-0">
            <a class="btn-hover-shine btn-sa-3 rounded-full mx-1 d-flex justify-content-center bo-sa-1 shadow align-items-center text-decoration-none" href="{{route('login')}}">
                <span style="line-height: 20px" class="my-f-9 text-center my-font-IYM">
                    ورود ساکنین <i class="bi bi-box-arrow-in-right my-f-12 position-relative" style="top: 3px"></i>
                </span>
            </a>
            <a  class="btn-hover-shine rounded-full btn-sa-1 mx-1 d-flex justify-content-center bo-sa-1 align-items-center text-decoration-none shadow" href="{{route('register')}}">
                <span style="line-height: 20px" class="my-f-9 text-center my-font-IYB">
                    ثبت نام مدیر <i class="bi bi-plus-lg my-f-12 position-relative" style="top: 3px"></i>
                </span>
            </a>
        </div>

    @else
        <div class="col-8 col-md-3 p-1 d-flex order-md-0 order-0">
            <a class="btn-hover-shine btn-sa-3 rounded-full mx-1 d-flex justify-content-center bo-sa-1 shadow align-items-center text-decoration-none" href="{{route('panel.index')}}">
                <span style="line-height: 20px" class="my-f-9 text-center my-font-IYM">
                    ورود به پنل <i class="bi bi-box-arrow-in-right my-f-12 position-relative" style="top: 3px"></i>
                </span>
            </a>
            <a class="btn-hover-shine btn-sa-1 rounded-full mx-1 d-flex justify-content-center bo-sa-1 shadow align-items-center text-decoration-none" href="{{route('logout')}}">
                <span style="line-height: 20px" class="my-f-9 text-center my-font-IYM">
                    خروج از حساب <i class="bi bi-box-arrow-in-right my-f-12 position-relative" style="top: 3px"></i>
                </span>
            </a>
        </div>
    @endif

    <div class="col-12 col-md-7 d-flex p-1 justify-content-between order-2 order-md-1 justify-content-md-center align-items-center" dir="rtl">

        @foreach(indexMenu() as $menu)
            <a href="{{$menu->address}}@if($menu->id == 2 || $menu->id == 4)?index=true @endif" class="my-link text-center mx-3 my-f-12 my-font-IYB n-s co-sa-1 text-decoration-none">{{$menu->name}}</a>
        @endforeach


    </div>
    <div class="col-4 col-md-2 p-2 d-flex justify-content-end order-md-2 order-1">
        <a href="{{route('index.index')}}">
            <img src="/lct.png" style="height:25px " alt="Logo Digital Apartman">
        </a>

    </div>

</div>
