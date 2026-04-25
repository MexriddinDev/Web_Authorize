function drawPoints(canvas, img, points) {
    const rect = img.getBoundingClientRect();
    canvas.width = rect.width;
    canvas.height = rect.height;

    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    points.forEach((point, index) => {
        const x = point.x * canvas.width;
        const y = point.y * canvas.height;

        ctx.beginPath();
        ctx.arc(x, y, 8, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(255, 0, 0, 0.75)';
        ctx.fill();

        ctx.fillStyle = '#fff';
        ctx.font = '12px sans-serif';
        ctx.fillText(String(index + 1), x - 3, y + 4);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-graphical-form]').forEach((form) => {
        const img = form.querySelector('[data-auth-image]');
        const canvas = form.querySelector('[data-auth-canvas]');
        const hidden = form.querySelector('[data-auth-points]');
        const counter = form.querySelector('[data-click-count]');

        let points = [];

        const resize = () => drawPoints(canvas, img, points);

        img.addEventListener('click', (event) => {
            if (points.length >= 3) return;

            const rect = img.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width;
            const y = (event.clientY - rect.top) / rect.height;

            points.push({
                x: Number(x.toFixed(4)),
                y: Number(y.toFixed(4)),
            });

            hidden.value = JSON.stringify(points);
            counter.textContent = String(points.length);
            drawPoints(canvas, img, points);
        });

        form.addEventListener('submit', (event) => {
            if (points.length !== 3) {
                event.preventDefault();
                alert('3 ta nuqta tanlang.');
            }
        });

        window.addEventListener('resize', resize);
        img.addEventListener('load', resize);
        resize();
    });
});
