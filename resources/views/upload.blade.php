<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل صوت - تعرف على القارئ</title>
    <!-- Bootstrap RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F5D76E;
            --gold-dark: #996515;
            --gold-gradient: linear-gradient(145deg, #FFD700, #B8860B);
            --dark: #121212;
            --darker: #0a0a0a;
            --light-text: #f8f9fa;
        }
        
        body {
            background-color: var(--dark);
            color: var(--light-text);
            min-height: 100vh;
            overflow-x: hidden;
            font-family: 'Tajawal', sans-serif;
        }
        
        /* Background shapes */
        .shapes {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
            overflow: hidden;
        }
        
        .shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
        }
        
        .shape-1 {
            background: var(--gold);
            width: 600px;
            height: 600px;
            top: -300px;
            right: -200px;
            opacity: 0.2;
        }
        
        .shape-2 {
            background: var(--gold-dark);
            width: 500px;
            height: 500px;
            bottom: -250px;
            left: -100px;
            opacity: 0.15;
        }
        
        .shape-3 {
            background: var(--gold-light);
            width: 300px;
            height: 300px;
            top: 40%;
            right: 30%;
            opacity: 0.1;
        }
        
        .card {
            background-color: rgba(18, 18, 18, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(218, 165, 32, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            position: relative;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gold-gradient);
        }
        
        .logo {
            font-size: 2.2rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            display: inline-block;
        }
        
        .logo-icon {
            font-size: 2.8rem;
            display: block;
            margin-bottom: 5px;
            color: var(--gold);
        }
        
        /* Recording button styles */
        .record-container {
            position: relative;
            width: 160px;
            height: 160px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .record-btn {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            font-size: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
            border: none;
        }
        
        .record-btn:hover {
            transform: scale(1.1);
        }
        
        .record-btn:focus {
            box-shadow: none;
        }
        
        .btn-record {
            background: var(--gold-gradient);
            color: var(--dark);
        }
        
        .btn-stop {
            background: linear-gradient(145deg, #dc3545, #b02a37);
            color: white;
        }
        
        /* Circular rings animation */
        .ring {
            position: absolute;
            border-radius: 50%;
            border: 2px solid rgba(218, 165, 32, 0.2);
            animation: none;
            opacity: 0;
        }
        
        .ring-1 {
            width: 90px;
            height: 90px;
        }
        
        .ring-2 {
            width: 120px;
            height: 120px;
        }
        
        .ring-3 {
            width: 150px;
            height: 150px;
        }
        
        .recording .ring {
            animation: pulse-ring 2s infinite;
            border-color: rgba(218, 165, 32, 0.5);
            opacity: 1;
        }
        
        .ring-1.recording {
            animation-delay: 0s;
        }
        
        .ring-2.recording {
            animation-delay: 0.5s;
        }
        
        .ring-3.recording {
            animation-delay: 1s;
        }
        
        @keyframes pulse-ring {
            0% {
                transform: scale(0.8);
                opacity: 0.8;
            }
            50% {
                opacity: 0.4;
            }
            100% {
                transform: scale(1.2);
                opacity: 0;
            }
        }
        
        /* Wave animation */
        .wave-container {
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 15px 0;
        }
        
        .wave-bars {
            display: flex;
            align-items: center;
            height: 50px;
        }
        
        .wave-bar {
            background: linear-gradient(to top, var(--gold-dark), var(--gold-light));
            width: 5px;
            height: 5px;
            margin: 0 2px;
            border-radius: 3px;
            transition: height 0.2s ease;
        }
        
        .recording .wave-bar {
            animation: wave 0.5s infinite ease-in-out alternate;
        }
        
        .wave-bar:nth-child(1) { animation-delay: 0.0s; }
        .wave-bar:nth-child(2) { animation-delay: 0.1s; }
        .wave-bar:nth-child(3) { animation-delay: 0.2s; }
        .wave-bar:nth-child(4) { animation-delay: 0.3s; }
        .wave-bar:nth-child(5) { animation-delay: 0.4s; }
        .wave-bar:nth-child(6) { animation-delay: 0.5s; }
        .wave-bar:nth-child(7) { animation-delay: 0.4s; }
        .wave-bar:nth-child(8) { animation-delay: 0.3s; }
        .wave-bar:nth-child(9) { animation-delay: 0.2s; }
        .wave-bar:nth-child(10) { animation-delay: 0.1s; }
        .wave-bar:nth-child(11) { animation-delay: 0.0s; }
        
        @keyframes wave {
            0% { height: 5px; }
            100% { height: 40px; }
        }
        
        /* Status styles */
        .status-container {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            padding: 10px;
            margin-top: 15px;
            border-left: 4px solid var(--gold);
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .status-recording {
            border-left-color: #dc3545;
        }
        
        .status-success {
            border-left-color: #198754;
        }
        
        .status-error {
            border-left-color: #dc3545;
        }
        
        /* Timer */
        .timer {
            font-size: 1.3rem;
            font-weight: bold;
            margin-top: 8px;
            color: var(--gold);
            font-family: monospace;
        }
        
        /* Upload button */
        .upload-container {
            margin-top: 20px;
            position: relative;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(218, 165, 32, 0.3);
            margin: 0 10px;
        }
        
        .btn-upload {
            background: rgba(218, 165, 32, 0.1);
            border: 1px dashed var(--gold);
            color: var(--gold);
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-upload:hover {
            background: rgba(218, 165, 32, 0.2);
            color: var(--gold-light);
        }
        
        .btn-upload input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        
        .upload-icon {
            font-size: 1.3rem;
            margin-bottom: 8px;
        }
        
        .file-info {
            margin-top: 8px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
        }
        
        /* Glassmorphism for buttons */
        .btn-glass {
            background: rgba(218, 165, 32, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(218, 165, 32, 0.2);
            color: var(--gold);
            border-radius: 12px;
            padding: 8px 16px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .btn-glass:hover {
            background: rgba(218, 165, 32, 0.2);
            color: var(--gold-light);
        }
        
        /* Footer */
        .footer {
            margin-top: 20px;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.5);
        }
        
        /* Responsive adjustments */
        @media (max-width: 576px) {
            .card {
                margin: 0 10px;
            }
            
            h2 {
                font-size: 1.3rem;
            }
            
            .record-container {
                width: 140px;
                height: 140px;
            }
            
            .ring-1 {
                width: 80px;
                height: 80px;
            }
            
            .ring-2 {
                width: 100px;
                height: 100px;
            }
            
            .ring-3 {
                width: 120px;
                height: 120px;
            }
        }
       .result-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 1rem;
    color: var(--gold-light);
    font-size: 1.1rem;
    backdrop-filter: blur(5px);
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.1);
}

/* تغييرات خاصة للجوال */
@media (max-width: 576px) {
    .result-card {
        font-size: 0.95rem;
        padding: 1rem 0.75rem;
        border-radius: 0.75rem;
    }

    .result-title {
        font-size: 1.1rem;
    }

    .result-text {
        font-size: 1rem;
    }

    .result-name {
        font-size: 1.05rem;
    }
}



    </style>
    <!-- Google Fonts - Tajawal (Arabic) -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Background shapes -->
    <div class="shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 text-center">
                <div class="logo">
                    <i class="fas fa-microphone-alt logo-icon"></i>
                    صوت القارئ
                </div>
                
                <div class="card p-3 mb-3">
                    <div class="card-body">
                        <h2 class="mb-3 fw-bold" style="color: var(--gold-light);">اضغط لتسجيل صوتك وسنحاول معرفة من القارئ الذي تحاول تقليده</h2>
                        
                        <div class="wave-container">
                            <div id="wave-bars" class="wave-bars">
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                                <div class="wave-bar"></div>
                            </div>
                        </div>
                        
                        <div id="record-container" class="record-container">
                            <div id="ring-1" class="ring ring-1"></div>
                            <div id="ring-2" class="ring ring-2"></div>
                            <div id="ring-3" class="ring ring-3"></div>
                            
                            <button id="start" class="record-btn btn-record">
                                <i class="fas fa-microphone"></i>
                            </button>
                            
                            <button id="stop" class="record-btn btn-stop d-none">
                                <i class="fas fa-stop"></i>
                            </button>
                        </div>
                        
                        <div id="timer" class="timer d-none">00:00</div>
                        
                        <div id="status-container" class="status-container d-none">
                            <span id="status">جاهز للتسجيل</span>
                        </div>
                        
                        <div class="mt-3">
                            <p style="color: rgba(218, 165, 32, 0.7); font-size: 0.9rem;">قم بتلاوة آيات من القرآن الكريم وسنخبرك بالقارئ الذي يشبه صوتك</p>
                        </div>
                        
                        <!-- Upload section -->
                        <div class="divider">أو</div>
                        
                        <div class="upload-container">
                            <div class="btn-upload">
                                <input type="file" id="file-upload" accept="audio/*,video/*" onchange="handleFileUpload(this)">
                                <div class="upload-icon">
                                    <i class="fas fa-cloud-upload-alt" style="color: var(--gold);"></i>
                                </div>
                                <p style="margin-bottom: 5px;">اضغط هنا لرفع ملف صوتي أو فيديو</p>
                                <small style="color: rgba(218, 165, 32, 0.7);">يدعم صيغ MP3, WAV, MP4, MOV</small>
                            </div>
                            <div id="file-info" class="file-info d-none"></div>
                        </div>
                    </div>
                </div>
              @if(session('qari_name'))
    @php
        $qariEn = session('qari_name');
        $map = [
            'Yasser' => 'ياسر الدوسري',
            'Maher' => 'ماهر المعيقلي',
            'Bander' => 'بندر بليلة',
            'Fares' => 'فارس عباد',
            'Mshari' => 'مشاري العفاسي',
        ];
        $qariAr = $map[$qariEn] ?? 'لم يتم التعرف على القارئ';
    @endphp

    <div class="result-card mt-4 p-3 text-center">
        <h4 class="fw-bold mb-2" style="color: var(--gold-light);">نتيجة التحليل:</h4>
        <p style="color: #fff; font-size: 1.2rem;">
            يبدو أن صوتك يشبه القارئ 
            <strong style="color: var(--gold);">{{ $qariAr }}</strong>.
        </p>
    </div>
@endif



                
                <div class="footer">
                    <p>استمع إلى القرآن الكريم وتعلم من أفضل القراء في العالم</p>
                </div>
            </div>
        </div>
    </div>

    <form id="audio-form" method="POST" enctype="multipart/form-data" action="{{ route('upload.audio') }}">
        @csrf
        <input type="hidden" name="from_record" value="1">
        <input type="file" id="audio-file" name="audio" hidden>
        <button type="submit" id="submit" hidden>إرسال التسجيل</button>
    </form>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let mediaRecorder;
        let audioChunks = [];
        let timerInterval;
        let seconds = 0;
        let minutes = 0;
        
        const startBtn = document.getElementById('start');
        const stopBtn = document.getElementById('stop');
        const statusContainer = document.getElementById('status-container');
        const statusEl = document.getElementById('status');
        const waveBars = document.getElementById('wave-bars');
        const recordContainer = document.getElementById('record-container');
        const ring1 = document.getElementById('ring-1');
        const ring2 = document.getElementById('ring-2');
        const ring3 = document.getElementById('ring-3');
        const timerEl = document.getElementById('timer');
        const fileInfoEl = document.getElementById('file-info');
        const audioFileInput = document.getElementById('audio-file');
        const submitBtn = document.getElementById('submit');

        function updateTimer() {
            seconds++;
            if (seconds >= 60) {
                seconds = 0;
                minutes++;
            }
            
            const formattedMinutes = minutes.toString().padStart(2, '0');
            const formattedSeconds = seconds.toString().padStart(2, '0');
            timerEl.textContent = `${formattedMinutes}:${formattedSeconds}`;
        }

        function resetTimer() {
            clearInterval(timerInterval);
            seconds = 0;
            minutes = 0;
            timerEl.textContent = '00:00';
        }
        
        function handleFileUpload(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                // Check if file is audio or video
                if (!file.type.match('audio.*') && !file.type.match('video.*')) {
                    fileInfoEl.textContent = 'خطأ: يرجى اختيار ملف صوتي أو فيديو فقط';
                    fileInfoEl.classList.remove('d-none');
                    fileInfoEl.style.color = '#dc3545';
                    return;
                }
                
                // Update file info
                const fileSize = (file.size / (1024 * 1024)).toFixed(2);
                fileInfoEl.innerHTML = `<i class="fas fa-check-circle" style="color: var(--gold);"></i> تم اختيار: ${file.name} (${fileSize} MB)`;
                fileInfoEl.classList.remove('d-none');
                fileInfoEl.style.color = 'var(--gold-light)';
                
                // Copy file to the form
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                audioFileInput.files = dataTransfer.files;
                
                // Show status
                statusEl.textContent = 'تم اختيار الملف، جاهز للإرسال';
                statusContainer.classList.remove('d-none', 'status-recording', 'status-error');
                statusContainer.classList.add('status-success');
                
                // Add submit button
                const submitContainer = document.createElement('div');
                submitContainer.className = 'mt-3';
                submitContainer.id = 'submit-container';
                
                // Remove existing submit container if it exists
                const existingSubmitContainer = document.getElementById('submit-container');
                if (existingSubmitContainer) {
                    existingSubmitContainer.remove();
                }
                
                const submitButton = document.createElement('button');
                submitButton.className = 'btn btn-glass';
                submitButton.innerHTML = '<i class="fas fa-paper-plane me-2"></i> إرسال الملف';
                submitButton.onclick = function(e) {
                    e.preventDefault();
                    
                    // Update status
                    statusEl.textContent = 'جارٍ إرسال الملف...';
                    
                    // Add a loading animation
                    const loadingIcon = document.createElement('span');
                    loadingIcon.className = 'spinner-border spinner-border-sm ms-2';
                    loadingIcon.setAttribute('role', 'status');
                    statusEl.appendChild(loadingIcon);
                    
                    // Disable the button
                    this.disabled = true;
                    
                    // Submit the form after a short delay
                    setTimeout(() => {
                        submitBtn.click();
                    }, 1000);
                };
                
                submitContainer.appendChild(submitButton);
                document.querySelector('.upload-container').appendChild(submitContainer);
            }
        }

        startBtn.onclick = async function () {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                audioChunks = [];

                mediaRecorder.ondataavailable = event => {
                    audioChunks.push(event.data);
                };

                mediaRecorder.onstop = async () => {
                    const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    const file = new File([audioBlob], "recording.webm", { type: "audio/webm" });

                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);

                    audioFileInput.files = dataTransfer.files;

                    // Update status
                    statusEl.textContent = 'تم إيقاف التسجيل، جارٍ الإرسال...';
                    statusContainer.classList.remove('status-recording');
                    statusContainer.classList.add('status-success');
                    
                    // Reset timer
                    resetTimer();
                    timerEl.classList.add('d-none');
                    
                    // Add a loading animation
                    const loadingIcon = document.createElement('span');
                    loadingIcon.className = 'spinner-border spinner-border-sm ms-2';
                    loadingIcon.setAttribute('role', 'status');
                    statusEl.appendChild(loadingIcon);
                    
                    // Add a small delay to show the status before submitting
                    setTimeout(() => {
                        submitBtn.click();
                    }, 1500);
                };

                mediaRecorder.start();
                
                // Update UI for recording state
                statusEl.textContent = 'جاري التسجيل...';
                statusContainer.classList.remove('d-none');
                statusContainer.classList.add('status-recording');
                
                startBtn.classList.add('d-none');
                stopBtn.classList.remove('d-none');
                
                // Start animations
                waveBars.classList.add('recording');
                ring1.classList.add('recording');
                ring2.classList.add('recording');
                ring3.classList.add('recording');
                
                // Start timer
                resetTimer();
                timerEl.classList.remove('d-none');
                timerInterval = setInterval(updateTimer, 1000);
                
                // Hide any file upload info
                fileInfoEl.classList.add('d-none');
                const submitContainer = document.getElementById('submit-container');
                if (submitContainer) {
                    submitContainer.remove();
                }
                
            } catch (error) {
                statusEl.textContent = 'حدث خطأ: ' + error.message;
                statusContainer.classList.remove('d-none');
                statusContainer.classList.add('status-error');
            }
        };

        stopBtn.onclick = () => {
            if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                mediaRecorder.stop();
                
                // Stop all tracks on the stream
                if (mediaRecorder.stream) {
                    mediaRecorder.stream.getTracks().forEach(track => track.stop());
                }
                
                // Update UI
                stopBtn.classList.add('d-none');
                startBtn.classList.remove('d-none');
                
                // Stop animations
                waveBars.classList.remove('recording');
                ring1.classList.remove('recording');
                ring2.classList.remove('recording');
                ring3.classList.remove('recording');
                
                // Stop timer
                clearInterval(timerInterval);
            }
        };

        // Initialize
        statusContainer.classList.remove('d-none');
        statusEl.textContent = 'جاهز للتسجيل';
        setTimeout(() => {
            statusContainer.classList.add('d-none');
        }, 3000);
    </script>
</body>
</html>