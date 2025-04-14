{{-- <div dir="rtl" class="d-flex my-3 bg-sa-3 bo-sa-1-2 p-2 rounded-2 justify-content-between align-items-center">

    <label for="{{$id}}" class="label-sa-b">{{$title}}</label>
    <div class="cntr">
        <input class="hidden-xs-up" id=" cbx" name="{{$name}}" v-model="{{$vmodel}}" type="radio" value="{{$value}}"  @if($select) selected @endif>
        <label for="cbx" class="cbx"></label>
    </div>
</div> --}}
<div dir="rtl" class="d-flex my-3 p-2 rounded-2 justify-content-between align-items-center">
    <label for="{{$id}}" class="label-sa-b">{{$title}}</label>
    <div class="cntr">
        <input class="hidden-xs-up"  type="checkbox" checked="" id="cbx {{$id}}" name="{{$name}}" v-model="{{$vmodel}}" value="{{$value}}" @if($select) selected @endif>
        <label class="cbx" for="cbx"></label>
    </div>
</div>

