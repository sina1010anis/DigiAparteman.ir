<div class="d-flex " style="scale: 0.9">
    <div>
        <input type="hidden" name="{{$name}}_uploaded_name" value="">
    </div>
    <div style="width: 100%">
        <label for="{{$name}}" class="labelFile d-flex my-1" style="width: 100%;height: 80px">
            <span class="co-sa-1">
                <i class="bi bi-cloud-upload"></i>            </span>
            <p class="my-font-IYL co-sa-1 my-f-10 m-0 p-0">{{$title}}</p>
        </label>
        <input class="input" name="{{$name}}" id="{{$name}}" v-on:change="uploadFile" type="file" />
    </div>
    <div class="d-flex justify-content-center align-items-center">
        <div class="progress-container" style="display: none; position: relative; width: 50px; height: 50px;">
            <svg width="50" height="50">
                <circle cx="25" cy="25" r="20" stroke="#e0e0e0" stroke-width="4" fill="none"/>
                <circle class="progress-circle" cx="25" cy="25" r="20" stroke="#E38E49" stroke-width="4" fill="none" stroke-dasharray="0 100" stroke-linecap="round" transform="rotate(-90 25 25)"/>
            </svg>
            <span class="progress-text" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 10px; font-weight: bold;">
                0%
            </span>
        </div>
    </div>
</div>
