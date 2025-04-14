<div class="d-flex justify-content-center align-items-center">

    <div id="{{$prosId}}" class="progressContainer" style="display: none; position: relative; ">
        <svg width="50" height="50">
            <circle cx="25" cy="25" r="20" stroke="#e0e0e0" stroke-width="8" fill="none"/>
            <circle id="{{$lineId}}" cx="25" cy="25" r="20" stroke="#E38E49" stroke-width="4" fill="none"
            stroke-dasharray="0 100" stroke-linecap="round" transform="rotate(-90 25 25)"/>
        </svg>
        <span id="{{$textId}}" class="progressText" class="my-font-IYB my-f-12 co-sa-1" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 10px; font-weight: bold;">
            0%
        </span>
    </div>

</div>
