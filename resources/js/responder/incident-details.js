if (document.querySelector('#incident_detail_map')){

    let latitude = Number(document.querySelector('#incident-detail-latitude').value);
    let longitude = Number(document.querySelector('#incident-detail-longitude').value);

    if (Number.isFinite(latitude) && Number.isFinite(longitude) && latitude >= -90 && latitude <= 90 && longitude >= -180 && longitude <= 180){
        let incidentMap = L.map('incident_detail_map').setView([latitude, longitude], 17);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(incidentMap);

        L.marker([latitude, longitude]).addTo(incidentMap);
    }
}

if (document.querySelector('#incident-response-form')){
    let responseForm = document.querySelector('#incident-response-form');
    let buttons = responseForm.querySelectorAll('button[type="submit"]');
    let isUpdating = false;

    responseForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        if (isUpdating || !e.submitter){
            return;
        }

        let status = e.submitter.value;
        isUpdating = true;
        buttons.forEach(button => button.disabled = true);

        try{
            if (status === 'cancelled' || status === 'invalid'){
                let result = await Swal.fire({
                    icon: 'warning',
                    title: status === 'cancelled' ? 'Cancel this incident?' : 'Mark this report as invalid?',
                    text: 'This will close the incident and move it to history.',
                    showCancelButton: true,
                    confirmButtonText: 'Confirm',
                    cancelButtonText: 'Go back',
                });

                if (!result.isConfirmed){
                    return;
                }
            }

            let response = await fetch(responseForm.action, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ status: status }),
            });

            let data = await response.json();

            if (!response.ok){
                await Swal.fire({ icon: 'error', title: 'Incident not updated', text: data.message || 'Unable to update this incident.' });

                if (response.status === 409 || response.status === 403){
                    window.location.reload();
                }
                return;
            }

            await Swal.fire({ icon: 'success', title: 'Incident updated', text: data.message, timer: 1200, showConfirmButton: false });
            window.location.assign(data.redirect);
        }
        catch(e){
            console.error(e);
            Swal.fire({ icon: 'error', title: 'Incident not updated', text: 'Unable to update the incident. Please try again.' });
        }
        finally{
            isUpdating = false;
            buttons.forEach(button => button.disabled = false);
        }
    });
}
