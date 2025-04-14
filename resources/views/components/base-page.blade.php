<div class="col-12 m-0 p-0 rounded-2 rounded-bottom-0 item-file mt-2" style="height: calc(100vh - 300px)">
    <div class="w-100 h-100 bg-sa-3 p-2 shadow rounded-1 rounded-bottom-0  rounded-top-0 overflow-y-scroll">
        {{$slot}}
    </div>
</div>
@if (isset($page))
    <div class="w-100 bg-sa-3 rounded-2 rounded-top-0 shadow d-flex justify-content-around" style="height: 50px">
        {{$page}}
    </div>
@endif
