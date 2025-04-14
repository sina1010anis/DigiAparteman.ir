<div>
    @session ('ok_create_cost')
        <span dir="rtl" @click="cls_msg" class="msg-view-ok msg-view z-10  my-pointer p-2 rounded-2 my-f-11 my-font-IYL" style="color: green">
            <span class="d-flex align-items-center justify-content-start">
                <i class="bi bi-check2-circle my-f-20 mx-2 icon-msg" style="color: green"></i>
                <span class="m-0 p-0">{{session('ok_create_cost')}}</span>
            </span>
        </span>
    @endsession

    @session ('error_page')
        <span dir="rtl" @click="cls_msg" class="msg-view-error msg-view z-10  my-pointer p-2 rounded-2 my-f-11 my-font-IYL" style="color: red">
            <span class="d-flex align-items-center justify-content-start">
                <i class="bi bi-exclamation-triangle my-f-20 mx-2 icon-msg" style="color: red"></i>
                <span class="m-0 p-0">{{session('error_page')}}</span>
            </span>
        </span>
    @endsession


    @if ($errors->any())
        <span dir="rtl" @click="cls_msg" class="msg-view-error msg-view z-10  my-pointer p-2 rounded-2 my-f-11 my-font-IYL" style="color: red">
            <span class="d-flex align-items-center justify-content-start">
                <i class="bi bi-exclamation-triangle my-f-20 mx-2 icon-msg" style="color: red"></i>
                <span class="m-0 p-0">خطای اعتبار سنجی رخ داده است</span>
            </span>
        </span>
    @endif

</div>
