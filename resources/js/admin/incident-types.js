if (document.querySelector('#admin-incident-types')) {
    const tbody = document.querySelector('#incident-types-tbody');
    const previousButton = document.querySelector('#admin-incident-type-previous');
    const nextButton = document.querySelector('#admin-incident-type-next');
    const addModal = document.querySelector('#add-incident-type-modal');
    const editModal = document.querySelector('#edit-incident-type-modal');
    const addForm = document.querySelector('#add-incident-type-form');
    const editForm = document.querySelector('#edit-incident-type-form');
    const addSaveButton = document.querySelector('#add-incident-type-save');
    const editSaveButton = document.querySelector('#edit-incident-type-save');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let incidentTypes = [];
    let current_page = 1;
    let last_page = 1;
    let selectedTypeId = null;
    let requestNumber = 0;

    function escapeHtml(value) {
        let text = document.createElement('span');
        text.textContent = value ?? '';
        return text.innerHTML;
    }

    async function fetchIncidentTypes(page) {
        const thisRequest = ++requestNumber;
        previousButton.disabled = true;
        nextButton.disabled = true;

        let params = new URLSearchParams();
        params.set('page', page);

        try {
            const response = await fetch('/admin/incident-types?' + params.toString(), {
                headers: {
                    'Accept': 'application/json',
                }
            });

            const data = await response.json();

            if (thisRequest !== requestNumber) {
                return;
            }

            if (!response.ok) {
                throw new Error(data.message || 'Unable to load incident types.');
            }

            incidentTypes = data.data;
            current_page = data.current_page;
            last_page = data.last_page;
            renderIncidentTypes();

            document.querySelector('#admin-incident-type-summary').innerHTML = `Showing <span class="font-bold text-[#252a3d]">${ data.from ?? 0 }&ndash;${ data.to ?? 0 }</span> of <span class="font-bold text-[#252a3d]">${ data.total}</span> records`;
        }
        catch (error) {
            if (thisRequest !== requestNumber) {
                return;
            }

            console.error(error);
            document.querySelector('#admin-incident-type-summary').textContent = 'Unable to refresh incident types.';

            Swal.fire({
                icon: 'error',
                title: 'Incident types unavailable',
                text: error.message,
            });
        }
        finally {
            if (thisRequest === requestNumber) {
                previousButton.disabled = current_page <= 1;
                nextButton.disabled = current_page >= last_page;
            }
        }
    }

    function renderIncidentTypes() {
        tbody.innerHTML = '';

        if (incidentTypes.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-[#697087]">
                        No incident types found. Add a category to get started.
                    </td>
                </tr>`;
            return;
        }

        incidentTypes.forEach(incidentType => {
            let typeId = Number(incidentType.id);
            let date = new Date(incidentType.created_at).toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                timeZone: 'Asia/Manila',
            });

            tbody.innerHTML += `
                <tr class="align-top transition hover:bg-[#fffaf4]">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]">
                                <i class="fa-solid fa-tags" aria-hidden="true"></i>
                            </span>
                            <span class="font-bold text-[#252a3d]">${escapeHtml(incidentType.name)}</span>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">${escapeHtml(date)}</td>
                    <td class="px-6 py-4 text-right">
                        <button type="button" onclick="openEditIncidentTypeModal(${typeId})" aria-label="Edit incident type" title="Edit incident type" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                        </button>
                    </td>
                </tr>`;
        });
    }

    document.querySelector('#add-incident-type-button').addEventListener('click', function () {
        if (addSaveButton.disabled) {
            return;
        }

        addForm.reset();
        addModal.showModal();
    });

    window.openEditIncidentTypeModal = function (typeId) {
        if (editSaveButton.disabled) {
            return;
        }

        let incidentType = incidentTypes.find(incidentType => incidentType.id === typeId);

        if (!incidentType) {
            return;
        }

        selectedTypeId = incidentType.id;
        editForm.reset();
        editForm.action = '/admin/incident-types/' + incidentType.id;
        document.querySelector('#edit-incident-type-name').value = incidentType.name;
        editModal.showModal();
    };

    addForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (addSaveButton.disabled) {
            return;
        }

        const originalContent = addSaveButton.innerHTML;
        addSaveButton.disabled = true;
        addSaveButton.textContent = 'Adding...';

        try {
            const response = await fetch(addForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: new FormData(addForm),
            });

            const data = await response.json();

            if (!response.ok) {
                let message = data.message || 'Unable to add incident type.';

                if (data.errors) {
                    message = Object.values(data.errors).flat().join('\n');
                }

                throw new Error(message);
            }

            addModal.close();
            addForm.reset();

            await Swal.fire({
                icon: 'success',
                title: 'Incident type added',
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });

            await fetchIncidentTypes(1);
        }
        catch (error) {
            console.error(error);

            await Swal.fire({
                target: addModal.open ? addModal : document.body,
                icon: 'error',
                title: 'Incident type not added',
                text: error.message,
            });
        }
        finally {
            addSaveButton.disabled = false;
            addSaveButton.innerHTML = originalContent;
        }
    });

    editForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (editSaveButton.disabled || selectedTypeId === null) {
            return;
        }

        const originalContent = editSaveButton.innerHTML;
        editSaveButton.disabled = true;
        editSaveButton.textContent = 'Saving...';

        try {
            const response = await fetch(editForm.action, {
                // The form includes Blade's _method=PATCH field.
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: new FormData(editForm),
            });

            const data = await response.json();

            if (!response.ok) {
                let message = data.message || 'Unable to update incident type.';

                if (data.errors) {
                    message = Object.values(data.errors).flat().join('\n');
                }

                throw new Error(message);
            }

            editModal.close();
            editForm.reset();
            selectedTypeId = null;

            await Swal.fire({
                icon: 'success',
                title: 'Incident type updated',
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });

            await fetchIncidentTypes(current_page);
        }
        catch (error) {
            console.error(error);

            await Swal.fire({
                target: editModal.open ? editModal : document.body,
                icon: 'error',
                title: 'Incident type not updated',
                text: error.message,
            });
        }
        finally {
            editSaveButton.disabled = false;
            editSaveButton.innerHTML = originalContent;
        }
    });

    previousButton.addEventListener('click', function () {
        if (current_page > 1) {
            fetchIncidentTypes(current_page - 1);
        }
    });

    nextButton.addEventListener('click', function () {
        if (current_page < last_page) {
            fetchIncidentTypes(current_page + 1);
        }
    });

    fetchIncidentTypes(1);
}
