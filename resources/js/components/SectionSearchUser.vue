<template>
    <hr>
    <div class="mb-3 mt-2 mx-1">
        <input type="text" v-model="input_search" @keyup="search_zun" class="input-sa my-f-13-i" placeholder="موضوع هزینه خود را بنویسید...">
    </div>
    <form :action="'/panel/costs/admin/edit/by/user/' + id_user" method="post">
        <!-- Hidden inputs برای ذخیره وضعیت تمام انتخاب‌ها -->
        <div v-for="(item, index) in data_edit_user_by" :key="index">
            <input type="hidden" :name="'id_cost[]'" :value="item.id" v-if="allSelectedItems[item.id]">
        </div>

        <div class="overflow-y-scroll p-2" style="height: 200px;max-height: 200px">
            <div v-for="(item, index) in temp_zuns" :key="index">
                <div class="p-1 rounded-2 bo-sa-1 shadow my-2 d-flex justify-content-between align-items-center">
                    <span class="px-1 rounded-1 mx-1 my-pointer d-flex align-items-center p-2">
                        <input class="mx-1 rounded-1 bg-sa-4 check-sa check-select"
                               :name="'id_cost[]'"
                               :value="item.id"
                               type="checkbox"
                               :id="'id_checkbox_user_by' + index"
                               v-model="selectedItems[item.id]">
                        <label class="label-sa my-f-11 p-0 m-0 co-sa-1 my-font-IYM" :for="'id_checkbox_user_by' + index">
                            انتخاب
                        </label>
                    </span>
                    <span class="my-font-IYL co-sa-1 my-f-11">{{ item.title }}</span>
                </div>
            </div>

        </div>
        <div class="my-3">
            <div class="form-check">
                <input class="form-check-input bg-sa-1" type="radio" v-model="price_cost" name="pass" id="cut_cost_33" value="yes" checked>
                <label class="label-sa-b" for="cut_cost_33">
                    تایید کردن هزینه های انتخابی
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input bg-sa-1" type="radio" v-model="price_cost" name="pass" id="cut_cost_44" value="no">
                <label class="label-sa-b" for="cut_cost_44">
                    عدم تایید کردن هزینه های انتخابی
                </label>
            </div>
        </div>
        <button type="submit" class="btn-sa-vl btn-lg mx-2"> تایید <i class="bi bi-download my-f-13-i" style="position: relative;top:2px"></i> </button>
        <button type="button" class="btn-sa-vvl btn-lg mx-2" @click="cls_pages">بستن <i class="bi bi-x-lg my-f-13-i" style="position: relative;top:2px"></i> </button>
    </form>
</template>

<script>
export default {
    name: 'SectionSearchUser',
    data() {
        return {
            numberVersion: 3,
            input_search: '',
            temp_zuns: '',
            data_bill: [],
            id_comment: [],
            data_zun: '',
            selectedItems: {}, // برای نگهداری وضعیت checkbox‌ها
            allSelectedItems: {} // برای نگهداری تمام انتخاب‌های کاربر
        };
    },
    methods: {
        cls_pages()
        {

            this.$root.cls_pages()

        },
        search_zun() {
            this.temp_zuns = this.data_edit_user_by;

            if (this.input_search) {
                const results = this.temp_zuns.filter(item => item.title.includes(this.input_search));
                this.temp_zuns = results;
            }

            // حفظ وضعیت checkbox‌ها
            this.temp_zuns.forEach(item => {
                if (this.allSelectedItems[item.id] === undefined) {
                    this.allSelectedItems[item.id] = false;
                }
            });
        },
        open_page_show_zun_v(id) {
            $('.new-cost-public-page-10').fadeOut();
            this.$root.open_page_show_zun(id);
        }
    },
    props: {
        data_edit_user_by: Array, // تغییر نوع به Array
        id_user: Number
    },
    created() {
        this.temp_zuns = this.data_edit_user_by;

        // مقداردهی اولیه selectedItems و allSelectedItems
        this.temp_zuns.forEach(item => {
            this.selectedItems[item.id] = false;
            this.allSelectedItems[item.id] = false;
        });
    },
    watch: {
        selectedItems: {
            handler(newVal) {
                // به‌روزرسانی allSelectedItems با تغییرات selectedItems
                for (const id in newVal) {
                    this.allSelectedItems[id] = newVal[id];
                }
            },
            deep: true
        }
    }
};
</script>
