//
// Login Page

if (document.querySelector('#login')){

    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', () => {
        const isHidden = password.type === 'password';

        password.type = isHidden ? 'text' : 'password';

        togglePassword.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');

        togglePassword.querySelector('i').classList.toggle('fa-eye', !isHidden);
        togglePassword.querySelector('i').classList.toggle('fa-eye-slash', isHidden);
    });

    const form = document.querySelector('#login');

    form.addEventListener('submit', async function(e){

        e.preventDefault();

        let email = document.querySelector('#email');
        let password = document.querySelector('#password');

        if (!email.value && !password.value){
            document.querySelector('#emailError').classList.remove('hidden');
            email.classList.add('border');
            email.classList.add('border-red-500');

            document.querySelector('#passwordError').classList.remove('hidden');
            password.classList.add('border');
            password.classList.add('border-red-500');

            return;
        }

        if (!email.value){
            document.querySelector('#passwordError').classList.add('hidden');
            password.classList.remove('border-red-500');

            document.querySelector('#emailError').classList.remove('hidden');
            email.classList.add('border');
            email.classList.add('border-red-500');
            return;
        }
        if (!password.value){
            document.querySelector('#emailError').classList.add('hidden');
            email.classList.remove('border-red-500');

            document.querySelector('#passwordError').classList.remove('hidden');
            password.classList.add('border');
            password.classList.add('border-red-500');
            return;
        }

        let signin = document.querySelector('#signin');

        signin.disabled = true;
        signin.textContent = 'Signing in..';

        Swal.fire({
            title: 'Signing in...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try{

            const response = await fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type' : 'application/json',
                    'Accept' : 'application/json',
                    'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    'email' : email.value,
                    'password' : password.value
                })
            });

            const data = await response.json();

            if (response.ok && data.success){
                Swal.fire({
                    icon: 'success',
                    title: 'Login Successful!',
                    text: 'Welcome back!',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = data.redirect;
                });
            }
            else{

                let incorrect = document.querySelector('#incorrectCredentials');

                Swal.close();

                if (response.status == 429){
                    console.log(data.retry_after);
                    let minutes = Math.floor(Number(data.retry_after / 60));
                    let seconds = Number(data.retry_after - (minutes * 60));

                    incorrect.textContent = data.message + `${minutes}m and ${seconds}s`;
                    incorrect.classList.remove('hidden');
                }
                else if (response.status == 422){
                    incorrect.textContent = data.message;
                    incorrect.classList.remove('hidden');
                }
                else {
                    incorrect.textContent = data.message || 'Unable to sign in. Please try again.';
                    incorrect.classList.remove('hidden');
                }

                document.querySelector('#emailError').classList.add('hidden');
                document.querySelector('#passwordError').classList.add('hidden');

                password.classList.remove('border-red-500');
                email.classList.remove('border-red-500');

                // document.querySelector('#incorrectCredentials').classList.remove('hidden');
            }

        }
        catch(e){
            console.error(e);
            Swal.fire({
                icon: 'error',
                title: 'Unable to sign in',
                text: 'Your sign-in request could not be completed. Please try again.',
            });
        }
        finally{
            signin.disabled = false;
            signin.textContent = 'Sign in';
        }

    });
}
