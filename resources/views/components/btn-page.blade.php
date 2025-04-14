{{-- <span class="btn-page d-flex flex-column p-1 bg-sa-5 my-pointer co-sa-3 rounded-2 shadow " style="z-index: 2">

    <div class="m-0 p-0 meun-list-btn" style="display: none">
        {{ $slot }}
    </div>
    <span @click="show_menu_list" class="w-100 h-100 d-flex justify-content-center  align-items-center">
        <i class="bi bi-collection mx-2 co-sa-1  my-f-15"></i>
        <span class="my-font-IYL my-f-13  co-sa-1 ">عملیات</span>
    </span>


</span> --}}
<span class="btn-page d-none btn-page-new d-md-flex flex-column p-1 bg-sa-5 my-pointer co-sa-1 co-sa-3 rounded-full shadow " style="z-index: 2">

    <div class="m-0 p-0 meun-list-btn" style="display: none">
        {{$slot}}
    </div>

    <span @click="show_menu_list" class=" w-100 h-100 d-flex justify-content-center  align-items-center">
        <i class="bi bi-gear  icon-btn-menu" style="font-size: 25px"></i>
    </span>
</span>

<span class="btn-page d-flex btn-page-new d-md-none flex-column p-1 bg-sa-5 my-pointer co-sa-1 co-sa-3 rounded-full shadow " style="z-index: 2">

    <span @click="show_menu_list" class=" w-100 h-100 d-flex justify-content-center  align-items-center">
        <i class="bi bi-gear  icon-btn-menu" style="font-size: 25px"></i>
    </span>

    <div class="m-0 p-0 meun-list-btn" style="display: none">
        {{$slot}}
    </div>
</span>
