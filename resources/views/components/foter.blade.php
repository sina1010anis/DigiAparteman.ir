<div class="container-fluid position-relative overflow-hidden mt-3">
    <footer class="overflow-hidden z-10 p-3" dir="rtl">
        <div class="row ">
            @foreach (indexFooter() as $item)
                <div @if($item->id == 3 || $item->id == 4) class="col-12 col-md-7 mb-3" @else class="col-6 col-md-2 mb-3 p-2" @endif >

                <h5 class="my-f-12 co-sa-1 my-font-IYB">{{$item->title}}</h5>
                <ul class="nav flex-column me-2">

                    @foreach ($item->items as $featrue)
                        @if ($featrue->address)
                            <li class="nav-item my-3"><a href="{{($featrue->id == 5 || $featrue->id == 6) ? 'tel:'.$featrue->address :$featrue->address}}" class="text-decoration-none my-f-11 my-font-IYL co-sa-1"> <i class="bi bi-caret-left-fill"></i>   {{$featrue->desc}}  </a></li>
                        @else
                            <li class="nav-item my-3"><a class="text-decoration-none my-f-11 my-font-IYL co-sa-1 text-js text-ju"> <i class="bi bi-caret-left-fill"></i>   {{$featrue->desc}}  </a></li>
                        @endif


                    @endforeach

                    @if ($item->id == 4)
                        <form action="" class="d-flex">
                        <div class="d-flex flex-column flex-sm-row w-100 gap-2">
                            <input id="newsletter1" type="text" class=" input-sa" placeholder="شماره موبایل" style="background-color: rgba(0,0,0,0)">
                            <button class="btn-sa-h w-100" type="button">ثبت <i class="bi bi-phone-vibrate"></i> </button>
                        </div>
                        </form>
                        <div class="col-12 col-md-12 my-3 d-flex justify-content-center align-items-center">
                        <img src="/lct.png" style="width: 200px" alt="Logo">
                        </div>
                    @endauth
                </ul>
                </div>
            @endforeach



      </div>

      <div class="d-flex align-items-center  flex-sm-row justify-content-center py-4 my-4 border-top">
          <div class="d-flex flex-wrap justify-content-center align-items-center">

            @forelse (indexFooterLicence() as $licence)

                <div class="box-licecne bo-sa-1 rounded-1 shadow m-2 d-flex justify-content-center align-items-center" style="background-color: rgba(0, 0, 0, 0)">
                    <div class="h-50 w-50 d-flex justify-content-center align-items-center">
                        {!! $licence->body !!}
                    </div>
                </div>
            @empty

                <x-none-data></x-none-data>

            @endforelse

        </div>
    </div>
    <p class="my-f-12 text-center co-sa-1 my-font-IYM">©تمامی حقوق نزد {{env('APP_PANEL_NAME')}} محفوظ است -  ۱۴۰۳ </p>
    </footer>
    <div class="cir-foter z-1"></div>

  </div>
