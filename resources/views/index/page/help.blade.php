@extends('index.page')

@section('index')
<div class="shadow w-50 h-100 m-0  rounded-0 rounded-start-3  bg-sa-4 rounded-2 overflow-y-scroll" id="list_menu_mobile" style="height: 100%;display: none" >
    <div class="w-100 h-100 p-1">
        <div class="position-relative">
            <input dir="rtl" type="text" class="input-sa my-font-IYM co-sa-1 my-f-9" @keyup="search_learn" v-model="text_search_learn" placeholder="جستوجو عنوان آموزش..." style="background-color: rgba(0, 0, 0, 0)">
            <div class="output-search p-2 bg-sa-3 shadow rounded-2 overflow-y-scroll" v-if="help_search.length">
                <span v-for="(help, index) in help_search" :key='index'>
                    <a class="d-block my-1 p-2 text-decoration-none my-f-11 co-sa-1 my-font-IYM text-end" :href="'/help/'+help.slug">@{{help.name}}</a>
                </span>
            </div>
        </div>
        @forelse ($menus as $menu)
            <div class="my-4" >
                <div class="d-flex justify-content-between my-pointer n-s align-items-center" @click="open_list_help('{{$menu->id}}')" dir="rtl">

                    <span class="my-f-11 co-sa-1 my-font-IYM">
                        {{$menu->name}}
                    </span>

                    <span class="my-f-11 co-sa-1 ">
                        <i class="bi bi-arrow-down-up"></i>
                    </span>

                </div>
                <div class=" rounded-1 bo-sa-1 my-1 menu-profile-pc"  id="help_box_mobile_{{$menu->id}}" style="display: none">
                    @foreach ($menu->subMenus as $sub)
                        <a dir="rtl" class="my-f-10 d-block  text-decoration-none my-1 text-js text-ju text-end p-2 co-sa-1 my-font-IYM" href="{{route('index.help', ['help' => $sub->slug])}}"> <i class="bi bi-arrow-left-short"></i> {{$sub->name}} </a>
                    @endforeach
                </div>
            </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse
    </div>
</div>
<div class="row m-0 p-0" >

    <div class="d-md-none col-12 d-flex p-2 my-pointer justify-content-between align-items-center n-s" dir="rtl" @click="open_list_menu_mobile">
        <span class="my-font-IYL my-f-11 co-sa-1">آموزش</span>
        <span><i class="bi p-1 bg-sa-3 rounded-1 bi-list co-sa-1 my-f-14"></i></span>
    </div>


        <div class="col-12 col-md-9 col-lg-10 border-top-0 border-start-0 border-end-0 m-0 p-2 " style="height: 90vh">
            <div class="bg-sa-3 rounded-2 w-100 h-100 overflow-y-scroll p-3">
                <div>
                    @forelse ($help->helpBodys as $body)
                        <section dir="rtl">
                            <div class="my-2">
                                <h3 class="my-font-IYB co-sa-1">{{$body->title}}</h3>
                                <p dir="rtl" class="my-font-IYM my-f-12 co-sa-1 my-3 text-js text-ju"> <i class="bi bi-circle-fill co-sa-5 my-f-9 mx-2"></i> {{$body->body}}</p>
                            </div>
                            <div class="video-container w-100 my-2" style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;">
                                {!! $body->link_video !!}
                            </div>
                            <div class="my-3">
                                <p class="my-font-IYM my-f-11 co-sa-1">{{$body->desc}}</p>
                            </div>
                            <div class="my-3">
                                {!!$body->end_desc!!}
                            </div>
                        </section>
                    @empty
                        <div class="my-4">
                            <x-none-data></x-none-data>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>

        <div class=" d-none d-md-grid shadow col-md-3 col-lg-2 p-3 m-0 rounded-0  bg-sa-4 rounded-2 overflow-y-scroll" style="height: 90vh" >
            <div class="w-100 h-100">
                <div class="position-relative">
                    <input dir="rtl" type="text" class="input-sa my-font-IYM co-sa-1 my-f-9" @keyup="search_learn" v-model="text_search_learn" placeholder="جستوجو عنوان آموزش..." style="background-color: rgba(0, 0, 0, 0)">
                    <div class="output-search p-2 bg-sa-3 shadow rounded-2 overflow-y-scroll" v-if="help_search.length">
                        <span v-for="(help, index) in help_search" :key='index'>
                            <a class="d-block my-1 p-2 text-decoration-none my-f-11 co-sa-1 my-font-IYM text-end" :href="'/help/'+help.slug">@{{help.name}}</a>
                        </span>
                    </div>
                </div>
                @forelse ($menus as $menu)
                    <div class="my-4" >
                        <div class="d-flex justify-content-between my-pointer align-items-center n-s" @click="open_list_help('{{$menu->id}}')" dir="rtl">

                            <span class="my-f-11 co-sa-1 my-font-IYM">
                                {{$menu->name}}
                            </span>

                            <span class="my-f-11 co-sa-1 ">
                                <i class="bi bi-arrow-down-up"></i>
                            </span>

                        </div>
                        <div class=" rounded-1 bo-sa-1 my-1 menu-profile-pc" id="help_box_{{$menu->id}}" style="display: none">
                            @foreach ($menu->subMenus as $sub)
                                <a dir="rtl" class="my-f-10 d-block text-decoration-none my-1 text-js text-ju text-end p-2 co-sa-1 my-font-IYM" href="{{route('index.help', ['help' => $sub->slug])}}"> <i class="bi bi-arrow-left-short"></i>  {{$sub->name}} </a>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <x-none-data></x-none-data>
                @endforelse
            </div>
        </div>

</div>


@endsection
