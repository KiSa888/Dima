// Плавный слайдер с fade-эффектом
let currentSlide = 0;
const slides = document.querySelectorAll('.slider img');
const totalSlides = slides.length;

// Создаем индикаторы (точки)
if (slides.length > 0) {
    const slider = document.getElementById('slider');
    const dotsContainer = document.createElement('div');
    dotsContainer.className = 'slider-dots';
    
    for (let i = 0; i < slides.length; i++) {
        const dot = document.createElement('button');
        dot.className = 'slider-dot' + (i === 0 ? ' active' : '');
        dot.onclick = () => goToSlide(i);
        dotsContainer.appendChild(dot);
    }
    slider.appendChild(dotsContainer);
    
    // Устанавливаем первый слайд активным
    slides[0].classList.add('active');
    
    // Автопереключение каждые 6 секунд (было 3)
    setInterval(() => {
        moveSlide(1);
    }, 6000);
}

function moveSlide(direction) {
    if (slides.length === 0) return;
    
    // Убираем активный класс у текущего
    slides[currentSlide].classList.remove('active');
    
    // Переходим к следующему/предыдущему
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
    
    // Делаем новый слайд активным (плавное появление через CSS opacity)
    slides[currentSlide].classList.add('active');
    
    // Обновляем точки
    updateDots();
}

function goToSlide(index) {
    slides[currentSlide].classList.remove('active');
    currentSlide = index;
    slides[currentSlide].classList.add('active');
    updateDots();
}

function updateDots() {
    const dots = document.querySelectorAll('.slider-dot');
    dots.forEach((dot, idx) => {
        dot.classList.toggle('active', idx === currentSlide);
    });
}

// Валидация форм с микроанимацией
document.querySelectorAll('.validation-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            form.classList.add('shake');
            setTimeout(() => form.classList.remove('shake'), 300);
        }
        form.classList.add('was-validated');
    });
});