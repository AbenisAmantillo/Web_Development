import './styles/app.css';

document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    const tabs = document.querySelectorAll('.nav-tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            if (this.getAttribute('href') === '#') {
                e.preventDefault();
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });

    // Animate metric values on load
    const metricValues = document.querySelectorAll('.metric-value');
    metricValues.forEach(value => {
        const finalValue = value.textContent;
        const isNumber = !isNaN(parseInt(finalValue));
        
        if (isNumber) {
            const target = parseInt(finalValue);
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    value.textContent = finalValue;
                    clearInterval(timer);
                } else {
                    value.textContent = Math.floor(current).toString();
                }
            }, 30);
        }
    });

    // Add hover effects to cards
    const cards = document.querySelectorAll('.metric-card, .property-card, .activity-item');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = this.classList.contains('metric-card') ? 
                'translateY(-15px) scale(1.02)' : 
                this.classList.contains('property-card') ? 
                'translateX(10px)' : 
                'scale(1.02)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });

    // Auto-refresh metrics every 30 seconds
    setInterval(function() {
        fetch('/api/dashboard/metrics')
            .then(response => response.json())
            .then(data => {
                console.log('Metrics updated:', data);
                // You can update the DOM elements here with new data
            })
            .catch(error => console.error('Error fetching metrics:', error));
    }, 30000);
});