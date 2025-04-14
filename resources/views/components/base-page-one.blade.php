<div class="col-12 m-0 p-0 rounded-2 item-file mt-2" style="height: calc(100vh - 210px)">
    <div class="w-100 h-100 bg-sa-3 p-2 shadow rounded-1 rounded-top-0 overflow-y-scroll">
        {{$slot}}
    </div>
</div>
<div class="w-100 bg-sa-3 rounded-2 rounded-top-0 shadow d-flex justify-content-around" style="height: 50px">
    @if (isset($page))
        {{$page}}
    @endif
</div>
