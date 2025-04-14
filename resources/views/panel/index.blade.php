@extends('panel.page')

@section('index')
<div class="my-row">
    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-pie-chart my-f-18-i"></i> <span class="title-box-index-page">نمودار هزینه های عمومی آپارتمان</span></div>
        </div>
        <chart-index-page :colors="{{collect($data_chart_cost['colors'])}}" :labels="{{collect($data_chart_cost['labels'])}}" :datas="{{collect($data_chart_cost['datas'])}}" :title_chart="'هزینه های عمومی ساختمان'"></chart-index-page>
    </div>

    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{route('panel.cost.index')}}" dir="rtl" class="my-font-IYB btn-sa-vl my-f-10 co-sa-3 p-1 text-decoration-none rounded-1 text-end"> <i class="bi bi-box-arrow-in-up-right my-f-13-i" style="position: relative;top:2px"></i></a>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-ear my-f-18-i"></i> <span class="title-box-index-page">اخرین اطلاعیه فرایند ساختمان</span></div>
        </div>

        @forelse ($notifes as $notife)
        <div class="bo-sa-5 p-2 d-flex text-end rounded-2 justify-content-between align-items-center my-3" dir="rtl">
            <span class="my-font-IYM  my-f-10 co-sa-1" >{{$notife->body}}</span>
        </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse

    </div>

    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{route('panel.debt.index')}}" dir="rtl" class="my-font-IYB btn-sa-vl my-f-10 co-sa-3 p-1 text-decoration-none rounded-1 text-end"> <i class="bi bi-box-arrow-in-up-right my-f-13-i" style="position: relative;top:2px"></i></a>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-cash my-f-18-i"></i> <span class="title-box-index-page">پنج نفر اول بدهکار به صورت دستی ساختمان</span></div>
        </div>

        @forelse ($debts as $debt)
        <div class="bo-sa-5 p-2 d-flex text-end rounded-2 justify-content-between align-items-center my-3" dir="rtl">
            <span class="my-font-IYM  my-f-10 co-sa-1" >{{$debt->name}}</span>
            <span dir="rtl" class="my-font-IYM  my-f-10 co-sa-1" ><span class="my-f-9-i"><x-to></x-to> </span>{{number_price($debt->total_debt)}} </span>
        </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse

    </div>
    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{route('panel.cost.index')}}" dir="rtl" class="my-font-IYB btn-sa-vl my-f-10 co-sa-3 p-1 text-decoration-none rounded-1 text-end"> <i class="bi bi-box-arrow-in-up-right my-f-13-i" style="position: relative;top:2px"></i></a>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-list-ol my-f-18-i"></i> <span class="title-box-index-page">اخرین هزینه های عمومی</span></div>
        </div>
        <div class="d-flex flex-column align-content-around">

            @forelse ($latest_cost as $cost)
                <div class="bo-sa-5 p-2 d-flex rounded-2 justify-content-between align-items-center my-2">
                    <span class="my-font-IYL my-f-10 co-sa-1">{{number_price($cost->total_price)}} <span class="my-f-9-i"><x-to></x-to> </span></span>
                    <span class="my-font-IYM my-f-10 co-sa-1">{{$cost->title}}</span>
                </div>
            @empty
                <x-none-data></x-none-data>
            @endforelse


        </div>
    </div>
    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{route('panel.bill.index')}}" dir="rtl" class="my-font-IYB btn-sa-vl my-f-10 co-sa-3 p-1 text-decoration-none rounded-1 text-end"> <i class="bi bi-box-arrow-in-up-right my-f-13-i" style="position: relative;top:2px"></i></a>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-ticket my-f-18-i"></i> <span class="title-box-index-page">تعداد قبوض عمومی ساختمان</span></div>
        </div>

        @forelse ($data_chart_bill['labels'] as $k => $v)
        <div class="bo-sa-5 p-2 d-flex rounded-2 justify-content-between align-items-center my-2">
            <span class="my-font-IYL my-f-10 co-sa-1">{{number_price($data_chart_bill['count'][$k])}} <span class="my-f-9-i">تعداد</span></span>
            <span class="my-font-IYM my-f-10 co-sa-1">{{$v}}</span>
        </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse

    </div>
    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-pie-chart my-f-18-i"></i> <span class="title-box-index-page">نمودار جمع تمام قبض های عمومی ساختمان</span></div>
        </div>
        <chart-index-page :colors="{{collect($data_chart_bill['colors'])}}" :labels="{{collect($data_chart_bill['labels'])}}" :datas="{{collect($data_chart_bill['datas'])}}" :title_chart="' نمودار تمام قبض های عمومی ساختمان '"></chart-index-page>
    </div>
    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{route('panel.warning.public')}}" dir="rtl" class="my-font-IYB btn-sa-vl my-f-10 co-sa-3 p-1 text-decoration-none rounded-1 text-end"> <i class="bi bi-box-arrow-in-up-right my-f-13-i" style="position: relative;top:2px"></i></a>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-info-circle my-f-18-i"></i> <span class="title-box-index-page">اخرین اخطار های ساکنین ساختمان فعلی</span></div>
        </div>

        @forelse ($warnings as $warning)
        <div class="bo-sa-5 p-2 d-flex text-end rounded-2 justify-content-between align-items-center my-3" dir="rtl">
            <span class="my-font-IYM  my-f-10 co-sa-1" >{{$warning->title}}</span>
        </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse

    </div>
    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{route('panel.cost.index')}}" dir="rtl" class="my-font-IYB btn-sa-vl my-f-10 co-sa-3 p-1 text-decoration-none rounded-1 text-end"> <i class="bi bi-box-arrow-in-up-right my-f-13-i" style="position: relative;top:2px"></i></a>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-chat my-f-18-i"></i> <span class="title-box-index-page">اخرین پیام های مدیریت برای همه</span></div>
        </div>
        @forelse ($comment_admin as $comment)
            <div class="bo-sa-5 p-2 d-flex text-end rounded-2 justify-content-between align-items-center my-3" dir="rtl">
                <span class="my-font-IYM  my-f-10 co-sa-1" >{{$comment->title}}</span>
            </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse

    </div>
    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{route('panel.rule.index')}}" dir="rtl" class="my-font-IYB btn-sa-vl my-f-10 co-sa-3 p-1 text-decoration-none rounded-1 text-end"> <i class="bi bi-box-arrow-in-up-right my-f-13-i" style="position: relative;top:2px"></i></a>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-file-earmark-ruled my-f-18-i"></i> <span class="title-box-index-page">قوانین عمومی ساختمان</span></div>
        </div>

        @forelse ($rules as $rule)
        <div class="bo-sa-5 p-2 rounded-2  my-2 text-end">

            <span class="my-font-IYM  my-f-10 co-sa-1">{{$rule->title}}</span>
        </div>
        @empty
            <x-none-data></x-none-data>
        @endforelse

    </div>
    <div class="my-column bg-sa-3 bo-sa-4 shadow p-2 w-auto m-1 rounded-2">
        <div>
            <div dir="rtl" class="my-font-IYB my-f-10 co-sa-1 p-1 rounded-1 text-end"><i class="bi bi-bar-chart-line my-f-18-i"></i> <span class="title-box-index-page">نمودار بدهی های عمومی و خصوصی ساختمان</span></div>
        </div>

        <chart-line :colors="{{collect($dedt['id'])}}" :labels="{{collect($dedt['name'])}}" :datas="{{collect($dedt['price'])}}" :title_chart="'هزینه های عمومی ساختمان'"></chart-line>
    </div>

</div>
@endsection
