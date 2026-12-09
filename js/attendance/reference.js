/*
 * HR page for setting an employee's reference face photo.
 * The face descriptor is computed here in the browser and stored with the photo.
 */
var AttendanceReference = (function ($) {
    'use strict';

    var config;
    var pending = null; // { photo: dataUrl, descriptor: [] }

    function message(text, isError) {
        $('#ref-message').text(text).css('color', isError ? '#a12622' : '#1c6b34');
    }

    function analyse(canvas) {
        pending = null;
        $('#ref-save').prop('disabled', true);
        var photo = canvas.toDataURL('image/jpeg', 0.9);
        $('#ref-preview').attr('src', photo).show();
        message('Memeriksa wajah...', false);

        AttendanceFace.load(config.modelUrl).then(function () {
            return AttendanceFace.describe(canvas);
        }).then(function (result) {
            if (result.descriptor === null) {
                message(AttendanceFace.faceCountMessage(result.count), true);
                return;
            }
            pending = { photo: photo, descriptor: result.descriptor };
            message('Wajah terdeteksi. Klik Simpan untuk memakai foto ini.', false);
            $('#ref-save').prop('disabled', false);
        }, function () {
            message('Gagal memuat pengenal wajah. Muat ulang halaman.', true);
        });
    }

    function fromFile(file) {
        var reader = new FileReader();
        reader.onload = function () {
            var img = new Image();
            img.onload = function () {
                var canvas = $('#ref-canvas')[0];
                var scale = Math.min(1, 800 / img.width);
                canvas.width = Math.round(img.width * scale);
                canvas.height = Math.round(img.height * scale);
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                $('#ref-video').hide();
                analyse(canvas);
            };
            img.src = reader.result;
        };
        reader.readAsDataURL(file);
    }

    function init(options) {
        config = options;
        var video = $('#ref-video')[0];

        AttendanceFace.load(config.modelUrl);

        $('#ref-start-camera').on('click', function () {
            AttendanceFace.startCamera(video).then(function () {
                $('#ref-preview').hide();
                $('#ref-video').show();
                $('#ref-capture').show();
                message('', false);
            }, function (err) {
                message(err && err.message ? err.message : 'Kamera tidak dapat dibuka (halaman harus HTTPS).', true);
            });
        });

        $('#ref-capture').on('click', function () {
            var canvas = AttendanceFace.capture(video, $('#ref-canvas')[0]);
            $('#ref-video').hide();
            analyse(canvas);
        });

        $('#ref-file').on('change', function () {
            if (this.files && this.files[0]) {
                fromFile(this.files[0]);
            }
        });

        $('#ref-save').on('click', function () {
            if (pending === null) {
                return;
            }
            $('#ref-save').prop('disabled', true);
            message('Menyimpan...', false);
            $.ajax({
                url: config.saveUrl,
                type: 'POST',
                dataType: 'json',
                data: { photo: pending.photo, descriptor: JSON.stringify(pending.descriptor) }
            }).done(function (response) {
                message(response.message, !response.success);
                if (response.success) {
                    window.location.reload();
                } else {
                    $('#ref-save').prop('disabled', false);
                }
            }).fail(function () {
                message('Tidak dapat terhubung ke server.', true);
                $('#ref-save').prop('disabled', false);
            });
        });
    }

    return { init: init };
})(jQuery);
