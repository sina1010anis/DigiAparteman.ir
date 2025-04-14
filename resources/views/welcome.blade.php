<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فرم آپلود فایل</title>
</head>
<body>
    <form id="uploadForm" action="{{route('test')}}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="file" id="fileInput" name="file" required>
        <button type="submit">آپلود فایل</button>
    </form>

    <div id="progressContainer" style="display: none;">
        <progress id="uploadProgress" value="0" max="100"></progress>
        <span id="progressText">0%</span>
    </div>

    <script>
        const fileInput = document.getElementById('fileInput');
        const progressContainer = document.getElementById('progressContainer');
        const uploadProgress = document.getElementById('uploadProgress');
        const progressText = document.getElementById('progressText');

        fileInput.addEventListener('change', function() {
            progressContainer.style.display = 'block';
            uploadProgress.value = 0;
            progressText.innerText = '0%';
        });

        document.getElementById('uploadForm').addEventListener('submit', function(event) {
            event.preventDefault(); // جلوگیری از ارسال سنتی فرم

            // شبیه‌سازی پیشرفت آپلود
            let progress = 0;
            const interval = setInterval(() => {
                progress += 10;
                uploadProgress.value = progress;
                progressText.innerText = `${progress}%`;

                if (progress >= 100) {
                    clearInterval(interval);
                    progressText.innerText = 'آپلود کامل شد!';
                    setTimeout(() => {
                        // ارسال واقعی فرم پس از اتمام شبیه‌سازی
                        event.target.submit();
                    }, 1000); // تأخیر ۱ ثانیه قبل از ارسال فرم
                }
            }, 300);
        });
    </script>
</body>
</html>
