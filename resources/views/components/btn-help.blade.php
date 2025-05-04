<a href="{{route('support.index')}}" style="position: fixed;bottom:20px; right:20px;width: 50px;height: 50px;z-index: 10;" class="bg-sa-5 rounded-full d-flex justify-content-center align-items-center shadow my-pointer">
    <i class="bi bi-headset co-sa-3" style="font-size: 25px"></i>
</a>
<a   @click="open_chat_ai" style="position: fixed;bottom:73px; right:15px;width: 35px;height: 35px;z-index: 10;" class="bg-sa-1 rounded-full d-flex justify-content-center align-items-center shadow my-pointer">
    <i class="bi bi-robot co-sa-3" style="font-size: 21px"></i>
</a>
<div style="display: block" class="ai-message bo-sa-1-i bg-sa-3" id="new_msg_ai">
    <div class="m-0 p-0" dir="rtl">
        <i class="bi bi-x my-pointer " style="color: red" @click="cls_msg_ai"></i>
    </div>
    <p dir="rtl" class="my-font-IYM my-f-11 co-sa-1 n-s">سلام! من هوش مصنوعی دیجیتال آپارتمان هستم. چطور می‌تونم کمکتون کنم؟</p>
</div>

<div class="page-chat-ai bg-sa-3 rounded-4 shadow" style="display: none">
    <i class="bi bi-x my-pointer btn-cls-chat-ai" @click="cls_chat_ai"></i>
    <div class="bg-sa-3 title-msg-ai p-2">

        <div class="w-100 h-100 bg-sa-1 p-2 rounded-2 -me-2 d-flex justify-content-between align-items-center">
            <span dir="rtl" class="my-f-12 co-sa-3 my-font-IYM">
                به هوش مصنوعی دیجیتال آپارتمان خوش آمدید.
            </span>
            <i class="bi bi-robot co-sa-3" style="font-size: 30px"></i>




        </div>

    </div>
    <div class="chat-msg-ai overflow-y-scroll p-2">

        <div class="d-flex justify-content-start">
            <div class="msg-ai my-2 bg-sa-4 bo-sa-1 p-2 rounded-2">
                <p dir="rtl" class="my-f-10 co-sa-1 my-font-IYM text-js text-ju">
                    سلام من ربات هوش مصنوعی نرم افزار مدیریت ساختمان دیجیتال آپارتمان هستم، چطور میتونم کمکتون کنم؟
                </p>
            </div>
        </div>


    </div>
    <div class=" p-2 send-msg-ai d-flex justify-content-between align-items-center" v-if="status_ai">
        <span class="mx-1" ><i @click="send_new_chat_ai" class="bi bi-send co-sa-1 my-f-20 w-100 my-pointer"></i></span>
        <span class="flex-grow-1 mx-1">
            <input type="text" class="input-sa" v-model="msg_ai" placeholder="هر سوالی راجب نرم افزار دیجیتال آپارتمان دارید بپرسید...">
        </span>

    </div>

    <div class=" p-2 send-msg-ai " v-else>
        <div class="typing-indicator d-flex justify-content-center align-items-center">
            <div class="dots">
              <div class="dot"></div>
              <div class="dot"></div>
              <div class="dot"></div>
            </div>
            <div class="my-f-10 co-sa-1 my-font-IYL">

                در حال پاسخ هوش مصنوعی (لطفا صفحه را مجدد بارگذاری نکنید)
            </div>
        </div>
    </div>
</div>
