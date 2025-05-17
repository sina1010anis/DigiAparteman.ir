<div dir="rtl" class="col-12 bg-sa-3 d-flex mb-0 justify-content-between p-2" style="height: 70px" >

    <div class="d-flex align-items-center ">
        <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
            <i class="bi {{$icon}} co-sa-1" style="font-size: 25px"></i>
        </span>
        <div class="d-flex flex-column mx-2">
            <span class="my-font-IYM my-f-11 co-sa-1">{{$title}}@if (isset($url)) <x-play url="{{$url}}"></x-play> @endif</span>
            <span class="my-font-IYL my-f-10 co-sa-1 mt-1">{{$desc}}</span>
        </div>
    </div>

    <div class="d-flex justify-content-center align-items-center">
        <span style="width: 40px;height: 40px;" class="bg-sa-4 rounded-1 d-flex justify-content-center align-items-center">
            <i class="bi bi-arrow-90deg-down co-sa-1" style="font-size: 17px"></i>
        </span>
    </div>

</div>
