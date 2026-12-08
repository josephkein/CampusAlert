if (document.querySelector('#reassign-responder-form')) {
    let form = document.querySelector('#reassign-responder-form');
    let modal = document.querySelector('#reassign-responder-modal');
    let openButton = document.querySelector('#reassign-responder-button');
    let closeButton = document.querySelector('#reassign-responder-close');
    let cancelButton = document.querySelector('#reassign-responder-cancel');
    let saveButton = document.querySelector('#reassign-responder-save');
    let isSaving = false;

    openButton.addEventListener('click', function () {
        form.reset();
        modal.showModal();
    });

    closeButton.addEventListener('click', function () {
        modal.close();
    });

    cancelButton.addEventListener('click', function () {
        modal.close();
    });

    modal.addEventListener('cancel', function (event) {
        if (isSaving) {
            event.preventDefault();
        }
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (isSaving) {
            return;
        }

        isSaving = true;
        saveButton.disabled = true;
        closeButton.disabled = true;
        cancelButton.disabled = true;
        saveButton.textContent = 'Reassigning...';

        try {
            let response = await fetch(form.action, {
                // The form's hidden _method field makes this a PATCH request in Laravel.
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: new FormData(form),
            });

            let data = await response.json();

            if (response.status === 409) {
                modal.close();
                await Swal.fire({
                    icon: 'warning',
                    title: 'Incident changed',
                    text: data.message,
                });
                window.location.reload();
                return;
            }

            if (!response.ok || !data.success) {
                let message = data.message || 'Unable to reassign incident.';

                if (data.errors) {
                    message = Object.values(data.errors).flat().join('\n');
                }

                throw new Error(message);
            }

            modal.close();
            await Swal.fire({
                icon: 'success',
                title: 'Incident reassigned',
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });
            window.location.reload();
        }
        catch (error) {
            console.error(error);
            await Swal.fire({
                target: modal.open ? modal : document.body,
                icon: 'error',
                title: 'Incident not reassigned',
                text: error.message,
            });
        }
        finally {
            isSaving = false;
            saveButton.disabled = false;
            closeButton.disabled = false;
            cancelButton.disabled = false;
            saveButton.textContent = 'Confirm reassignment';
        }
    });
}
