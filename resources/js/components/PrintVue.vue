<template>
    <div class="d-inline-block">
      <div ref="printableArea" class="printable-content p-2" style="max-width: 100%;">
        <div class="p-2 rounded-1">
          <div dir="rtl" class="d-flex justify-content-between align-items-center">
            <div>
              <img style="width: 70px" src="/public/lc.png" alt="log">
            </div>
            <div>
              <p class="my-f-16 my-font-IYB bold text-center">دیجیتال آپارتمان، برای همه نیازهای شما</p>
              <p class="my-f-14 my-font-IYM bold text-center">{{ title }}</p>
            </div>
            <div>
              <p dir="rtl" class="my-f-12 my-font-IYB bold text-center">تاریخ: <slot name="date"></slot></p>
              <p dir="rtl" class="my-f-12 my-font-IYB bold text-center">ساعت: <slot name="time"></slot></p>
            </div>
          </div>
          <hr>
          <div dir="rtl">
            <slot name="body"></slot>
          </div>
        </div>
      </div>

      <button dir="rtl" @click="handlePrintWithLoading" class="btn-sa-vvl" :disabled="isPrinting">
        <span v-if="isPrinting" class="loading-spinner"></span>
        <i class="bi bi-file-earmark-pdf my-f-13"></i> {{ (this.btn) ? this.btn : 'چاپ گزارش' }}
      </button>
    </div>
  </template>

  <script>
  import { ref } from 'vue';
  import { useVueToPrint } from 'vue-to-print';

  export default {
    props: {
      title: Object,
      btn: String
    },
    setup() {
      const printableArea = ref(null);
      const isPrinting = ref(false);

      const { handlePrint } = useVueToPrint({
        content: () => printableArea.value,
        onAfterPrint: () => {
          isPrinting.value = false; // وقتی چاپ تمام شد، لودینگ حذف شود
        },
      });

      const handlePrintWithLoading = () => {
        isPrinting.value = true;
        setTimeout(() => {
          handlePrint(); // اجرای پرینت بعد از تاخیر کوتاه
        }, 500);
      };

      return {
        printableArea,
        isPrinting,
        handlePrintWithLoading,
      };
    },
  };
  </script>

  <style>
  /* لودینگ اسپینر */
  .loading-spinner {
    width: 14px;
    height: 14px;
    border: 2px solid transparent;
    border-top: 2px solid #0A3981;
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
    animation: spin 0.8s linear infinite;
  }

  /* انیمیشن چرخش */
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  /* مخفی کردن محتوا در حالت عادی */
  .printable-content {
    display: none;
  }

  /* نمایش فقط هنگام پرینت */
  @media print {
    .printable-content {
      display: block;
    }

    /* مخفی کردن سایر محتویات صفحه هنگام پرینت */
    body * {
      visibility: hidden;
    }

    .printable-content, .printable-content * {
      visibility: visible;
    }
  }
  </style>
