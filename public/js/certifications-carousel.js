// Cyber Security Certifications Carousel JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const carouselTrack = document.querySelector('.carousel-track');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    if (!carouselTrack || !prevBtn || !nextBtn) return;
    
    let isPaused = false;
    let currentPosition = 0;
    const cardWidth = 320; // Approximate card width + gap
    const scrollAmount = cardWidth * 2; // Scroll by 2 cards at a time
    
    // Pause animation on hover
    const carouselContainer = document.querySelector('.carousel-container');
    carouselContainer.addEventListener('mouseenter', () => {
        isPaused = true;
        carouselTrack.style.animationPlayState = 'paused';
    });
    
    carouselContainer.addEventListener('mouseleave', () => {
        isPaused = false;
        carouselTrack.style.animationPlayState = 'running';
    });
    
    // Manual scroll controls
    prevBtn.addEventListener('click', () => {
        if (!isPaused) {
            isPaused = true;
            carouselTrack.style.animationPlayState = 'paused';
        }
        
        currentPosition += scrollAmount;
        if (currentPosition > 0) {
            currentPosition = -scrollAmount * 4; // Jump to the duplicated section
        }
        
        carouselTrack.style.transform = `translateX(${currentPosition}px)`;
        
        // Resume animation after 3 seconds
        setTimeout(() => {
            isPaused = false;
            carouselTrack.style.animationPlayState = 'running';
            carouselTrack.style.transform = '';
            currentPosition = 0;
        }, 3000);
    });
    
    nextBtn.addEventListener('click', () => {
        if (!isPaused) {
            isPaused = true;
            carouselTrack.style.animationPlayState = 'paused';
        }
        
        currentPosition -= scrollAmount;
        if (currentPosition < -scrollAmount * 4) {
            currentPosition = 0; // Reset to beginning
        }
        
        carouselTrack.style.transform = `translateX(${currentPosition}px)`;
        
        // Resume animation after 3 seconds
        setTimeout(() => {
            isPaused = false;
            carouselTrack.style.animationPlayState = 'running';
            carouselTrack.style.transform = '';
            currentPosition = 0;
        }, 3000);
    });
    
    // Touch support for mobile devices
    let touchStartX = 0;
    let touchEndX = 0;
    
    carouselContainer.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
        if (!isPaused) {
            isPaused = true;
            carouselTrack.style.animationPlayState = 'paused';
        }
    });
    
    carouselContainer.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swipe left - next
                nextBtn.click();
            } else {
                // Swipe right - previous
                prevBtn.click();
            }
        } else {
            // Resume animation if no significant swipe
            setTimeout(() => {
                isPaused = false;
                carouselTrack.style.animationPlayState = 'running';
            }, 1000);
        }
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            prevBtn.click();
        } else if (e.key === 'ArrowRight') {
            nextBtn.click();
        }
    });
    
    // Pause animation when tab is not visible
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            carouselTrack.style.animationPlayState = 'paused';
        } else if (!isPaused) {
            carouselTrack.style.animationPlayState = 'running';
        }
    });
});
