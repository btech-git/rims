/*
 * Shared face helpers for the attendance pages, built on face-api.js
 * (js/vendor/face-api, MIT, https://github.com/vladmandic/face-api).
 * Uses the small models only (~6.5 MB total, cached by the browser after first load).
 */
var AttendanceFace = (function () {
    'use strict';

    var loading = null;

    function load(modelUrl) {
        if (loading === null) {
            loading = Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(modelUrl),
                faceapi.nets.faceLandmark68TinyNet.loadFromUri(modelUrl),
                faceapi.nets.faceRecognitionNet.loadFromUri(modelUrl)
            ]);
        }
        return loading;
    }

    /**
     * Finds faces in a canvas, image or video element.
     * Resolves to { count: n, descriptor: [128 numbers] | null }.
     * descriptor is only set when exactly one face was found.
     */
    function describe(input) {
        var options = new faceapi.TinyFaceDetectorOptions({ inputSize: 416, scoreThreshold: 0.5 });
        return faceapi.detectAllFaces(input, options)
            .withFaceLandmarks(true)
            .withFaceDescriptors()
            .then(function (results) {
                if (results.length !== 1) {
                    return { count: results.length, descriptor: null };
                }
                var descriptor = [];
                for (var i = 0; i < results[0].descriptor.length; i++) {
                    descriptor.push(Math.round(results[0].descriptor[i] * 1e6) / 1e6);
                }
                return { count: 1, descriptor: descriptor };
            });
    }

    function faceCountMessage(count) {
        if (count === 0) {
            return 'Wajah tidak terdeteksi. Pastikan wajah terlihat jelas dan cukup cahaya.';
        }
        return 'Terdeteksi lebih dari satu wajah. Pastikan hanya Anda yang ada di foto.';
    }

    function startCamera(video) {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            return Promise.reject(new Error('Browser ini tidak mendukung kamera. Gunakan Chrome atau Safari terbaru.'));
        }
        return navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
            audio: false
        }).then(function (stream) {
            video.srcObject = stream;
            return new Promise(function (resolve) {
                if (video.readyState >= 2) {
                    resolve(stream);
                } else {
                    video.onloadeddata = function () { resolve(stream); };
                }
            });
        });
    }

    /** Copies the current video frame to the canvas, scaled to at most 640px wide. */
    function capture(video, canvas) {
        var width = video.videoWidth || 640;
        var height = video.videoHeight || 480;
        var scale = Math.min(1, 640 / width);
        canvas.width = Math.round(width * scale);
        canvas.height = Math.round(height * scale);
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        return canvas;
    }

    return {
        load: load,
        describe: describe,
        faceCountMessage: faceCountMessage,
        startCamera: startCamera,
        capture: capture
    };
})();
