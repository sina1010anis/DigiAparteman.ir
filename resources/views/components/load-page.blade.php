<style>
    #page_load {
        position: fixed;
        width: 100%;
        height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background-color: white;
        z-index: 99999;
        opacity: 1;
        transition: opacity 1s ease-out;
    }

    .fade-out {
        opacity: 0;
        pointer-events: none;
    }

    .loader {
        display: block;
        --height-of-loader: 4px;
        --loader-color: #E38E49;
        width: 80%;
        max-width: 250px;
        height: var(--height-of-loader);
        border-radius: 30px;
        background-color: rgba(0,0,0,0.2);
        position: relative;
    }

    .loader::before {
        content: "";
        position: absolute;
        background: var(--loader-color);
        top: 0;
        left: 0;
        width: 0%;
        height: 100%;
        border-radius: 30px;
        animation: moving 1s ease-in-out infinite;
    }

    .version_load_page{

        font-size: 10px;
        background-color: #ffe7d4;
        border-radius: 20px;
        color: #0A3981; padding: 3px 6px;
        margin-top: 10px;

    }

    @keyframes moving {
        50% {
            width: 100%;
        }
        100% {
            width: 0;
            right: 0;
            left: unset;
        }
    }
</style>

<script>
    document.write(`
        <div id="page_load">
            <img src="/lct.png" style="margin-bottom: 25px; max-width: 175px; width: 70%;" alt="logo">
            <div class="loader"></div>
            <span class="version_load_page">{{env('APP_VERSION')}}</span>
        </div>
    `);

    document.documentElement.style.overflow = "hidden";

    window.addEventListener("load", function () {
        let loader = document.getElementById("page_load");

        loader.classList.add("fade-out");

        setTimeout(() => {
            loader.style.display = "none";
            document.documentElement.style.overflow = "";
        }, 250);
    });
</script>
