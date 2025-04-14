@extends('panel.page')

@section('index')
<x-base>
        <x-title-page title="مدیریت منوها" desc="با استفاده از این بخش  منو ها را فعال یا غیر فعال کرد" icon="bi-menu-app"></x-title-page>

        <x-base-page-one>

            <table dir="rtl" class="table table-hover mt-2">
            <thead style="background-color: rgb(165, 165, 165)">
                <tr >
                <th class="my-font-IYL my-f-12 co-sa-1" scope="col">ردیف</th>
                <th class="my-font-IYL my-f-12 co-sa-1">نام</th>
                <th class="my-font-IYL my-f-12 co-sa-1">وضعیت</th>
                <th class="my-font-IYL my-f-12 co-sa-1">تغییر وضعیت</th>
                </tr>
            </thead>
            <tbody>
                @if (myWorld()->menu_hidden )

                    @forelse ($menus as $menu)
                    <tr>
                        <th class="my-f-10 my-font-IYL co-sa-1 tet-center" scope="row">{{$loop->index+1}}</th>
                        <td class="my-f-10 my-font-IYL co-sa-1 tet-center "><span class=" ">{{$menu->name}}</span></td>
                        @if (in_array($menu->id, getJsonDB(myWorld()->menu_hidden)))
                            <td class="my-font-IYL my-f-11 co-sa-1 tet-center">
                                @if ($menu->id == 21)
                                    @if (myWorld()->gurd_hidden)
                                    <span class="my-f-7 my-font-IYM co-sa-1 bg-sa-4 p-1 m-1 rounded-1">عمومی</span>
                                    @else
                                    <span class="my-f-7 my-font-IYM co-sa-1 bg-sa-4 p-1 m-1 rounded-1">خصوصی</span>
                                    @endif
                                @endif
                                <span class="my-f-7 my-font-IYM co-sa-1 bg-sa-6 p-1 m-1 rounded-1">غیر فعال</span>
                            </td>
                        @else
                            <td class="my-font-IYL my-f-11 co-sa-1 tet-center">
                                @if ($menu->id == 21)
                                    @if (myWorld()->gurd_hidden)

                                    <span class="my-f-7 my-font-IYM co-sa-1 bg-sa-4 p-1 m-1 rounded-1">عمومی</span>
                                    @else
                                    <span class="my-f-7 my-font-IYM co-sa-1 bg-sa-4 p-1 m-1 rounded-1">خصوصی</span>
                                    @endif

                                @endif
                                <span class="my-f-7 my-font-IYM co-sa-1 m-1 bg-sa-7 p-1 rounded-1">فعال</span>

                            </td>
                        @endif
                            <td class="my-f-10 my-font-IYL co-sa-2 tet-center d-flex flex-wrap">
                                <a href="{{route('panel.admin.menu.edit', ['id' => $menu->id])}}" class="btn-sa-h m-1 text-decoration-none"><i class="bi bi-arrow-counterclockwise"></i> تغییر وضعیت </a>
                                @if ($menu->id == 21)

                                    <a href="{{route('panel.admin.gurd.edit')}}" class="btn-sa-vl m-1 text-decoration-none"><i class="bi bi-eye"></i> تغییر نمایش </a>

                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td></td>
                            <td></td>
                            <td>
                                <x-none-data></x-none-data>
                            </td>
                            <td></td>
                        </tr>
                    @endforelse

                @else
                    @forelse ($menus as $menu)
                        <tr>
                            <th class="my-f-10 my-font-IYL co-sa-1 tet-center" scope="row">{{$loop->index+1}}</th>
                            <td class="my-f-10 my-font-IYL co-sa-1 tet-center "><span class="bg-sa-6 p-1 rounded-1 bo-sa-5">{{$menu->name}}</span></td>
                            <td class="my-font-IYL my-f-11 co-sa-1 tet-center"><span class="my-f-7 my-font-IYM co-sa-1 bg-sa-7 p-1 rounded-1">فعال</span></td>
                            <td class="my-f-10 my-font-IYL co-sa-2 tet-center d-flex flex-wrap">
                                <a href="{{route('panel.admin.menu.edit', ['id' => $menu->id])}}" class="btn-sa-h text-decoration-none"><i class="bi bi-arrow-counterclockwise"></i> تغییر وضعیت </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td></td>
                            <td></td>
                            <td>
                                <x-none-data></x-none-data>
                            </td>
                            <td></td>
                        </tr>
                    @endforelse
                @endif
            </tbody>


            </table>
        </x-base-page-one>

</x-base>
<x-show-msg></x-show-msg>

@endsection
