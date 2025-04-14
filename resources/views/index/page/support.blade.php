@extends('index.page')

@section('index')

    <div dir="rtl" class="d-flex justify-content-between align-items-center my-4">
        <div class="d-flex justify-content-start align-items-center">
            <span class="d-flex justify-content-center align-items-center bo-sa-1  mx-2 rounded-full bg-sa-4" style="width: 110px;height: 110px;">
                <i class="bi bi-headset co-sa-1" style="font-size: 60px"></i>
            </span>
            <span class="my-f-15 co-sa-1 my-font-IYM mx-2 ">
                پشتیبانی عمومی نرم افزار
            </span>
        </div>
        <div>
            <span @click="open_support_page" class="d-flex justify-content-center  my-pointer align-items-center bo-sa-1  mx-2 rounded-full bg-sa-4" style="width: 30px;height: 30px;">
                <i class="bi bi-plus co-sa-1 my-f-20"></i>
            </span>
        </div>
    </div>

    <div class=" bg-sa-3 rounded-3 shadow overflow-y-scroll no-scroll-wrapper" style="max-height: 70vh;height: 70vh;max-width: 98%; width:98%;margin-left: 1%">

        <div class="no-scroll-wrapper">
            <table dir="rtl" class="table table-hover mt-2 no-scroll-table">
                <thead style="background-color: rgb(165, 165, 165);">
                    <tr>
                        <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                        <th class="my-font-IYM my-f-10 co-sa-1 multi-line">موضوع</th>
                        <th class="my-font-IYM my-f-10 co-sa-1">شماره</th>
                        <th class="my-font-IYM my-f-10 co-sa-1">تاریخ ثبت</th>
                        <th class="my-font-IYM my-f-10 co-sa-1">وضعیت</th>
                        <th class="my-font-IYM my-f-10 co-sa-1"> پیام ها</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datas as $data)
                        <tr>
                            <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$loop->index+1}}</td>
                            <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->title}}</td>
                            <td class="my-font-IYL my-f-10 co-sa-1">{{$data->mobile}}</td>
                            <td class="my-font-IYL my-f-10 co-sa-1">{{dateFaNormal($data->created_at)}}</td>
                            <td>
                                @if (count($data->chats))

                                    {!!($data->status == 'user') ?
                                        '<span class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-6" title="یام کاربر"><i class="bi bi-person"></i></span>' :
                                        '<span class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4" title="پیام کارشناس"><i class="bi bi-person-badge"></i></span>'
                                    !!}

                                @else

                                    <span class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-6" title="بدون پیام"><i class="bi bi-database-fill-x"></i></span>

                                @endif
                            </td>
                            <td>
                                <a href="{{route('support.chat', ['id' => $data->id])}}" class="btn-sa-vl text-decoration-none"><i class="bi bi-envelope"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td></td>
                            <td class="multi-line">
                                <div class="d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-file-earmark-x my-f-18 co-sa-1"></i>
                                    <span dir="rtl" class="my-font-IYM my-f-10 co-sa-1 text-center my-1">داده یافت نشد...!</span>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>



    </div>

    @if (!empty($datas))
        <div class="bg-sa-3 shadow p-2 rounded-2 my-2 d-flex justify-content-center align-items-center">

            {{$datas->links('pagination::simple-bootstrap-5')}}
        </div>
    @endif

    <x-page-alert>
        <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

            <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ساخت بستر پشتیبانی</p>
            <hr>
            <form action="{{route('support.new')}}" method="POST">
                @csrf
                <div class="mb-3 mx-1">
                    <label for="mobile_input" class="label-sa">شماره همراه</label>
                    <input type="text"  value="{{old('mobile')}}" placeholder="*********09" name="mobile" class="input-sa my-f-13-i" id="mobile_input">
                    @error('mobile')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="mb-3 mx-1">
                    <label for="title_input" class="label-sa">موضوع پشتیبانی</label>
                    <input type="text"  value="{{old('title')}}" placeholder="راهنمایی برای خرید...." name="title" class="input-sa my-f-13-i" id="title_input">
                    @error('title')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="d-flex justify-content-end" dir="rtl">
                    <button type="button" class="btn-sa-vvl my-2 btn-lg mx-2" @click="cls_pages"> <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> بستن  </button>
                    <button type="submit" class="btn-sa-vl my-2 btn-lg mx-2"> <i class="bi bi-plus-lg my-f-13-i" style="position: relative;top:2px"></i> ایجاد  </button>
                </div>
            </form>

        </div>
    </x-page-alert>

    <x-show-msg></x-show-msg>

@endsection
