@extends('admin.page')

@section('index')
<div class="d-flex justify-content-between align-items-center">
    <p class="my-font-IYM co-sa-3 my-f-10 p-1 bg-sa-5 rounded-2 shadow">تعداد کل :‌({{$arts->count()}} واقعی)</p>

    <p class="my-f-20 co-sa-1 my-font-IYM" dir="rtl">بستر های  پشتیبانی</p>
</div>

<x-btn-page>

    <span @click="open_new_art" class="w-100 my-1 w-100 p-1 h-100 bg-sa-4 ite-menu-list rounded-1 d-flex justify-content-between  align-items-center">
        <i class="bi bi-plus mx-2 co-sa-1 mx-1 my-f-15"></i>
        <span   class="my-font-IYL my-f-13  co-sa-1 mx-1">مقاله جدید</span>
    </span>
</x-btn-page>

<div>

    <table dir="rtl" class="table table-hover mt-2">
        <thead style="background-color: rgb(165, 165, 165);">
            <tr>
                <th class="my-font-IYM my-f-10 co-sa-1">ردیف</th>
                <th class="my-font-IYM my-f-10 co-sa-1 multi-line">موضوع</th>
                <th class="my-font-IYM my-f-10 co-sa-1">دسته</th>
                <th class="my-font-IYM my-f-10 co-sa-1">وضعیت</th>
                <th class="my-font-IYM my-f-10 co-sa-1">تصویر</th>
                <th class="my-font-IYM my-f-10 co-sa-1">تاریخ ثبت</th>
                <th class="my-font-IYM my-f-10 co-sa-1">عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($arts as $data)
                <tr>
                    <td class="my-font-IYL my-f-11 co-sa-1 p-1 rounded-1 bg-sa-4">{{$loop->index+1}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line">{{$data->title}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{{$data->category->name}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">

                        @if ($data->status)

                            <a href="{{route('admin.articel.edit.status', ['token' => myAdmin()->token, 'id' => $data->id])}}" class="bg-sa-6 text-decoration-none p-1 my-pointer my-hover rounded-1">فعال</a>

                        @else

                            <a href="{{route('admin.articel.edit.status', ['token' => myAdmin()->token, 'id' => $data->id])}}" class="bg-sa-7 text-decoration-none p-1 my-pointer my-hover rounded-1">غیر فعال</a>

                        @endif

                    </td>
                    <td class="my-font-IYL my-f-10 co-sa-1 multi-line"><img src="/storage/{{$data->image}}" alt="{{$data->slug}}" style="width: 150px" loading="lazy"></td>
                    <td class="my-font-IYL my-f-10 co-sa-1">{{dateFaNormal($data->created_at)}}</td>
                    <td class="my-font-IYL my-f-10 co-sa-1">
                        <button class="btn-sa-vl mx-2" @click="open_meta_art('{{$data->id}}', '{{myAdmin()->token}}')"> <i class="bi bi-code-slash"></i> Meta Tag </button>
                        <button class="btn-sa-l mx-2" @click="open_script_art('{{$data->id}}', '{{myAdmin()->token}}')"> <i class="bi bi-code-slash"></i> Script </button>
                        <button class="btn-sa-vl mx-2" @click="open_body_art('{{$data->id}}', '{{myAdmin()->token}}')"> <i class="bi bi-search"></i> Body </button>
                        <button class="btn-sa-vvl mx-2" @click="open_edit_art('{{$data->title}}', '{{$data->category}}', '{{$data->id}}')"> <i class="bi bi-pen"></i> ویرایش </button>
                        <button class="btn-sa-h mx-2" @click="open_delete_art('{{$data->id}}')"> <i class="bi bi-trash3"></i> حذف </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="multi-line">
                        <x-none-data></x-none-data>
                    </td>
                    <td></td>
                    <td></td>
                </tr>
            @endforelse
        </tbody>
    </table>


</div>

<x-page-alert>

    <div class="new-cost-public-page-1 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1" dir="rtl">محتوا مقاله مورد نظر (@{{mode_art}}) </p>
        <hr>

        <div style="max-height: 400px;width: 100%;height: 400px" id="editor_set" class="overflow-y-scroll p-3">
            {{-- @{{value_editor}} --}}
        </div>

        <script src="https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs/loader.js"></script>
        <script>
          require.config({ paths: { 'vs': 'https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs' }});

          // فقط بارگذاری کن، هنوز create نکن
          window.loadMonacoEditor = function(content) {
            require(["vs/editor/editor.main"], function () {
              window.editorInstance = monaco.editor.create(document.getElementById('editor_set'), {
                value: content || '<p>محتوا خالی است</p>',
                language: 'html',
                theme: 'vs-dark',
                fontSize: 10,
                automaticLayout: false
              });
            });
          }

          // تابع برای آپدیت محتوا بعد از ساخته شدن
          window.updateMonacoContent = function (content) {
            if (window.editorInstance) {
              window.editorInstance.setValue(content)
            }
          }
        </script>

        <button type="button" class="btn-sa-vl btn-lg mx-2" @click="edit_art('{{myAdmin()->token}}')">ویرایش <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

    </div>

    <div class="new-cost-public-page-2 page-open bg-white rounded-2 p-2">


        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1"> ویرایش مقاله مورد نظر </p>
        <hr>

        <form :action="'/admin\/'+'{{myAdmin()->token}}'+'/article/edit/all/'+cost_id_art" method="post">
            @csrf
            <div class="ms-1">
                <label class="label-sa" for="select_user_category">
                    دسته مقاله
                </label>
                <select v-model="category_art" class="select-sa" name="category" id="select_user_category" aria-label="Default select example">
                    @forelse (articleCategorys() as $category)
                        <option value="{{$category->id}}">{{$category->name}}</option>
                    @empty
                        <option>خطا در خواندن اطلعات</option>
                    @endforelse
                </select>
            </div>
            <div class="me-1">
                <label for="title_cost_public" class="label-sa">موضوع مقاله</label>
                <input type="text" name="title" v-model="title_art" class="input-sa my-f-13-i" placeholder="تعمیر در اسانسور" id="title_cost_public">
                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>
            <div>
                <button type="submit" class="btn-sa-vl btn-lg mx-2">ویرایش <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
            </div>
        </form>



    </div>

    <div class="new-cost-public-page-3 page-open bg-white rounded-2 p-2">

        <p class="my-font-IYM my-f-13 mb-3 pb-0 text-center co-sa-1"> حذف داده های هزینه</p>
        <hr>
        <div class=" p-1" style="max-height: 350px;">
            <p class="my-font-IYL my-f-12 my-3" dir="rtl" style="color: red"><i class="bi bi-exclamation-diamond mx-1 my-3 my-f-15-i"></i> آیا از حذف این داده اطمینان دارید؟</p>
            <form :action="'/admin\/'+'{{myAdmin()->token}}'+'/article/delete/'+cost_id_delete" method="POST">
                @csrf
                <input type="hidden" name="cost_id" :value="cost_id">

                <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
                <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>

            </form>
        </div>

    </div>

    <div class="new-cost-public-page-4 page-open bg-white rounded-2 p-4">

        <p class="my-font-IYM my-f-13 mb-0 pb-0 text-center co-sa-1">ایجاد مقاله جدید برای نرم افزار</p>
        <p class="my-font-IYL my-f-12 mt-2 pt-0 text-center co-sa-1">مشخصات مقاله</p>
        <hr>


        <form class="upload-form" action="{{route('admin.article.new', ['token' => myAdmin()->token])}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="ms-1">
                <label class="label-sa" for="select_user_category">
                    دسته مقاله
                </label>
                <select value="{{old('category_id')}}" class="select-sa" name="category_id" id="select_user_category" aria-label="Default select example">
                    @forelse (articleCategorys() as $category)
                        <option value="{{$category->id}}">{{$category->name}}</option>
                    @empty
                        <option>خطا در خواندن اطلعات</option>
                    @endforelse
                </select>
            </div>
            <div class="me-1">
                <label for="title_cost_public" class="label-sa">موضوع مقاله</label>
                <input type="text" name="title" value="{{old('title')}}" class="input-sa my-f-13-i" placeholder="تعمیر در اسانسور" id="title_cost_public">
                @error('title')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                @enderror
            </div>



            <div class="p-3 mt-2 rounded-2 ">

                <div>

                    <x-file-input name="img_cost" class="mx-2" title="برای اپلود تصویر مقاله این را کلیک یا درگ کنید"></x-file-input>
                    @error('img_cost')
                    <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                    @enderror
                </div>

            </div>

            <button type="submit" class="btn-sa-vl btn-lg mx-2">  تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
            <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
        </form>

    </div>

</x-page-alert>
@endsection
