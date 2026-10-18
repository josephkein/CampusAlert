//
// Login Page

if (document.querySelector('#password')){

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

            if (data.success){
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

                document.querySelector('#emailError').classList.add('hidden');
                document.querySelector('#passwordError').classList.add('hidden');

                password.classList.remove('border-red-500');
                email.classList.remove('border-red-500');
                
                // document.querySelector('#incorrectCredentials').classList.remove('hidden');
            }

            
        } 
        catch(e){
            console.error(e);
        }
        finally{
            signin.disabled = false;
            signin.textContent = 'Sign in';
        }
            
    });
}

// Home / Landing Page


if (document.querySelector('#home')){

    document.addEventListener('DOMContentLoaded', () => {
            const setupModal = (name) => {
                const modal = document.getElementById(`${name}-modal`);
                const openButtons = document.querySelectorAll(`[data-${name}-modal-open]`);
                const closeButtons = document.querySelectorAll(`[data-${name}-modal-close]`);
                const backdrop = document.querySelector(`[data-${name}-modal-backdrop]`);
                let lastTrigger = null;

                const closeModal = () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                    lastTrigger?.focus();
                };

                openButtons.forEach((button) => button.addEventListener('click', () => {
                    lastTrigger = button;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                    modal.querySelector('input, select, textarea')?.focus();
                }));

                closeButtons.forEach((button) => button.addEventListener('click', closeModal));
                backdrop.addEventListener('click', closeModal);
                return { modal, closeModal };
            };

            const reportModal = setupModal('report');
            const trackModal = setupModal('track');
            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                if (!trackModal.modal.classList.contains('hidden')) trackModal.closeModal();
                else if (!reportModal.modal.classList.contains('hidden')) reportModal.closeModal();
            });
        });

        

        let loc = document.querySelector('#locations');
        let marker = null;

        loc.addEventListener('change', function(e){
            e.preventDefault();

            let selectedOption = loc.value;

            if (selectedOption === '') {
                document.querySelector('#map').classList.remove('hidden');
                var map = L.map('map').setView([10.3920483, 124.9799425], 17);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(map);

                map.on('click', (event) => {
                    const { lat, lng } = event.latlng;
                    document.querySelector('#latitude').value = lat;
                    document.querySelector('#longitude').value = lng;

                    if (marker) {
                        marker.setLatLng([lat, lng]);
                    } else {
                        marker = L.marker([lat, lng]).addTo(map);
                    }

                    console.log(`Latitude: ${lat}, Longitude: ${lng}`);
                });

            }
            else{
                document.querySelector('#map').classList.add('hidden');
            }

        });

        // Load location

        function loadLocations() {
            fetch('/locations')
            .then(response => response.json())
            .then(data => {

                let loc = document.querySelector('#locations');
                let select = document.createElement('option');
                select.value = '';
                select.textContent = 'Select location';
                select.disabled = true;
                select.selected = true;
                loc.appendChild(select);

                data.forEach(location => {
                    let option = document.createElement('option');
                    option.value = location.id;
                    option.textContent = location.name;
                    loc.appendChild(option);
                });

                let other = document.createElement('option');
                other.value = '';
                other.textContent = 'Other';
                loc.appendChild(other);
            })
            .catch(error => console.error('Error fetching locations:', error));
        }

        loadLocations();

        // Incident Report

        let incidentForm = document.querySelector('#incident-report-form');
        let firstName = document.querySelector('#first_name')
        let lastName = document.querySelector('#last_name');
        let incidentType = document.querySelector('#incident_type');
        let reporterType = document.querySelector('#reporter_type');
        let contactNumber = document.querySelector('#contact_number');
        let description = document.querySelector('#description');
        let school_id = document.querySelector('#school_id');
        let imagePath = document.querySelector('#photo');
        let location = document.querySelector('#locations');

        imagePath.addEventListener('change', function(e){
            let fileName = imagePath.files[0].name;

            document.querySelector('#image_name').textContent = fileName;
        });
        
        // Lambda function to handle form submission
        incidentForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            

            const validateData = {
                'first_name': firstName.value,
                'last_name': lastName.value,
                'incident_type': incidentType.value,
                'reporter_type': reporterType.value,    
                'contact_number': contactNumber.value,
                'description': description.value,
                'locations' : location.value,
                'school_id' : school_id.value,
                'latitude' : document.querySelector('#latitude').value,
                'longitude' : document.querySelector('#longitude').value,
                'photo': imagePath.files[0],
            };
            
            // Validation Handler
            let isValid = validateIncidentInputs(validateData);

            if (!isValid) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please fill in all required fields.',
                });
                return;
            }

            // Prepare Form Data Handler
            let formData = prepareIncidentData();

            try{
                const response = await fetch('/incident', {
                    method: 'POST',
                    headers: { 
                        'accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
            
                });

                const data = await response.json();

                if (response.status === 422) {
                    Swal.fire({ 
                        icon: 'error',
                        title: 'Validation Error',
                        text: data.message ?? 'Please check your input and try again.',
                    });
                    return;
                }

                // Response Handler
                displayResponse(data);


                console.log(`Event Data 1: : ${validateData.reporter_type}`);
                console.log(`Event Data 2: : ${validateData.incident_type}`);
                console.log(`Event Data 3: : ${validateData.locations}`);
            }
            catch(e){
                console.error(e);
            }

        })


        function validateIncidentInputs(data) {
            let isValid = true;

            if (!data.first_name) {
                firstName.classList.add('border', 'border-red-500');
                isValid = false;
            }
            else{
                firstName.classList.remove('border', 'border-red-500');
            }
            if (!data.last_name) {
                lastName.classList.add('border', 'border-red-500');
                isValid = false;
            }
            else{
                lastName.classList.remove('border', 'border-red-500');
            }
            if (!data.incident_type) {
                incidentType.classList.add('border', 'border-red-500');
                isValid = false;
            }
            else{
                incidentType.classList.remove('border', 'border-red-500');
            }
            if (!data.reporter_type) {
                reporterType.classList.add('border', 'border-red-500');
                isValid = false;
            }
            else{
                reporterType.classList.remove('border', 'border-red-500');
            }
            if (!data.contact_number) {
                contactNumber.classList.add('border', 'border-red-500');
                isValid = false;
            }
            else{
                contactNumber.classList.remove('border', 'border-red-500');
            }

            if (data.contact_number.length != 11) {
                contactNumber.classList.add('border', 'border-red-500');
                return "Contact number length must be 11";
            }
            else{
                contactNumber.classList.remove('border', 'border-red-500');
            }

            if (!data.description) {
                description.classList.add('border', 'border-red-500');
                isValid = false;
            }
            else{
                description.classList.remove('border', 'border-red-500');
            }
            if (!data.photo) {
                photo.classList.add('border', 'border-red-500');
                isValid = false;
            }
            else{
                photo.classList.remove('border', 'border-red-500');
            }
            if (!data.locations) {
                if (!data.latitude && !data.longitude) {
                    location.classList.add('border', 'border-red-500');
                    document.querySelector('#map').classList.add('border', 'border-red-500');
                    isValid = false;
                }
                else{
                    document.querySelector('#map').classList.remove('border', 'border-red-500');
                    location.classList.remove('border', 'border-red-500');
                }
            }


            if (data.reporter_type == 'student' || data.reporter_type == 'employee'){

                if (!data.school_id){
                    photo.classList.add('border', 'border-red-500');
                    isValid = false;
                }
                else{
                    for (let i = 0; i < data.school_id.length; i++){
                        if (i == 7 && data.school_id.charAt(i) != '-' && data.school_id.length > 9){
                            isValid = false;
                            break;
                        }
                    }
                }
            }

            if (isValid) {
                console.log('Handler 1: Validation Passed');
            }
            else{
                console.log('Handler 1: Validation Failed');
            }

            

            return isValid;
        }

        // prepare form data handler
        function prepareIncidentData(){
            console.log('Handler 2: Preparing Form Data');
            return new FormData(incidentForm);

        }

        // response handler
        function displayResponse(data){
            if (data.success){

                console.log('Handler 3: Incident Reported Successfully');
                incidentForm.reset();
                document.querySelector('#map').classList.add('hidden');

                if (marker) {
                    marker.remove();
                    marker = null;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Incident Reported!',
                    text: 'Your incident has been successfully reported.',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    // window.location.href = data.redirect;
                });
            }
            else{
                console.log('Handler 3: Incident Reporting Failed');
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'An error occurred while reporting the incident.',
                });
            }
        }

        const referenceCode = document.querySelector('#reference-code');

        document.querySelector('#track_form').addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!referenceCode.value) {
                referenceCode.classList.add('border', 'border-red-500');
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please enter a reference code.',
                });
                return;
            }
            else{
                referenceCode.classList.remove('border', 'border-red-500');
            }

            try{

                Swal.fire({
                    title: 'Tracking...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                }
                })
                
                const response = await fetch(`/track?reference_code=${encodeURIComponent(referenceCode.value.toUpperCase())}`, {
                    headers: {
                        'Accept' : 'application/json',
                    }
                });

                const data = await response.json();

                Swal.close();

                if (response.ok && data.success){
                    
                    window.location.href = data.redirect;
                }
                else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'An error occurred while tracking the incident.',
                    });
                }

            } catch(e){
                console.error(e);
            }
        });

}


// Tracking Page

if (document.querySelector('#tracking-page')){

    document.querySelector('#view-map').addEventListener('click', (e) => {
        e.preventDefault();

        document.querySelector('#incident-map').classList.remove('hidden');

        document.querySelector('#map').classList.remove('hidden');
        var map = L.map('map').setView([10.3920483, 124.9799425], 17);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        L.marker([document.querySelector('#incident-latitude').value, document.querySelector('#incident-longitude').value]).addTo(map)

    });

    
    // document.querySelector('#incident-map').addEventListener('click', (e) => {
    //     e.preventDefault();
        
    //     document.querySelector('#incident-map').classList.add('hidden');
    // });


}