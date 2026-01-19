// Validation for Ethiopian Phone Numbers and Form logic
function validateBooking() {
    const phoneInput = document.getElementById('phone');
    if (!phoneInput) return true; // Exit if not on a booking page

    const phone = phoneInput.value;
    const phonePattern = /^09\d{8}$/;
    
    if (!phonePattern.test(phone)) {
        alert("Error: Please enter a valid 10-digit Ethiopian phone number (e.g., 0912345678).");
        return false;
    }
    
    const dateInput = document.getElementsByName('date')[0];
    if (dateInput) {
        const visitDate = new Date(dateInput.value);
        const today = new Date();
        today.setHours(0,0,0,0);

        if (visitDate < today) {
            alert("Error: Visit date cannot be in the past.");
            return false;
        }
    }

    return true;
}

/**
 * Arba Minch Tourism Management System - Frontend Scripts
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Mobile Menu Toggle Logic
    const menuToggle = document.getElementById('mobile-menu');
    const navMenu = document.getElementById('nav-menu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            // Toggle the 'active' class to show/hide the menu
            navMenu.classList.toggle('active');
            
            // Toggle the icon between bars and X for better UX
            const icon = menuToggle.querySelector('i');
            if (navMenu.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }

    // 2. Close menu when clicking outside (Optional but recommended)
    document.addEventListener('click', function(event) {
        const isClickInside = menuToggle.contains(event.target) || navMenu.contains(event.target);
        
        if (!isClickInside && navMenu.classList.contains('active')) {
            navMenu.classList.remove('active');
            const icon = menuToggle.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    });

});


/** * Admin Dashboard Toggle Logic
 * Using standard JS for the sidebar interaction
 */
function initAdminSidebar() {
    const toggleBtn = document.getElementById('toggle-btn');
    const sidebar = document.getElementById('sidebar');
    const mainWrapper = document.getElementById('main-wrapper');

    if (toggleBtn && sidebar && mainWrapper) {
        toggleBtn.addEventListener('click', function() {
            if (window.innerWidth > 992) {
                // Desktop: Push/Pull content
                sidebar.classList.toggle('collapsed');
                mainWrapper.classList.toggle('full-width');
            } else {
                // Mobile: Overlay slide
                sidebar.classList.toggle('show');
            }
        });

        // Close when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                if (window.innerWidth <= 992) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }
}

// Run on load
document.addEventListener('DOMContentLoaded', function() {
    console.log("Arba Minch Tourism JS Loaded.");
    initAdminSidebar();
});