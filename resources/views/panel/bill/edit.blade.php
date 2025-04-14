@extends('panel.page')

@section('index')

    <script>
        function separateNum(value, input) {
            /* seprate number input 3 number */
            var nStr = value + '';
            nStr = nStr.replace(/\,/g, "");
            x = nStr.split('.');
            x1 = x[0];
            x2 = x.length > 1 ? '.' + x[1] : '';
            var rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(rgx, '$1' + ',' + '$2');
            }
            if (input !== undefined) {

                input.value = x1 + x2;
            } else {
                return x1 + x2;
            }
        }
    </script>

    <div class="row m-0 p-0">
        <x-title-page title="ویرایش قبض" desc="ویرایش قبض های ساختمان فعلی" icon="bi-pen"></x-title-page>

        <x-base-page>
            <div class="w-100 h-100 bg-sa-3 p-2 rounded-2">
                <form action="{{route('panel.bill.edit', ['id' => $bill->id])}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="price"  class="label-sa">قیمت قبض</label>
                        <input type="text" placeholder="500,000" onkeyup="separateNum(this.value,this);" name="price" value="{{$bill->price}}" class="input-sa my-f-13-i" id="title_bipricell">
                        @error('price')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="code_sharing" class="label-sa"> شناسه قبض</label>
                        <input type="text" name="code_sharing" class="input-sa my-f-13-i" value="{{$bill->code_sharing}}" id="code_sharing">
                        @error('code_sharing')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="code_pay" class="label-sa"> شناسه پرداخت</label>
                        <input type="text" name="code_pay" class="input-sa my-f-13-i" value="{{$bill->code_pay}}" id="code_pay">
                        @error('code_pay')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="title" class="label-sa">موضوع قبض</label>
                        <input type="text" name="title" class="input-sa my-f-13-i" value="{{$bill->title}}" placeholder="قبض آذر 1403" id="title">
                        @error('title')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>


                    <div >
                        <label class="label-sa" for="bill_type_id">
                              نوع قبض
                        </label>
                        <select class="select-sa" name="bill_type_id" id="bill_type_id" aria-label="Default select example">
                            @forelse (BillTypeAll() as $bill_type)
                                <option value="{{$bill_type->id}}"  @if($bill_type->id == $bill->bill_type_id) selected @endif>{{$bill_type->name}}</option>
                            @empty
                                <option>خطا در خواندن اطلعات</option>
                            @endforelse
                        </select>
                        @error('bill_type_id')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                    <div >
                        <label class="label-sa" for="status">
                              وضعیت قبض ({{$bill->status}})
                        </label>
                        <select class="select-sa" name="status" id="status" aria-label="Default select example">
                            <option value="منتظر پرداخت"  @if($bill_type->status == 'منتظر پرداخت') selected @endif>منتظر پرداخت</option>
                            <option value="پرداخت شده"  @if($bill_type->status == 'پرداخت شده') selected @endif>پرداخت شده</option>
                        </select>
                        @error('bill_type_id')
                            <p dir="rtl" class="m-0 p-0 my-f-11 my-font-IYL" style="color: red">{{$message}}</p>
                        @enderror
                    </div>
                    <br>
                    <button type="submit" class="btn-sa-l my-f-11">ویرایش <i class="bi bi-pen my-f-13-i" style="position: relative;top:2px"></i>  </button>
                  </form>
            </div>
        </x-base-page>

</div>

<x-show-msg></x-show-msg>

@endsection
