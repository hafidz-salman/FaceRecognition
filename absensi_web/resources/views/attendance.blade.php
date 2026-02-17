@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 text-center">
        <h2 class="mb-4">Mesin Absensi Wajah</h2>

        <div class="card shadow">
            <div class="card-body">
                <div id="camera-area" class="mb-3">
                    <video id="video" width="100%" height="auto" autoplay style="border-radius: 10px; border: 2px solid #ddd;"></video>
                    <canvas id="canvas" style="display:none;"></canvas>
                </div>

                <button id="btn-capture" class="btn btn-primary btn-lg w-100">
                    📸 Ambil Foto & Absen
                </button>

                <form id="form-absen" action="{{ route('attendance.store') }}" method="POST" style="display:none;">
                    @csrf
                    <input type="hidden" name="image" id="image-input">
                </form>
            </div>
        </div>
        
        <div class="mt-3 text-muted">
            <small>Pastikan wajah terlihat jelas dan pencahayaan cukup.</small>
        </div>
    </div>
</div>

<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const btnCapture = document.getElementById('btn-capture');
    const imageInput = document.getElementById('image-input');
    const form = document.getElementById('form-absen');

    // 1. Nyalakan Kamera
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(function(stream) {
                video.srcObject = stream;
                video.play();
            })
            .catch(function(error) {
                alert("Gagal mengakses kamera: " + error.message);
            });
    }

    // 2. Aksi saat tombol ditekan
    btnCapture.addEventListener('click', function() {
        // Gambar frame video ke canvas
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, video.videoWidth, video.videoHeight);

        // Ubah gambar jadi format Base64 string
        const dataURL = canvas.toDataURL('image/jpeg');

        // Masukkan ke input form tersembunyi
        imageInput.value = dataURL;

        // Tampilkan loading (biar user tau sedang proses)
        btnCapture.innerText = "Memproses Wajah...";
        btnCapture.disabled = true;

        // Kirim Form
        form.submit();
    });
</script>
@endsection