export function initializeProductReviews() {
    const form = document.querySelector('[data-review-form]');

    if (!form) {
        return;
    }

    const imageInput = form.querySelector('[data-review-images-input]');
    const imagePreview = form.querySelector('[data-review-images-preview]');
    const imageFeedback = form.querySelector('[data-review-images-feedback]');
    const imageClear = form.querySelector('[data-review-images-clear]');
    const videoInput = form.querySelector('[data-review-video-input]');
    const videoPreview = form.querySelector('[data-review-video-preview]');
    const videoFeedback = form.querySelector('[data-review-video-feedback]');
    const videoClear = form.querySelector('[data-review-video-clear]');
    const ratingError = form.querySelector('[data-review-rating-error]');
    let imageObjectUrls = [];
    let videoObjectUrl;
    let imageError = '';
    let videoError = '';

    const showFeedback = (element, message, isError = false) => {
        element.textContent = message;
        element.dataset.state = isError ? 'error' : 'ready';
        element.setAttribute('role', isError ? 'alert' : 'status');
    };

    const clearImagePreviews = () => {
        imageObjectUrls.forEach(url => URL.revokeObjectURL(url));
        imageObjectUrls = [];
        imagePreview.replaceChildren();
        imagePreview.hidden = true;
    };

    const clearVideoPreview = () => {
        videoPreview.pause();
        videoPreview.removeAttribute('src');
        videoPreview.load();
        videoPreview.hidden = true;

        if (videoObjectUrl) {
            URL.revokeObjectURL(videoObjectUrl);
            videoObjectUrl = undefined;
        }
    };

    const updateImages = () => {
        clearImagePreviews();
        imageError = '';
        const files = [...imageInput.files];

        if (files.length > 5) {
            imageError = 'Bạn chỉ có thể chọn tối đa 5 ảnh.';
        } else if (files.some(file => file.size > 4 * 1024 * 1024)) {
            imageError = 'Mỗi ảnh không được vượt quá 4 MB.';
        } else if (files.some(file => !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) && !/\.(jpe?g|png|webp)$/i.test(file.name))) {
            imageError = 'Vui lòng chọn ảnh JPG, PNG hoặc WebP.';
        }

        imageClear.hidden = files.length === 0;

        if (imageError) {
            imageInput.value = '';
            showFeedback(imageFeedback, imageError, true);
            return;
        }

        if (files.length === 0) {
            showFeedback(imageFeedback, 'Chưa chọn ảnh');
            return;
        }

        showFeedback(imageFeedback, `Đã chọn ${files.length}/5 ảnh: ${files.map(file => file.name).join(', ')}`);
        imagePreview.hidden = false;

        files.forEach(file => {
            const objectUrl = URL.createObjectURL(file);
            const thumbnail = document.createElement('img');
            imageObjectUrls.push(objectUrl);
            thumbnail.src = objectUrl;
            thumbnail.alt = file.name;
            imagePreview.append(thumbnail);
        });
    };

    const updateVideo = () => {
        clearVideoPreview();
        videoError = '';
        const file = videoInput.files[0];
        videoClear.hidden = !file;

        if (!file) {
            showFeedback(videoFeedback, 'Chưa chọn video');
            return;
        }

        if (file.size > 50 * 1024 * 1024) {
            videoError = 'Video không được vượt quá 50 MB.';
        } else if (!['video/mp4', 'video/quicktime', 'video/webm'].includes(file.type) && !/\.(mp4|mov|webm)$/i.test(file.name)) {
            videoError = 'Vui lòng chọn video MP4, MOV hoặc WebM.';
        }

        if (videoError) {
            videoInput.value = '';
            showFeedback(videoFeedback, videoError, true);
            return;
        }

        showFeedback(videoFeedback, file.name);
        videoObjectUrl = URL.createObjectURL(file);
        videoPreview.src = videoObjectUrl;
        videoPreview.hidden = false;
    };

    imageInput.addEventListener('change', updateImages);
    videoInput.addEventListener('change', updateVideo);
    imageClear.addEventListener('click', () => {
        imageInput.value = '';
        updateImages();
    });
    videoClear.addEventListener('click', () => {
        videoInput.value = '';
        updateVideo();
    });

    form.addEventListener('invalid', event => {
        if (event.target.name === 'rating') {
            event.preventDefault();

            if (ratingError.hidden) {
                ratingError.hidden = false;
                event.target.focus();
                ratingError.scrollIntoView({ block: 'center', behavior: 'auto' });
            }
        }
    }, true);
    form.querySelectorAll('[name="rating"]').forEach(input => input.addEventListener('change', () => {
        ratingError.hidden = true;
    }));
    form.addEventListener('submit', event => {
        if (imageError || videoError) {
            event.preventDefault();
            event.stopPropagation();
            const input = imageError ? imageInput : videoInput;
            input.closest('.review-upload-field').scrollIntoView({ block: 'center', behavior: 'auto' });
            input.focus({ preventScroll: true });
            return;
        }

        const submit = form.querySelector('[data-review-submit]');
        submit.disabled = true;
        submit.textContent = 'Đang gửi đánh giá…';
    });
    form.addEventListener('reset', () => {
        queueMicrotask(() => {
            updateImages();
            updateVideo();
            ratingError.hidden = true;
        });
    });
    window.addEventListener('pageshow', () => {
        const submit = form.querySelector('[data-review-submit]');
        submit.disabled = false;
        submit.textContent = 'Gửi đánh giá';
    });
    window.addEventListener('pagehide', event => {
        if (!event.persisted) {
            clearImagePreviews();
            clearVideoPreview();
        }
    });
}
