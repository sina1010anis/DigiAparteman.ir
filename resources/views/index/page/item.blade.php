@extends('index.page')

@section('index')

<div class="row m-0 p-0">

    <div class="col-12 p-3 d-flex bg-sa-3 rounded-3 shadow justify-content-between flex-column align-items-center">

        <img src="/lct.png" style="width: 100%;max-width: 300px" alt="Logo About Page">

    </div>

    <div class="my-4 mb-5">

        <div class="my-3 d-flex justify-content-center align-item-center position-relative">
            <img src="/storage/{{$body->image}}" style="width: 100%;max-width: 500px;" alt="{{$body->item->name}}">
            <span class="name-item-for-page my-f-15 my-font-IYB co-sa-3 opacity-75 rounded-full bg-sa-1 p-3">{{$body->item->name}}</span>
        </div>

        <div class="my-2 p-4 bg-sa-3 shadow rounded-2">
            <p class="my-f-12 co-sa-1 my-font-IYM text-js text-ju " style="line-height: 35px" dir="rtl">
                {{$body->body}}
            </p>

        </div>

    </div>


</div>

@endsection
