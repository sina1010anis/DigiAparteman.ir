
    <style>
        .item {
            margin: 10px;
            padding: 10px;
            border: 1px solid #aaa;
            display: inline-block;
            border-radius: 8px;
            text-align: center;
            width: 150px;
        }
        .item:hover {
            background-color: #f0f0f0;
        }
        .icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 5px;
        }
        .filename {
            word-wrap: break-word;
            font-size: 12px;
        }
        a {
            text-decoration: none;
            color: black;
        }
    </style>





@extends('admin.page')

@section('index')

<div class="d-flex justify-content-between align-items-center">
    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">مدیریت فایل ها</p>
</div>

<x-btn-page>

    <span @click="open_new_crm" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
        <i class="bi bi-plus mx-2 co-sa-1 mx-1 my-f-15"></i>
        <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">مشتری جدید</span>
    </span>
</x-btn-page>
<div>
    @if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="{{ url('/admin/'.myAdmin()->token.'/files/upload/' . ($currentPath ?? '')) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>📤 آپلود فایل جدید:</label><br>
    <input type="file" name="file" required>
    <button type="submit">آپلود</button>
</form>

<hr>
    <h1>📁 مرور فایل‌ها @if ($currentPath) در "{{ $currentPath }}" @endif</h1>

@if($currentPath)
        <a href="{{ url('/files/' . dirname($currentPath)) }}">⬅️ بازگشت</a>
    @endif

    <h2>📁 پوشه‌ها</h2>
    @forelse ($folders as $folder)
        @php
            $folderName = basename($folder);
        @endphp
        <div class="item">
            <a href="{{ url('/admin/'.myAdmin()->token.'/files/' . $folder) }}">
                <img src="{{ asset('icons/folder.gif') }}" class="icon" alt="Folder">
                <div class="filename">{{ $folderName }}</div>
            </a>
        </div>
    @empty
        <p>پوشه‌ای نیست</p>
    @endforelse

    <h2>📄 فایل‌ها</h2>
    @forelse ($files as $file)
        @php
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $iconPath = match (strtolower($extension)) {
                'jpg', 'jpeg', 'png', 'gif' => asset('icons/image.gif'), // preview image
                'pdf' => asset('icons/pdf.png'),
                'doc', 'docx' => asset('icons/doc.gif'),
                'xls', 'xlsx' => asset('icons/xls.png'),
                'zip', 'rar' => asset('icons/zip.png'),
                'txt' => asset('icons/txt.png'),
                default => asset('icons/file.gif'),
            };
        @endphp
        <div class="item">
            <a href="{{ $file['url'] }}" target="_blank">
                <img src="{{ $iconPath }}" class="icon" alt="File">
                <div class="filename">{{ $file['name'] }} <br> ({{ strtoupper($extension) }})</div>
            </a>
        </div>
    @empty
        <p>فایلی نیست</p>
    @endforelse


</div>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1">ثبت مشتری بلقوه جدید</p>
        <hr>


        <form  action="{{route('admin.new.crm', ['token' => myAdmin()->token])}}" method="POST">
            @csrf
            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="me-1">
                    <label for="title_cost_public" class="label-sa">نام مشتری </label>
                    <input type="text" name="name" value="{{old('name')}}"  class="input-sa my-f-13-i" placeholder=" آقای حمیدی " id="title_cost_public">
                    @error('name')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="mobile_cost_public" class="label-sa">شماره همراه مشتری</label>
                    <input type="text" name="mobile" value="{{old('mobile')}}"  class="input-sa my-f-13-i" placeholder="091500000 " id="mobile_cost_public">
                    @error('mobile')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


            </div>
            <div dir="rtl" class="d-flex justify-content-between align-items-center">
                <div class="me-1">
                    <label for="age_cost_public" class="label-sa">سن مشتری </label>
                    <input type="text" name="age" value="{{old('age')}}"  class="input-sa my-f-13-i" placeholder=" 35 " id="age_cost_public">
                    @error('age')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>
                <div class="me-1">
                    <label for="size_cost_public" class="label-sa">تعداد واحد</label>
                    <input type="text" name="home_size" value="{{old('home_size')}}"  class="input-sa my-f-13-i" placeholder="50 " id="size_cost_public">
                    @error('home_size')
                        <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>


            </div>
            <div class="mb-0">
                <label for="problem_cost_public" class="label-sa">توضیحات مشکل</label>
                <input v-model="cost_request_desc" type="body" name="problem" class="input-sa my-f-13-i" placeholder="مشکلات در عدم پرداخت ساکنین" id="problem_cost_public">
                @error('problem')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div class="mb-0">
                <label for="address_cost_public" class="label-sa">ادرس مجتمع</label>
                <input type="body" name="address" class="input-sa my-f-13-i" placeholder="   مشهد" id="address_cost_public">
                @error('address')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                    <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>


    </div>

</x-page-alert>

@endsection
