if (document.querySelector('#profile-page')){

    const profileForm = document.querySelector('#updateProfile');
    const saveButton = document.querySelector('#profile-save');
    const originalButtonContent = saveButton.innerHTML;

    profileForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        let formData = new FormData(profileForm);

        if (!formData.get('first_name') || !formData.get('last_name') || !formData.get('email')){
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please fill in all required fields.',
            });
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Updating...';

        try{
            const response = await fetch(profileForm.action, {
                method: 'POST',
                'headers': {
                    'Accept' : 'application/json',
                    'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok){
                throw new Error(data.message || 'Failed to update profile.');
            }

            Swal.fire({
                icon: 'success',
                title: 'Profile Updated!',
                text: data.message || 'Your profile has been successfully updated.',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        }
        catch(e){
            console.error(e);
            Swal.fire({
                icon: 'error',
                title: 'Profile not updated',
                text: e instanceof SyntaxError
                    ? 'The server returned an unexpected response. Please try again.'
                    : e.message || 'Unable to update your profile. Please try again.',
            });
        }
        finally{
            saveButton.disabled = false;
            saveButton.innerHTML = originalButtonContent;
        }
    });

    let passwordForm = document.querySelector('#updatePassword');
    let passwordButton = document.querySelector('#profile-update-password');
    let originalPasswordButton = passwordButton.innerHTML;

    passwordForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        if (passwordButton.disabled){
            return;
        }

        let formData = new FormData(passwordForm);

        if (!formData.get('current_password') || !formData.get('password') || !formData.get('password_confirmation')){
            Swal.fire({ icon: 'error', title: 'Password not updated', text: 'Please fill in all password fields.' });
            return;
        }

        if (formData.get('password') !== formData.get('password_confirmation')){
            Swal.fire({ icon: 'error', title: 'Password not updated', text: 'The new password and confirmation do not match.' });
            return;
        }

        passwordButton.disabled = true;
        passwordButton.textContent = 'Updating...';

        try{
            // FormData includes the Blade form's _method=PATCH field.
            let response = await fetch(passwordForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: formData,
            });

            let data = await response.json();

            if (!response.ok){
                throw new Error(data.message || 'Unable to update your password.');
            }

            passwordForm.reset();
            await Swal.fire({ icon: 'success', title: 'Password updated', text: data.message });
            // Reload to use the new session's CSRF token for future form submissions.
            window.location.reload();
        }
        catch(e){
            console.error(e);
            Swal.fire({ icon: 'error', title: 'Password not updated', text: e.message || 'Please try again.' });
        }
        finally{
            passwordButton.disabled = false;
            passwordButton.innerHTML = originalPasswordButton;
        }
    });
}
