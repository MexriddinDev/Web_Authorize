import * as faceapi from 'face-api.js';

let modelsLoaded = false;

/*
|--------------------------------------------------------------------------
| FACE MODELS LOAD
|--------------------------------------------------------------------------
*/
async function loadFaceModels() {
    if (modelsLoaded) return;

    await Promise.all([
        faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
        faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
        faceapi.nets.faceRecognitionNet.loadFromUri('/models'),
    ]);

    modelsLoaded = true;
}

/*
|--------------------------------------------------------------------------
| START CAMERA
|--------------------------------------------------------------------------
*/
async function startVideo(videoEl) {
    const stream = await navigator.mediaDevices.getUserMedia({
        video: {
            facingMode: 'user',
            width: 640,
            height: 480,
        },
        audio: false,
    });

    videoEl.srcObject = stream;

    return new Promise((resolve) => {
        videoEl.onloadedmetadata = () => {
            videoEl.play();
            resolve();
        };
    });
}

/*
|--------------------------------------------------------------------------
| CAPTURE FACE DESCRIPTOR
|--------------------------------------------------------------------------
*/
async function captureDescriptor(videoEl) {
    const detection = await faceapi
        .detectSingleFace(
            videoEl,
            new faceapi.TinyFaceDetectorOptions({
                inputSize: 320,
                scoreThreshold: 0.5,
            })
        )
        .withFaceLandmarks()
        .withFaceDescriptor();

    if (!detection) {
        throw new Error('Yuz topilmadi. Kameraga to‘g‘ri qarang.');
    }

    return Array.from(detection.descriptor);
}

/*
|--------------------------------------------------------------------------
| FACE FORMS
|--------------------------------------------------------------------------
*/
document.addEventListener('DOMContentLoaded', async () => {
    const forms = document.querySelectorAll('[data-face-form]');

    if (forms.length) {
        try {
            await loadFaceModels();
        } catch (e) {
            console.error('Model yuklashda xato:', e);
            alert('Face model yuklanmadi.');
            return;
        }
    }

    for (const form of forms) {
        const video = form.querySelector('video');
        const input = form.querySelector('[data-face-descriptor]');
        const captureButton = form.querySelector('[data-face-capture]');

        if (!video || !input || !captureButton) continue;

        try {
            await startVideo(video);
        } catch (e) {
            console.error(e);
            alert('Kamera ochilmadi. HTTPS yoki localhost ishlating.');
            continue;
        }

        captureButton.addEventListener('click', async () => {
            try {
                captureButton.disabled = true;
                captureButton.innerText = 'Tekshirilmoqda...';

                const descriptor = await captureDescriptor(video);

                input.value = JSON.stringify(descriptor);

                alert('Yuz muvaffaqiyatli o‘qildi. Endi tasdiqlang.');
            } catch (e) {
                console.error(e);
                alert(e.message);
            } finally {
                captureButton.disabled = false;
                captureButton.innerText = 'Yuzni o‘qish';
            }
        });
    }
});
