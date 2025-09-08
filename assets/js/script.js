// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Add click handler for mobile menu toggle if it exists
    const menuToggle = document.querySelector('.menu-toggle');
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            const navMenu = document.querySelector('nav ul');
            navMenu.classList.toggle('show');
        });
    }
    
    // Initialize any alert dismissal
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        const closeBtn = alert.querySelector('.close-alert');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                alert.style.display = 'none';
            });
            
            // Auto hide alerts after 5 seconds
            setTimeout(function() {
                alert.style.display = 'none';
            }, 5000);
        }
    });

    // Car image preview on file selection
    const carImageInput = document.getElementById('car_image');
    if (carImageInput) {
        carImageInput.addEventListener('change', function() {
            const preview = document.getElementById('image-preview');
            const file = this.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Car price calculator
    const calculatePriceForm = document.getElementById('calculate-price-form');
    if (calculatePriceForm) {
        calculatePriceForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const costPrice = parseFloat(document.getElementById('cost_price').value);
            const profitMargin = parseFloat(document.getElementById('profit_margin').value);
            
            if (!isNaN(costPrice) && !isNaN(profitMargin)) {
                const sellingPrice = costPrice + (costPrice * (profitMargin / 100));
                document.getElementById('price').value = sellingPrice.toFixed(2);
            }
        });
    }
    
    // Initialize sales chart if on reports page
    const salesChartCanvas = document.getElementById('salesChart');
    if (salesChartCanvas && typeof Chart !== 'undefined') {
        // This chart initialization would typically be populated with data from PHP
        // Here we're just setting up the structure
        const salesChartData = {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Monthly Sales',
                data: [], // This would be filled with PHP data
                backgroundColor: 'rgba(52, 152, 219, 0.2)',
                borderColor: 'rgba(52, 152, 219, 1)',
                borderWidth: 1
            }]
        };
        
        const salesChart = new Chart(salesChartCanvas, {
            type: 'bar',
            data: salesChartData,
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Form validation for add/edit car
    const carForm = document.getElementById('car-form');
    if (carForm) {
        carForm.addEventListener('submit', function(e) {
            const make = document.getElementById('make').value.trim();
            const model = document.getElementById('model').value.trim();
            const year = document.getElementById('year').value.trim();
            const vin = document.getElementById('vin').value.trim();
            const price = document.getElementById('price').value.trim();
            
            let isValid = true;
            let errorMessage = '';
            
            if (!make) {
                errorMessage += 'Make is required.\n';
                isValid = false;
            }
            
            if (!model) {
                errorMessage += 'Model is required.\n';
                isValid = false;
            }
            
            if (!year || isNaN(year) || year < 1900 || year > new Date().getFullYear() + 1) {
                errorMessage += 'Please enter a valid year.\n';
                isValid = false;
            }
            
            if (!vin || vin.length !== 17) {
                errorMessage += 'Please enter a valid 17-character VIN.\n';
                isValid = false;
            }
            
            if (!price || isNaN(price) || price <= 0) {
                errorMessage += 'Please enter a valid price.\n';
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fix the following errors:\n\n' + errorMessage);
            }
        });
    }
    
    // Search functionality for cars listing
    const searchInput = document.getElementById('search-cars');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const carRows = document.querySelectorAll('table tbody tr');
            
            carRows.forEach(function(row) {
                const text = row.textContent.toLowerCase();
                if (text.indexOf(searchTerm) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }