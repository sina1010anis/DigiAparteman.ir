@extends('index.page')

@section('index')


<div class="row m-0 p-0 overflow-hidden">

    <div class="col-12 p-3 d-flex bg-sa-3 rounded-3 shadow justify-content-between flex-column align-items-center">

        <img src="/lct.png" style="width: 100%;max-width: 300px" alt="Logo About Page">

    </div>

    <div class="row m-0 p-0" dir="rtl">

        <div class="col-12 my-2 col-md-9 p-2 position-relative">

            <label for="" class="label-sa">جستوجو بر اساس عنوان</label>
            <input @keyup="search_articel" v-model="text_search_learn" type="text" class="input-sa" style="background-color: rgba(0, 0, 0, 0)" placeholder="جستوجو عنوان مقاله ...">

            <div class="position-absolute box-search-articel bg-sa-3 z-10 rounded-2 shadow" v-if="help_search.length">
                <span v-for="(help, index) in help_search" :key='index'>
                    <a class="d-block my-1 p-2 text-decoration-none my-f-11 co-sa-1 my-font-IYM text-end" :href="'/article/'+help.slug">@{{help.title}}</a>
                </span>
            </div>

        </div>

        <div dir="rtl" class="col-12 my-2 col-md-3 p-2 ">

            <label for="" class="label-sa">انتخاب بر اساس دسته</label>
            <select name="" @change="get_category_article" v-model="id_comment" class="input-sa p-2  text-center" dir="rtl" id="" style="background-color: rgba(0, 0, 0, 0)">
                <option value="0" class="text-start p-3 text-center">همه دسته ها</option>
                @foreach (articleCategorys() as $category)
                    <option value="{{$category->id}}" class="text-start p-3 text-center">{{$category->name}}</option>
                @endforeach
            </select>

        </div>

    </div>

    <div v-if="!article_search.length">

        @forelse ($articels as $articel)

            <section dir="rtl" data-aos="down" class="card w-100 my-3 shadow">
                <div class="row g-0">
                <div class="col-md-3 overflow-hidden d-flex justify-content-center align-items-center">
                    <img src="/storage/{{$articel->image}}" loding="lazy" style="width: 250px;height: 250px" alt="{{$articel->slug}}">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class=" my-font-IYM my-f-12 co-sa-1 bg-sa-6 p-2 rounded-1">{{$articel->title}}</h5>
                            <h5 class="my-font-IYM my-f-11 co-sa-1 bg-sa-7 p-2 rounded-1">{{$articel->category->name}}</h5>
                        </div>
                    <div dir="rtl" class=" my-font-IYM my-f-11 text-opacity-50 text-js text-ju">
                        {!! Illuminate\Support\Str::words(strip_tags($articel->body), 100, '...') !!}
                    </div>
                    <div class="d-flex justify-content-between align-items-center my-3">
                        <a href="{{route('index.show.article', ['slug' => $articel->slug])}}" class="btn-sa-h text-decoration-none">ادامه...</a>
                        <p class="m-0 p-0 my-f-13 co-sa-1 my-font-IYL text-start"><small class="text-body-secondary">تاریخ بارگذاری : {{dateFaNormal($articel->created_at)}}</small></p>
                    </div>
                    </div>
                </div>
                </div>
            </section>



        @empty
            <div class="my-4">

                <x-none-data></x-none-data>
            </div>
        @endforelse


    </div>

    <div v-else>
        <div v-if="article_search[0] == 'null'">
            <div class="my-4">

                <x-none-data></x-none-data>
            </div>
        </div>

        <div v-else >
            <section dir="rtl" data-aos="down" class="card w-100 my-3 shadow" v-for="(item, index) in article_search" :key="index">
                <div class="row g-0">
                    <div class="col-md-12">
                        <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class=" my-font-IYM my-f-12 co-sa-1 bg-sa-6 p-2 rounded-1">@{{item.title}}</h5>
                            <a :href="'/article/'+item.slug" class="btn-sa-h text-decoration-none">برسی مقاله</a>
                        </div>
                        <div class="d-flex justify-content-between align-items-center my-3">
                            <p class="m-0 p-0 my-f-13 co-sa-1 my-font-IYL text-start"><small class="text-body-secondary">تاریخ بارگذاری : {{dateFaNormal($articel->created_at)}}</small></p>
                        </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div v-if="!article_search.length" class="w-100 bg-sa-3 rounded-2 rounded-top-2 shadow d-flex justify-content-around align-items-center" style="height: 50px">
        {{$articels->links('pagination::bootstrap-5')}}
    </div>

</div>
@endsection
