@extends('index.page')

@section('index')

<div class="row m-0 p-0">

    <div class="col-12 p-3 d-flex bg-sa-3 rounded-3 shadow justify-content-between flex-column align-items-center">

        <img src="/lct.png" style="width: 100%;max-width: 300px" alt="Logo About Page">

    </div>

    <div class="col-12 p-3">

        @forelse ($abouts as $about)
            <article data-aos="fade-right" class="my-5" itemscope itemtype="https://schema.org/Article">
                <div class="d-flex justify-content-between flex-column flex-md-wrap align-items-center">
                    <figure class="rounded-2 shadow overflow-hidden">
                        <img src="{{ asset($about->image) }}"
                            style="height: 200px; max-width: 100%;"
                            alt="{{ $about->title }} - توضیحات و معرفی"
                            title="{{ $about->title }}"
                            loading="lazy"
                            itemprop="image">
                    </figure>
                    <h2 class="my-font-IYB co-sa-1 text-js text-ju" dir="rtl" itemprop="headline">
                        <b>{{ $about->title }}</b>
                    </h2>
                </div>
                <p class="my-font-IYM my-f-11 text-js text-ju co-sa-1 my-3" dir="rtl" itemprop="articleBody">
                    {!! nl2br(e($about->desc)) !!}
                </p>
            </article>
        @empty
            <x-none_data></x-none_data>
        @endforelse



    </div>

    <div class="col-12 col-md-8 offset-md-2 p-3">

        <div class="w-100 p-4 bg-sa-3 rounded-2 d-flex justify-content-between align-items-center">

            <div class="d-flex p-2 justify-content-center align-items-center bo-sa-1 rounded-2 shadow" style="width: 150px;height: 150px">

                <img src="{{asset('lct.png')}}" alt="Logo Website">

            </div>
            <div class="d-flex justify-content-between align-items-end flex-column">

                @forelse ($ends as $end)
                    <p class="my-font-IYM my-f-12 co-sa-1">{{$end->title}}: <span class="my-font-IYL-i ">{{$end->desc}}</span></p>
                @empty
                    <x-none-data></x-none-data>
                @endforelse


            </div>

        </div>

    </div>

</div>

@endsection
