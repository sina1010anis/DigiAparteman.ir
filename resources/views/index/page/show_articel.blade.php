@extends('index.art')

@section('meta')

    {!!$data->meta!!}

@endsection

@section('index')

    <div class="row m-0 p-0 my-2 rounded-2 shadow bg-sa-3">

        <div class="d-flex justify-content-center align-items-center flex-column">
            <h5 class="my-font-IYB text-center co-sa-1 my-2" ><b>{{$data->title}}</b></h5>
            <img src="/storage/{{$data->image}}" style="width: 350px;height: 350px;" alt="{{$data->slug}}" class="my-2 rounded-2">
        </div>
        <div dir="rtl">

            {!!$data->body!!}

        </div>

    </div>

    {!!$data->scrtip!!}
@endsection
