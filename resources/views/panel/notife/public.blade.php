@extends('panel.page')

@section('index')

<x-base>

    <x-title-page url="https://digiaparteman.ir/help/%D8%A8%D8%AE%D8%B4-%D8%A7%D8%B7%D9%84%D8%A7%D8%B9%DB%8C%D9%87-%D9%81%D8%B1%D8%A7%DB%8C%D8%AF-%D9%87%D8%A7-%D9%88-%D8%A7%D8%B7%D9%84%D8%A7%D8%B9%DB%8C%D9%87-%D8%B9%D9%85%D9%88%D9%85%DB%8C" title="اطلاعیه فرایند ها" desc="اطلاعیه های فرایند های اجرا شده نرم افزار" icon="bi-code-slash"></x-title-page>

    <x-base-page-one>
        <table dir="rtl" class="table table-hover mt-2">
            <thead style="background-color: rgb(165, 165, 165)">
              <tr >
                <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                <th class="my-font-IYL my-f-12 co-sa-1"> سمت </th>
                <th class="my-font-IYL my-f-12 co-sa-1"> توضیحات</th>
                <th class="my-font-IYL my-f-12 co-sa-1">نوع</th>
                <th class="my-font-IYL my-f-12 co-sa-1">کاربر</th>
                <th class="my-font-IYL my-f-12 co-sa-1">تاریخ ثبت</th>
              </tr>
            </thead>
            <tbody>
                @forelse ($notifes as $notife)

                    <tr class="p-2">
                        <th class="p-3 my-f-10 my-font-IYL co-sa-2" scope="row">{{$loop->index+1}}</th>
                        <td class="p-3 my-f-9 my-font-IYL co-sa-2"><span class=" co-sa-1 bg-sa-4 rounded-1 bo-sa-1 px-2 py-1">{{$notife->from}}</span></td>
                        <td class="p-3 my-f-10 my-font-IYL co-sa-2 text-end" dir="rtl" style="overflow-wrap: break-word;max-width: 300px">{{$notife->body}}</td>
                        <td class="p-3 my-f-9 my-font-IYL co-sa-2"><span class=" co-sa-1 bg-sa-7 rounded-1 bo-sa-1 px-2 py-1">{{$notife->model}}</span></td>
                        @if ($notife->is_role == null)
                            <td class="p-3 my-f-9 my-font-IYM"><span class=" co-sa-1 bg-sa-6 rounded-1 bo-sa-1 px-2 py-1">همه</span></td>
                        @else
                            <td class="p-3 my-f-9 my-font-IYM"><span class=" co-sa-1 bg-sa-6 rounded-1 bo-sa-1 px-2 py-1">{{findUser($notife->is_role)->name}}</span></td>
                        @endif
                        <td class="p-3 my-f-10 my-font-IYL co-sa-2">{{jdate($notife->created_at)->format('%d، %B  %Y')}}</td>
                    </tr>
                @empty
                    <tr>
                        <th>

                        </th>
                        <td></td>
                        <td>
                            <x-none-data></x-none-data>

                        </td>
                        <td></td>
                        <td></td>
                        <td></td>

                    </tr>
                @endforelse
            </tbody>

            </table>
    </x-base-page-one>

</x-base>

@endsection
