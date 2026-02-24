// Main JS - Placeholder for future interactivity if needed
console.log("Portfolio Loaded");

// Add scroll reveal animation simply
window.addEventListener('scroll', reveal);

function reveal(){
    var reveals = document.querySelectorAll('.portfolio-item, .skill-card, .about-grid');
    for(var i = 0; i < reveals.length; i++){
        var windowheight = window.innerHeight;
        var revealtop = reveals[i].getBoundingClientRect().top;
        var revealpoint = 150;

        if(revealtop < windowheight - revealpoint){
            reveals[i].style.opacity = '1';
            reveals[i].style.transform = 'translateY(0)';
        }
    }
}
