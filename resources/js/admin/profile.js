if (document.querySelector('#admin-profile-page')) {
    const profileForm = document.querySelector('#admin-profile-form');
    const passwordForm = document.querySelector('#admin-password-form');
    const profileButton = document.querySelector('#admin-profile-save');
    const passwordButton = document.querySelector('#admin-password-save');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    profileForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (profileButton.disabled) {
            return;
        }

        const originalContent = profileButton.innerHTML;
        profileButton.disabled = true;
        profileButton.textContent = 'Saving...';

        try {
            const response = await fetch(profileForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: new FormData(profileForm),
            });

            const data = await response.json();

            if (!response.ok) {
                let message = data.message || 'Unable to update your profile.';

                if (data.errors) {
                    message = Object.values(data.errors).flat().join('\n');
                }

                throw new Error(message);
            }

            await Swal.fire({
                icon: 'success',
                title: 'Profile updated',
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });

            // Reload so the profile card and sidebar show the saved details.
            window.location.reload();
        }
        catch (error) {
            console.error(error);

            Swal.fire({
                icon: 'error',
                title: 'Profile not updated',
                text: error.message,
            });
        }
        finally {
            profileButton.disabled = false;
            profileButton.innerHTML = originalContent;
        }
    });

    passwordForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (passwordButton.disabled) {
            return;
        }

        let formData = new FormData(passwordForm);

        if (formData.get('password') !== formData.get('password_confirmation')) {
            Swal.fire({
                icon: 'error',
                title: 'Password not updated',
                text: 'The new password and confirmation do not match.',
            });
            return;
        }

        const originalContent = passwordButton.innerHTML;
        passwordButton.disabled = true;
        passwordButton.textContent = 'Updating...';

        try {
            const response = await fetch(passwordForm.action, {
                // Both forms include Blade's _method=PATCH field.
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: formData,
            });

            const data = await response.json();

            if (!response.ok) {
                let message = data.message || 'Unable to update your password.';

                if (data.errors) {
                    message = Object.values(data.errors).flat().join('\n');
                }

                throw new Error(message);
            }

            passwordForm.reset();

            await Swal.fire({
                icon: 'success',
                title: 'Password updated',
                text: data.message,
            });

            // Reload to use the new session's CSRF token.
            window.location.reload();
        }
        catch (error) {
            console.error(error);

            Swal.fire({
                icon: 'error',
                title: 'Password not updated',
                text: error.message,
            });
        }
        finally {
            passwordButton.disabled = false;
            passwordButton.innerHTML = originalContent;
        }
    });
}