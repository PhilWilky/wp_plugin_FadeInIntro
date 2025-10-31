window.addEventListener('load', function() {
    var overlay = document.getElementById('logo-intro-overlay');
    var logoImage = document.querySelector('.logo-intro-image');
    
    if (overlay && logoImage) {
        // Fade in the logo
        setTimeout(function() {
            logoImage.style.opacity = '1';
        }, 100);
        
        // Start fading out the logo
        setTimeout(function() {
            logoImage.style.opacity = '0';
        }, 2000);
        
        // Fade out the entire overlay
        setTimeout(function() {
            overlay.classList.add('fade-out');
            setTimeout(function() {
                overlay.style.display = 'none';
            }, 800);
        }, 2500);
    }
});