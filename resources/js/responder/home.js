// Home / Landing Page

if (document.querySelector('#home')){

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

            // Focus the report heading so opening the form does not open the mobile keyboard.
            let firstFocus = modal.querySelector('[tabindex="-1"], input, select, textarea');
            firstFocus?.focus({ preventScroll: true });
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

    let loc = document.querySelector('#locations');
    let marker = null;
    let map = null;

    map = L.map('map').setView([10.3920483, 124.9799425], 17);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Keep the map tiles aligned when the form width changes or a phone rotates.
    let mapContainer = document.querySelector('#map');
    let mapResizeObserver = new ResizeObserver(function () {
        if (mapContainer.clientWidth > 0 && mapContainer.clientHeight > 0) {
            map.invalidateSize();
        }
    });
    mapResizeObserver.observe(mapContainer);

    loc.addEventListener('change', function(e){

        let selectedOption = loc.value;

        if (selectedOption === '') {
            document.querySelector('#map').classList.remove('hidden');
            document.querySelector('#currentLocationBtn').classList.remove('hidden');

            map.invalidateSize();

        }
        else{
            document.querySelector('#map').classList.add('hidden');
            document.querySelector('#currentLocationBtn').classList.add('hidden');

            document.querySelector('#latitude').value = '';
            document.querySelector('#longitude').value = '';

            if (marker) {
                marker.remove();
                marker = null;
            }
        }

    });

    map.on('click', (event) => {
        const { lat, lng } = event.latlng;
        setLocation(lat, lng);
    });

    document.querySelector('#currentLocationBtn').addEventListener('click', function(e){

        if(!map) return;

        map.locate({
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
       })
    });

    map.on('locationfound', (event) => {
        if (loc.value != '') return;

        const { lat, lng } = event.latlng;
        setLocation(lat, lng);

        map.setView([lat, lng], 17);
    });

    map.on('locationerror', (event) => {

        if (loc.value !== '') return;

        alert('Unable to detect your location.');

        console.error(event.message);

    });

    function setLocation(lat, lng){
        document.querySelector('#latitude').value = lat;
        document.querySelector('#longitude').value = lng;

        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng]).addTo(map);
        }
        console.log(`Latitude: ${lat}, Longitude: ${lng}`);
    }

    function incidentTypes(){
        fetch('/incidentTypes', {
            headers: {
                'Accept': 'applications/json'
            }
        }).then(response =>{
            if (!response.ok) throw new Error('Unable to load incident types.');

            return response.json();
        })
        .then(data => {
            let incidentType = document.querySelector('#incident_type');

            let select = document.createElement('option');
            select.textContent = 'Select incident type';
            select.disabled = true;
            select.selected = true;
            incidentType.appendChild(select);

            data.forEach(type => {
                let option = document.createElement('option');
                option.value = type.id;
                option.textContent = type.name;
                incidentType.appendChild(option);
            });
        })
    }

    incidentTypes();

    // Load location

    function loadLocations() {
        fetch('/locations', { headers: { 'Accept': 'application/json' } })
        .then(response => {
            if (!response.ok) throw new Error('Unable to load campus locations.');
            return response.json();
        })
        .then(data => {

            let loc = document.querySelector('#locations');
            let select = document.createElement('option');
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
        .catch(error => {
            console.error('Error fetching locations:', error);
            Swal.fire({
                icon: 'error',
                title: 'Locations unavailable',
                text: 'Unable to load campus locations. Please refresh the page and try again.',
            });
        });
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
    let imagePath = document.querySelector('#photo');
    let location = document.querySelector('#locations');
    const imageName = document.querySelector('#image_name');
    const defaultImageName = imageName.textContent;

    imagePath.addEventListener('change', function(e){
        imageName.textContent = imagePath.files[0]?.name ?? defaultImageName;
        imageName.title = imageName.textContent;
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

        document.querySelector('#submitBtn').disabled = true;
        document.querySelector('#submitBtn').textContent = 'Submitting...';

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

            if (response.status === 429) {
                throw new Error('Too many report submissions. Please wait a minute before trying again.');
            }

            if (!response.ok) {
                throw new Error(data.message || 'Unable to submit your report. Please try again.');
            }

            // Response Handler
            displayResponse(data);

            console.log(`Event Data 1: : ${validateData.reporter_type}`);
            console.log(`Event Data 2: : ${validateData.incident_type}`);
            console.log(`Event Data 3: : ${validateData.locations}`);

        }
        catch(e){
            console.error(e.message);
            Swal.fire({
                icon: 'error',
                title: 'Report not submitted',
                text: e instanceof SyntaxError
                    ? 'The server returned an unexpected response. Please try again.'
                    : e.message || 'Unable to submit your report. Please try again.',
            });
        }
        finally{
            document.querySelector('#submitBtn').disabled = false;
            document.querySelector('#submitBtn').textContent = 'Submit Report';
        }

    })

    function validateIncidentInputs(data) {
        let isValid = true;

        if (!data.description.trim()) {
            description.classList.add('border', 'border-red-500');
            isValid = false;
        }
        else{
            description.classList.remove('border-red-500');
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

        if (!data.locations) {
            if (!data.latitude || !data.longitude) {
                location.classList.add('border', 'border-red-500');
                document.querySelector('#map').classList.add('border', 'border-red-500');
                isValid = false;
            }
            else{
                document.querySelector('#map').classList.remove('border', 'border-red-500');
                location.classList.remove('border', 'border-red-500');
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
            imageName.textContent = defaultImageName;
            imageName.removeAttribute('title');
            document.querySelector('#map').classList.add('hidden');
            document.querySelector('#currentLocationBtn').classList.add('hidden');

            if (marker) {
                marker.remove();
                marker = null;
            }

            reportModal.closeModal();

            Swal.fire({
                icon: 'success',
                title: 'Incident Reported!',
                text: 'Your reference code is ' + data.reference_code + '. Save this code to track your report.',
                confirmButtonText: 'Track my report',
                showCancelButton: true,
                cancelButtonText: 'Close',
                allowOutsideClick: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = data.tracking_url;
                }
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
            Swal.fire({
                icon: 'error',
                title: 'Tracking unavailable',
                text: 'Your tracking request could not be completed. Please try again.',
            });
        }
    });

}
