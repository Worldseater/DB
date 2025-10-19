// header.js - управление бургер-меню
// При клике по .logo__link-burger переключаем класс .active на .header

(function() {
    const header = document.querySelector('.header');
    const burger = document.querySelector('.logo__link-burger');

    if (!header || !burger) return; // Защита если элементы не найдены

    burger.addEventListener('click', function(e) {
        e.preventDefault();
        header.classList.toggle('active');
    });

    // Закрытие по клику вне меню (опционально)
    document.addEventListener('click', function(e) {
        if (!header.classList.contains('active')) return;
        const isClickInside = header.contains(e.target) || burger.contains(e.target);
        if (!isClickInside) {
            header.classList.remove('active');
        }
    });

    // Закрытие по Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            header.classList.remove('active');
        }
    });
})();
