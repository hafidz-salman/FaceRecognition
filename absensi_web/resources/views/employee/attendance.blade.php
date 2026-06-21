<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Absensi Face Recognition') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                            Posisikan Wajah Anda di Kamera
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Pastikan pencahayaan cukup dan wajah terlihat jelas
                        </p>
                    </div>

                    <!-- Camera Preview -->
                    <div class="relative mb-6">
                        <video id="camera" autoplay playsinline class="w-full rounded-lg border-4 border-blue-500"></video>
                        <canvas id="canvas" style="display:none;"></canvas>
                    </div>

                    <!-- Capture Button -->
                    <div class="text-center">
                        <button id="capture-btn" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-lg text-xl">
                            📸 Ambil Foto & Absen
                        </button>
                        <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                            Klik tombol di atas untuk mengambil foto dan melakukan absensi
                        </p>
                    </div>

                    <!-- Loading Indicator -->
                    <div id="loading" class="hidden text-center mt-6">
                        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
                        <p class="text-gray-900 dark:text-gray-100 mt-2">Memproses wajah Anda...</p>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-center">
                <a href="{{ route('employee.dashboard') }}" class="text-blue-500 hover:text-blue-700">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <script>
        const camera = document.getElementById('camera');
        const canvas = document.getElementById('canvas');
        const captureBtn = document.getElementById('capture-btn');
        const loading = document.getElementById('loading');

        // Start Camera
        navigator.mediaDevices.getUserMedia({ 
            video: { 
                width: { ideal: 1280 },
                height: { ideal: 720 },
                facingMode: 'user'
            } 
        })
        .then(stream => {
            camera.srcObject = stream;
        })
        .catch(err => {
            alert('Tidak bisa mengakses kamera! Pastikan izin kamera sudah diberikan.');
            console.error(err);
        });

        // Capture & Submit
        captureBtn.addEventListener('click', async function() {
            // Set canvas size sama dengan video
            canvas.width = camera.videoWidth;
            canvas.height = camera.videoHeight;

            // Draw video frame to canvas
            const context = canvas.getContext('2d');
            context.drawImage(camera, 0, 0, canvas.width, canvas.height);

            // Convert to base64
            const imageData = canvas.toDataURL('image/jpeg', 0.9);

            // Show loading
            loading.classList.remove('hidden');
            captureBtn.disabled = true;

            // Send to server
            try {
                const response = await fetch('{{ route("employee.attendance.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        image: imageData
                    })
                });

                const result = await response.json();
                
                if (response.ok) {
                    window.location.href = '{{ route("employee.dashboard") }}';
                } else {
                    alert('Error: ' + (result.message || 'Terjadi kesalahan'));
                    loading.classList.add('hidden');
                    captureBtn.disabled = false;
                }
            } catch (error) {
                alert('Error: ' + error.message);
                loading.classList.add('hidden');
                captureBtn.disabled = false;
            }
        });
    </script>
</x-app-layout>
