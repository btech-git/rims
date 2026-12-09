/*
 * Employee clock in / clock out page.
 * Takes a camera photo, checks there is exactly one face, computes its face
 * descriptor in the browser and sends photo + descriptor + GPS position to the
 * server, which does the face match and geofence check.
 */
var AttendanceClock = (function ($) {
    'use strict';

    var config;
    var clockOffset = 0;
    var position = null;
    var cameraReady = false;
    var modelsReady = false;
    var busy = false;
    var MAX_POSITION_AGE_MS = 2 * 60 * 1000;

    var el = {};

    function pad(n) { return (n < 10 ? '0' : '') + n; }

    function jakartaNow() {
        return new Date(Date.now() + clockOffset);
    }

    function tickClock() {
        var now = jakartaNow();
        var parts = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        }).format(now);
        el.clock.text(parts.replace(/\./g, ':'));
        el.date.text(new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        }).format(now));
    }

    function timeOnly(datetime) {
        return datetime ? datetime.substr(11, 5) : '-';
    }

    function renderStatus() {
        var s = config.status;
        var html = 'Masuk: <b>' + timeOnly(s.clockIn) + '</b> &nbsp; Pulang: <b>' + timeOnly(s.clockOut) + '</b>';
        if (s.note) {
            html += '<br>' + $('<span>').text(s.note).html();
        }
        el.status.html(html);
        updateButtons();
    }

    function updateButtons() {
        var ready = cameraReady && modelsReady && position !== null && !busy;
        el.btnIn.prop('disabled', !(ready && config.status.canClockIn));
        el.btnOut.prop('disabled', !(ready && config.status.canClockOut));
    }

    function showMessage(text, kind) {
        el.message.removeClass('att-ok att-err att-info').addClass('att-' + kind).text(text).show();
    }

    function startLocation() {
        if (!navigator.geolocation) {
            el.location.text('Browser ini tidak mendukung GPS.');
            return;
        }
        navigator.geolocation.watchPosition(function (pos) {
            position = pos;
            el.location.text('Lokasi: ' + pos.coords.latitude.toFixed(5) + ', ' + pos.coords.longitude.toFixed(5) +
                ' (akurasi ±' + Math.round(pos.coords.accuracy) + ' m)');
            updateButtons();
        }, function (err) {
            el.location.text(err.code === 1
                ? 'Izin lokasi ditolak. Izinkan akses lokasi untuk halaman ini lalu muat ulang.'
                : 'Lokasi GPS belum didapat. Pastikan GPS aktif.');
        }, { enableHighAccuracy: true, maximumAge: 30000, timeout: 30000 });
    }

    function freshPosition() {
        if (position && (Date.now() - position.timestamp) < MAX_POSITION_AGE_MS) {
            return Promise.resolve(position);
        }
        return new Promise(function (resolve, reject) {
            navigator.geolocation.getCurrentPosition(function (pos) {
                position = pos;
                resolve(pos);
            }, function () {
                reject(new Error('Lokasi GPS tidak terbaca. Aktifkan GPS lalu coba lagi.'));
            }, { enableHighAccuracy: true, maximumAge: 0, timeout: 20000 });
        });
    }

    function resumeCamera() {
        el.preview.hide();
        el.video.show();
        el.btnRetry.hide();
    }

    function submit(type) {
        if (busy) {
            return;
        }
        busy = true;
        updateButtons();
        el.message.hide();

        var canvas = AttendanceFace.capture(el.video[0], el.canvas[0]);
        var photo = canvas.toDataURL('image/jpeg', 0.8);
        el.preview.attr('src', photo).show();
        el.video.hide();
        showMessage('Memeriksa wajah...', 'info');

        AttendanceFace.describe(canvas).then(function (result) {
            if (result.descriptor === null) {
                throw new Error(AttendanceFace.faceCountMessage(result.count));
            }
            showMessage('Mengambil lokasi...', 'info');
            return freshPosition().then(function (pos) {
                showMessage('Menyimpan absensi...', 'info');
                return $.ajax({
                    url: config.submitUrl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        clock_type: type,
                        photo: photo,
                        descriptor: JSON.stringify(result.descriptor),
                        latitude: pos.coords.latitude,
                        longitude: pos.coords.longitude,
                        accuracy: pos.coords.accuracy,
                        device_time: Date.now()
                    }
                });
            });
        }).then(function (response) {
            config.status = response.status || config.status;
            showMessage(response.message, response.success ? 'ok' : 'err');
            renderStatus();
            if (response.success) {
                el.btnRetry.text('Selesai').show();
            } else {
                resumeCamera();
            }
        }, function (error) {
            var text = (error && error.message) ? error.message : 'Tidak dapat terhubung ke server. Periksa koneksi internet lalu coba lagi.';
            showMessage(text, 'err');
            resumeCamera();
        }).then(function () {
            busy = false;
            updateButtons();
        });
    }

    function init(options) {
        config = options;
        clockOffset = options.serverTime - Date.now();

        el.clock = $('#att-clock');
        el.date = $('#att-date');
        el.status = $('#att-status');
        el.video = $('#att-video');
        el.canvas = $('#att-canvas');
        el.preview = $('#att-preview');
        el.cameraMsg = $('#att-camera-msg');
        el.location = $('#att-location');
        el.message = $('#att-message');
        el.btnIn = $('#att-btn-in');
        el.btnOut = $('#att-btn-out');
        el.btnRetry = $('#att-btn-retry');

        tickClock();
        setInterval(tickClock, 1000);
        renderStatus();

        if (window.isSecureContext === false) {
            showMessage('Halaman ini harus dibuka lewat HTTPS agar kamera dan GPS bisa dipakai.', 'err');
            return;
        }

        el.btnIn.on('click', function () { submit('in'); });
        el.btnOut.on('click', function () { submit('out'); });
        el.btnRetry.on('click', function () { resumeCamera(); el.message.hide(); });

        startLocation();

        AttendanceFace.startCamera(el.video[0]).then(function () {
            cameraReady = true;
            el.cameraMsg.hide();
            updateButtons();
        }, function (err) {
            el.cameraMsg.text(err && err.name === 'NotAllowedError'
                ? 'Izin kamera ditolak. Izinkan akses kamera untuk halaman ini lalu muat ulang.'
                : (err && err.message ? err.message : 'Kamera tidak dapat dibuka.'));
        });

        AttendanceFace.load(config.modelUrl).then(function () {
            modelsReady = true;
            updateButtons();
        }, function () {
            showMessage('Gagal memuat pengenal wajah. Periksa koneksi lalu muat ulang halaman.', 'err');
        });
    }

    return { init: init };
})(jQuery);
