// 1. Efek hover pada item sidebar
document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('mouseover', () => {
        item.style.backgroundColor = '#374850';
        item.style.cursor = 'pointer';
    });
    item.addEventListener('mouseout', () => {
        item.style.backgroundColor = 'transparent';
    });
});

// 2. Animasi fade-in saat halaman dimuat
window.addEventListener('load', () => {
    document.querySelector('.main-content').style.opacity = 0;
    document.querySelector('.main-content').style.transition = 'opacity 0.8s';
    setTimeout(() => {
        document.querySelector('.main-content').style.opacity = 1;
    }, 100);
});