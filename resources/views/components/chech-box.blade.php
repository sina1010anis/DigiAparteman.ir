<div dir="rtl" class="d-flex my-1 p-1 bg-sa-4 bo-sa-1 rounded-2 justify-content-between align-items-center">

    <label for="{{$id}}" class="label-sa-b">{{$title}}</label>
    <label style="scale: 0.9" class="switch">
        <input id="{{$id}}" name="{{$name}}" v-model="{{$vmodel}}" type="checkbox">
        <span class="slider"></span>
    </label>
</div>
