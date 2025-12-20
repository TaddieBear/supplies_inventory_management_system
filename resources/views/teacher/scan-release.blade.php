@extends('layouts.teacher-app')

@section('title', 'Scan QR Code')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h4 class="mb-0">
                        <i class="fas fa-qrcode me-2"></i>Scan Release QR Code
                    </h4>
                    <small>Scan to confirm receipt of your supplies</small>
                </div>
                <div class="card-body p-4">
                    {{-- Scanner Container --}}
                    <div id="scanner-container" class="mb-4">
                        <div id="qr-reader" style="width: 100%;"></div>
                    </div>

                    {{-- Control Buttons --}}
                    <div class="d-flex justify-content-center gap-3 mb-3">
                        <button id="startScanBtn" class="btn btn-primary btn-lg">
                            <i class="fas fa-camera me-2"></i>Start Scanning
                        </button>
                        <button id="stopScanBtn" class="btn btn-danger btn-lg" style="display: none;">
                            <i class="fas fa-stop me-2"></i>Stop Scanning
                        </button>
                    </div>

                    {{-- Loading Indicator --}}
                    <div id="scan-loading" class="text-center" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Processing QR code...</p>
                    </div>

                    {{-- Status Messages --}}
                    <div id="scan-result"></div>
                </div>
            </div>

            {{-- Instructions --}}
            <div class="card mt-4 border-0 bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Instructions
                    </h6>
                    <ol class="mb-0">
                        <li class="mb-2">Click "Start Scanning" and allow camera access</li>
                        <li class="mb-2">Position the QR code within the camera frame</li>
                        <li class="mb-2">The system will automatically scan and confirm</li>
                        <li>You'll see a confirmation once the release is recorded</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- HTML5 QR Code Scanner Library --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrCode = null;
let isScanning = false;

document.getElementById('startScanBtn').addEventListener('click', function() {
    startScanning();
});

document.getElementById('stopScanBtn').addEventListener('click', function() {
    stopScanning();
});

function startScanning() {
    if (isScanning) return;

    const config = {
        fps: 10,
        qrbox: { width: 250, height: 250 },
        aspectRatio: 1.0
    };

    html5QrCode = new Html5Qrcode("qr-reader");

    html5QrCode.start(
        { facingMode: "environment" },
        config,
        onScanSuccess,
        onScanError
    ).then(() => {
        isScanning = true;
        document.getElementById('startScanBtn').style.display = 'none';
        document.getElementById('stopScanBtn').style.display = 'inline-block';
        document.getElementById('scan-result').innerHTML = '';
    }).catch((err) => {
        console.error('Failed to start scanning:', err);
        showError('Failed to access camera. Please ensure you have granted camera permissions.');
    });
}

function stopScanning() {
    if (!html5QrCode || !isScanning) return;

    html5QrCode.stop().then(() => {
        isScanning = false;
        document.getElementById('startScanBtn').style.display = 'inline-block';
        document.getElementById('stopScanBtn').style.display = 'none';
        html5QrCode = null;
    }).catch((err) => {
        console.error('Failed to stop scanning:', err);
    });
}

function onScanSuccess(decodedText) {
    stopScanning();
    
    document.getElementById('scan-loading').style.display = 'block';
    document.getElementById('scan-result').innerHTML = '';

    // Send to server
    fetch('{{ route("teacher.requests.confirmRelease") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            qr_token: decodedText
        })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('scan-loading').style.display = 'none';

        if (data.success) {
            showSuccess(data.message, data);
            
            setTimeout(() => {
                window.location.href = '{{ route("teacher.my-requests") }}';
            }, 3000);
        } else {
            showError(data.message);
        }
    })
    .catch(error => {
        document.getElementById('scan-loading').style.display = 'none';
        console.error('Error:', error);
        showError('Failed to process QR code. Please try again.');
    });
}

function onScanError(errorMessage) {
    // Ignore - happens continuously while scanning
}

function showSuccess(message, data) {
    const resultDiv = document.getElementById('scan-result');
    resultDiv.innerHTML = `
        <div class="alert alert-success">
            <div class="d-flex align-items-center mb-2">
                <i class="fa-solid fa-circle-check fs-3 me-3"></i>
                <div>
                    <h5 class="mb-1">Success!</h5>
                    <p class="mb-0">${message}</p>
                </div>
            </div>
            <hr>
            <p class="mb-1"><strong>Request ID:</strong> #${data.request_id}</p>
            <p class="mb-1"><strong>Released At:</strong> ${data.released_at}</p>
            <p class="mb-0 mt-2 text-muted"><small><i class="fa-solid fa-info-circle me-1"></i>Redirecting to My Requests...</small></p>
        </div>
    `;
}

function showError(message) {
    const resultDiv = document.getElementById('scan-result');
    resultDiv.innerHTML = `
        <div class="alert alert-danger">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-exclamation fs-3 me-3"></i>
                <div>
                    <h5 class="mb-1">Error</h5>
                    <p class="mb-0">${message}</p>
                </div>
            </div>
        </div>
    `;
}
</script>

<style>
#qr-reader {
    border: 3px solid #0d6efd;
    border-radius: 10px;
    overflow: hidden;
}

#qr-reader video {
    border-radius: 8px;
}

.alert {
    animation: slideIn 0.5s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endsection