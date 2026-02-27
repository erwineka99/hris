<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<!-- Additional CSS for this page -->
<link rel="stylesheet" href="<?= base_url('assets/css/attendance.css') ?>">

<div class="attendance-container">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-5">
            <h4 class="text-center text-primary fw-bold mb-4">Daily Attendance</h4>

            <!-- Clock -->
            <div class="clock-display" id="real-time-clock">--:--:--</div>
            <div class="date-display" id="real-time-date">Loading...</div>

            <!-- Validation Info -->
            <?php if (isset($config->ATTENDANCE_USING_GPS) && $config->ATTENDANCE_USING_GPS == '1'): ?>
                <div class="alert alert-info text-center py-2 mb-2" id="gps-status">
                    <i class="bi bi-geo-alt-fill"></i> <small class="fw-semibold">GPS is required for attendance</small>
                    <div id="location-text" class="text-muted small mt-1">Locating you...</div>
                </div>
            <?php endif; ?>

            <!-- Camera Preview for Face Recognition -->
            <?php if (isset($config->ATTENDANCE_USING_FACE_RECOGNITION) && $config->ATTENDANCE_USING_FACE_RECOGNITION == '1'): ?>
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block" style="border-radius: 15px; overflow: hidden; border: 3px solid #dee2e6; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <video id="camera-preview" width="320" height="240" autoplay playsinline style="object-fit: cover; background: #000; display: block;"></video>
                        <div class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-50 text-white py-1 small">
                            <i class="bi bi-camera-video"></i> Live Camera
                        </div>
                    </div>
                    <!-- Hidden canvas for capturing the frame -->
                    <canvas id="camera-canvas" class="d-none"></canvas>
                </div>
            <?php endif; ?>

            <hr class="my-4">

            <!-- Check Status -->
            <?php
            $isCheckedIn = false;
            $isCheckedOut = false;

            if ($todayRecord) {
                $isCheckedIn = true;
                if ($todayRecord['clock_out'] !== null) {
                    $isCheckedOut = true;
                }
            }
            ?>

            <div class="text-center mb-4">
                <?php if (!$isCheckedIn): ?>
                    <button class="btn btn-attendance btn-clockin pulse" id="btn-submit-attendance" data-type="in">
                        CLOCK IN
                    </button>
                    <p class="text-muted mt-3 fw-medium">Ready to start your day?</p>
                <?php elseif ($isCheckedIn && !$isCheckedOut): ?>
                    <button class="btn btn-attendance btn-clockout" id="btn-submit-attendance" data-type="out">
                        CLOCK OUT
                    </button>
                    <p class="text-muted mt-3 fw-medium">You are currently clocked in.</p>
                <?php else: ?>
                    <button class="btn btn-attendance btn-disabled" disabled>
                        DONE
                    </button>
                    <p class="text-success mt-3 fw-bold">✓ You have completed today's attendance.</p>
                <?php endif; ?>
            </div>

            <!-- Today's Record Summary -->
            <?php if ($isCheckedIn): ?>
                <div class="status-card border border-light">
                    <h6 class="text-uppercase fw-bold text-muted mb-3">Today's Record</h6>
                    <div class="row">
                        <div class="col-6 border-end">
                            <div class="text-success fw-bold fs-5"><?= date('H:i', strtotime($todayRecord['clock_in'])) ?></div>
                            <small class="text-muted">Clock In</small>
                        </div>
                        <div class="col-6">
                            <div class="text-danger fw-bold fs-5"><?= $isCheckedOut ? date('H:i', strtotime($todayRecord['clock_out'])) : '--:--' ?></div>
                            <small class="text-muted">Clock Out</small>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-<?= $todayRecord['status'] == 'On Time' ? 'success' : 'warning text-dark' ?>">
                            Status: <?= esc($todayRecord['status']) ?>
                        </span>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- SweetAlert2 for beautiful alerts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {

        // 1. Real-time Clock
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

            $('#real-time-clock').text(`${hours}:${minutes}:${seconds}`);
            $('#real-time-date').text(`${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`);
        }

        setInterval(updateClock, 1000);
        updateClock();

        // 2. Geolocation Logistics
        let userLat = null;
        let userLong = null;
        let useGps = <?= (isset($config->ATTENDANCE_USING_GPS) && $config->ATTENDANCE_USING_GPS == '1') ? 'true' : 'false' ?>;

        // 2.5 Face Recognition Logistics
        let useFace = <?= (isset($config->ATTENDANCE_USING_FACE_RECOGNITION) && $config->ATTENDANCE_USING_FACE_RECOGNITION == '1') ? 'true' : 'false' ?>;
        const video = document.getElementById('camera-preview');
        const canvas = document.getElementById('camera-canvas');
        let stream = null;

        if (useGps) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        userLat = position.coords.latitude;
                        userLong = position.coords.longitude;
                        $('#location-text').html(`<span class="text-success fw-medium">Location detected</span>`);
                    },
                    function(error) {
                        $('#location-text').html(`<span class="text-danger fw-medium">Location access denied/failed. Cannot clock in.</span>`);
                        Swal.fire('Location Required', 'Please enable location services or allow browser access to clock in.', 'warning');
                    }, {
                        enableHighAccuracy: true,
                        timeout: 5000,
                        maximumAge: 0
                    }
                );
            } else {
                $('#location-text').html(`<span class="text-danger fw-medium">Geolocation not supported by this browser.</span>`);
            }
        }

        if (useFace) {
            // Setup Camera
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: "user"
                        }
                    })
                    .then(function(videoStream) {
                        stream = videoStream;
                        video.srcObject = stream;
                        video.play();
                    })
                    .catch(function(err) {
                        console.error("Camera error:", err);
                        Swal.fire('Camera Required', 'Please allow camera access to clock in.', 'warning');
                    });
            } else {
                Swal.fire('Error', 'Camera API not supported by this browser.', 'error');
            }
        }

        // Helper function to convert dataURI to Blob
        function dataURItoBlob(dataURI) {
            var byteString = atob(dataURI.split(',')[1]);
            var mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];
            var ab = new ArrayBuffer(byteString.length);
            var ia = new Uint8Array(ab);
            for (var i = 0; i < byteString.length; i++) {
                ia[i] = byteString.charCodeAt(i);
            }
            return new Blob([ab], {
                type: mimeString
            });
        }

        // 3. Submit Attendance
        $('#btn-submit-attendance').click(function() {
            const type = $(this).data('type');
            const actionText = type === 'in' ? 'Clock In' : 'Clock Out';

            if (useGps && (!userLat || !userLong)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Location Missing',
                    text: 'We could not detect your location. Please ensure GPS is enabled.'
                });
                return;
            }

            if (useFace && !stream) {
                Swal.fire({
                    icon: 'error',
                    title: 'Camera Missing',
                    text: 'We could not access your camera. Please ensure camera is enabled.'
                });
                return;
            }

            Swal.fire({
                title: `Are you sure?`,
                text: `You are about to ${actionText} for today.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: type === 'in' ? '#2ecc71' : '#e74c3c',
                cancelButtonColor: '#95a5a6',
                confirmButtonText: `Yes, ${actionText}`
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show standard loading
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Siapkan FormData karena kita akan kirim File
                    let formData = new FormData();
                    formData.append('lat', userLat || '');
                    formData.append('long', userLong || '');

                    if (useFace) {
                        // Capture image dari video ke canvas
                        const context = canvas.getContext('2d');
                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;
                        context.drawImage(video, 0, 0, canvas.width, canvas.height);

                        // Kompres jadi JPEG kualitas 60%
                        const dataUri = canvas.toDataURL('image/jpeg', 0.6);
                        const imageBlob = dataURItoBlob(dataUri);

                        // Tambahkan ke formData sebagai file
                        formData.append('photo_file', imageBlob, 'attendance_photo.jpg');
                    }

                    $.ajax({
                        url: '<?= base_url('admin/attendance/save') ?>',
                        type: 'POST',
                        data: formData,
                        processData: false, // Penting untuk mengirim file
                        contentType: false, // Penting untuk mengirim file
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.msg,
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed',
                                    text: response.msg
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong with the server connection.'
                            });
                        }
                    });
                }
            });
        });

    });
</script>
<?= $this->endSection() ?>