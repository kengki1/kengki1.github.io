// script.js - JavaScript enhancements for TokoKu

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Form validation for registration
function validateRegistrationForm() {
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const address = document.getElementById('address').value;

    if (username.length < 3) {
        alert('Username minimal 3 karakter');
        return false;
    }
    if (password.length < 6) {
        alert('Password minimal 6 karakter');
        return false;
    }
    if (address.length < 10) {
        alert('Alamat minimal 10 karakter');
        return false;
    }
    return true;
}

// Add to cart animation
function addToCartAnimation(button) {
    button.style.transform = 'scale(0.95)';
    setTimeout(() => {
        button.style.transform = 'scale(1)';
    }, 150);
}

// Image preview for file uploads
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Modal for success/error messages
function showModal(message, type = 'success') {
    const modal = document.createElement('div');
    modal.className = `modal ${type}`;
    modal.innerHTML = `
        <div class="modal-content">
            <span class="close">&times;</span>
            <p>${message}</p>
        </div>
    `;
    document.body.appendChild(modal);

    modal.style.display = 'block';

    modal.querySelector('.close').onclick = function() {
        modal.style.display = 'none';
        document.body.removeChild(modal);
    };

    setTimeout(() => {
        if (modal.parentNode) {
            modal.style.display = 'none';
            document.body.removeChild(modal);
        }
    }, 3000);
}

// Toggle card expansion
function toggleCard(card) {
    card.classList.toggle('expanded');
}

// Add event listeners when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart buttons
    document.querySelectorAll('button[name="add_to_cart"]').forEach(button => {
        button.addEventListener('click', function() {
            addToCartAnimation(this);
        });
    });

    // File input previews
    const profilePhotoInput = document.getElementById('profile_photo');
    const idCardInput = document.getElementById('id_card');

    if (profilePhotoInput) {
        profilePhotoInput.addEventListener('change', function() {
            previewImage(this, 'profile_preview');
        });
    }

    if (idCardInput) {
        idCardInput.addEventListener('change', function() {
            previewImage(this, 'id_card_preview');
        });
    }

    // Form validation
    const registerForm = document.querySelector('form[action="register.php"]');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            if (!validateRegistrationForm()) {
                e.preventDefault();
            }
        });
    }
});
