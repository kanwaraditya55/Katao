 const form = document.querySelector('form');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');

        form.addEventListener('submit', function(event) {
            if (password.value !== confirmPassword.value) {
                alert("Passwords do not match. Please try again.");
                // Prevent form submission
                event.preventDefault(); 
                confirmPassword.focus(); // Focus on the confirm password field
            }
            // Add more complex password validation if needed (e.g., strength)
        });