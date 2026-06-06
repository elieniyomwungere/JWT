/**
 * Frontend Core Engine - DevPro WorkSpace
 * Centralized form handling, validation, CSRF fetching, and communication with Backend
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Récupération dynamique et injection du jeton CSRF dans tous les formulaires
    fetchCsrfToken();

    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const messageBox = document.getElementById('messageBox');
            if (messageBox) {
                messageBox.style.display = 'none';
            }

            const formData = new FormData(this);

            // Client-side Validation
            if (!validateForm(this)) return;

            try {
                // Détermination dynamique de l'URL d'action (gestion des chemins relatifs)
                const action = this.getAttribute('action') || '';
                const url = action.startsWith('../') ? action : `../Backend/${action}`;

                const response = await fetch(url, {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    if (response.status === 401) {
                        throw new Error("Unauthorized: Invalid credentials.");
                    } else if (response.status === 400) {
                        throw new Error("Bad request. Please check your input.");
                    } else if (response.status === 500) {
                        throw new Error("Server error. Please try again later.");
                    } else {
                        throw new Error(`HTTP Error: ${response.status}`);
                    }
                }

                const data = await response.json();

                if (data.success) {
                    showMessage(data.message || "Operation successful!", "success");
                    // Redirection dynamique si fournie par l'API
                    if (data.redirect) {
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 2000);
                    }
                } else {
                    showMessage(data.message || "An error occurred.", "error");
                }

            } catch (error) {
                showMessage(error.message || "Connection error. Please check if the server is running.", "error");
            }
        });
    });

    async function fetchCsrfToken() {
        try {
            const response = await fetch('../Backend/csrf.php');
            if (response.ok) {
                const data = await response.json();
                if (data.csrf_token) {
                    const forms = document.querySelectorAll('form');
                    forms.forEach(form => {
                        let csrfInput = form.querySelector('input[name="csrf_token"]');
                        if (!csrfInput) {
                            csrfInput = document.createElement('input');
                            csrfInput.type = 'hidden';
                            csrfInput.name = 'csrf_token';
                            form.appendChild(csrfInput);
                        }
                        csrfInput.value = data.csrf_token;
                    });
                }
            }
        } catch (error) {
            console.error("Failed to fetch CSRF token:", error);
        }
    }

    function validateForm(form) {
        const pass = form.querySelector('#userPass')?.value;
        const confirm = form.querySelector('#confirmPass')?.value;

        if (!pass) return true; // Laisser les contraintes HTML "required" agir

        if (pass.length < 8) {
            showMessage("Password must be at least 8 characters", "error");
            return false;
        }
        if (confirm && pass !== confirm) {
            showMessage("Passwords do not match", "error");
            return false;
        }
        return true;
    }

    function showMessage(text, type) {
        const box = document.getElementById('messageBox');
        if (!box) return;

        box.textContent = text;
        box.className = `message-box message-${type}`;
        box.style.display = 'block';
    }
});
