(function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var layer = document.createElement('div');
    layer.className = 'petal-layer';
    document.body.appendChild(layer);

    for (var i = 0; i < 14; i++) {
        var p = document.createElement('span');
        p.className = 'petal';
        p.style.left = Math.random() * 100 + 'vw';
        p.style.animationDuration = (10 + Math.random() * 10) + 's';
        p.style.animationDelay = (-Math.random() * 15) + 's';
        p.style.setProperty('--size', (8 + Math.random() * 8) + 'px');
        p.style.setProperty('--drift', (Math.random() * 120 - 60) + 'px');
        layer.appendChild(p);
    }
})();