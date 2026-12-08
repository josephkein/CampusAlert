if (document.querySelector('#admin-locations')) {
    const tbody = document.querySelector('#locations-tbody');
    const previousButton = document.querySelector('#admin-location-previous');
    const nextButton = document.querySelector('#admin-location-next');
    const addModal = document.querySelector('#add-location-modal');
    const editModal = document.querySelector('#edit-location-modal');
    const mapModal = document.querySelector('#location-map-modal');
    const addForm = document.querySelector('#add-location-form');
    const editForm = document.querySelector('#edit-location-form');
    const addSaveButton = document.querySelector('#add-location-save');
    const editSaveButton = document.querySelector('#edit-location-save');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let locations = [];
    let current_page = 1;
    let last_page = 1;
    let selectedLocationId = null;
    let requestNumber = 0;
    let locationMap;
    let locationMarker;

    function escapeHtml(value) {
        let text = document.createElement('span');
        text.textContent = value ?? '';
        return text.innerHTML;
    }

    async function fetchLocations(page) {
        const thisRequest = ++requestNumber;
        previousButton.disabled = true;
        nextButton.disabled = true;

        let params = new URLSearchParams();
        params.set('page', page);

        try {
            const response = await fetch('/admin/locations?' + params.toString(), {
                headers: {
                    'Accept': 'application/json',
                }
            });

            const data = await response.json();

            // A newer request may have started while this one was loading.
            if (thisRequest !== requestNumber) {
                return;
            }

            if (!response.ok) {
                throw new Error(data.message || 'Unable to load locations.');
            }

            locations = data.data;
            current_page = data.current_page;
            last_page = data.last_page;
            renderLocations();

            document.querySelector('#admin-location-summary').innerHTML = `Showing <span class="font-bold text-[#252a3d]">${ data.from ?? 0 }&ndash;${ data.to ?? 0 }</span> of <span class="font-bold text-[#252a3d]">${ data.total}</span> records`;
        }
        catch (error) {
            if (thisRequest !== requestNumber) {
                return;
            }

            console.error(error);
            document.querySelector('#admin-location-summary').textContent = 'Unable to refresh locations.';

            Swal.fire({
                icon: 'error',
                title: 'Locations unavailable',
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

    function renderLocations() {
        tbody.innerHTML = '';

        if (locations.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-[#697087]">
                        No locations found. Add a campus location to get started.
                    </td>
                </tr>`;
            return;
        }

        locations.forEach(location => {
            let locationId = Number(location.id);

            tbody.innerHTML += `
                <tr class="align-top transition hover:bg-[#fffaf4]">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-[#606993]">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            </span>
                            <span class="font-bold text-[#252a3d]">${escapeHtml(location.name)}</span>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">${escapeHtml(location.latitude)}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">${escapeHtml(location.longitude)}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex flex-wrap items-start justify-end gap-2">
                            <button type="button" onclick="openLocationMap(${locationId})" aria-label="View location map" aria-haspopup="dialog" aria-controls="location-map-modal" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[#dfe2eb] px-3 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                <i class="fa-solid fa-map-location-dot text-[10px]" aria-hidden="true"></i>
                                Map
                            </button>
                            <button type="button" onclick="openEditLocationModal(${locationId})" aria-label="Edit location" title="Edit location" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                            </button>
                        </div>
                    </td>
                </tr>`;
        });
    }

    document.querySelector('#add-location-button').addEventListener('click', function () {
        if (addSaveButton.disabled) {
            return;
        }

        addForm.reset();
        addModal.showModal();
    });

    window.openEditLocationModal = function (locationId) {
        if (editSaveButton.disabled) {
            return;
        }

        let location = locations.find(location => location.id === locationId);

        if (!location) {
            return;
        }

        selectedLocationId = location.id;
        editForm.reset();
        editForm.action = '/admin/locations/' + location.id;
        document.querySelector('#edit-location-name').value = location.name;
        document.querySelector('#edit-location-latitude').value = location.latitude;
        document.querySelector('#edit-location-longitude').value = location.longitude;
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
                let message = data.message || 'Unable to add location.';

                if (data.errors) {
                    message = Object.values(data.errors).flat().join('\n');
                }

                throw new Error(message);
            }

            addModal.close();
            addForm.reset();

            await Swal.fire({
                icon: 'success',
                title: 'Location added',
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });

            await fetchLocations(1);
        }
        catch (error) {
            console.error(error);

            await Swal.fire({
                target: addModal.open ? addModal : document.body,
                icon: 'error',
                title: 'Location not added',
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

        if (editSaveButton.disabled || selectedLocationId === null) {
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
                let message = data.message || 'Unable to update location.';

                if (data.errors) {
                    message = Object.values(data.errors).flat().join('\n');
                }

                throw new Error(message);
            }

            editModal.close();
            editForm.reset();
            selectedLocationId = null;

            await Swal.fire({
                icon: 'success',
                title: 'Location updated',
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });

            await fetchLocations(current_page);
        }
        catch (error) {
            console.error(error);

            await Swal.fire({
                target: editModal.open ? editModal : document.body,
                icon: 'error',
                title: 'Location not updated',
                text: error.message,
            });
        }
        finally {
            editSaveButton.disabled = false;
            editSaveButton.innerHTML = originalContent;
        }
    });

    window.openLocationMap = function (locationId) {
        let location = locations.find(location => location.id === locationId);

        if (!location) {
            return;
        }

        let latitude = Number(location.latitude);
        let longitude = Number(location.longitude);

        if (!Number.isFinite(latitude) || !Number.isFinite(longitude) || latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) {
            Swal.fire({
                icon: 'error',
                title: 'Map unavailable',
                text: 'This location does not have valid map coordinates.',
            });
            return;
        }

        if (typeof L === 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Map unavailable',
                text: 'Unable to load the map. Please refresh the page and try again.',
            });
            return;
        }

        document.querySelector('#location-map-name').textContent = location.name;
        document.querySelector('#location-map-coordinates').textContent =
            `Latitude: ${latitude.toFixed(6)} - Longitude: ${longitude.toFixed(6)}`;
        mapModal.showModal();

        // Leaflet needs the dialog to be visible before measuring the map.
        requestAnimationFrame(function () {
            if (!mapModal.open) {
                return;
            }

            if (!locationMap) {
                locationMap = L.map('admin-location-map');

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(locationMap);
            }

            locationMap.invalidateSize();
            locationMap.setView([latitude, longitude], 18);

            let label = document.createElement('span');
            label.textContent = location.name;

            if (!locationMarker) {
                locationMarker = L.marker([latitude, longitude]).addTo(locationMap);
                locationMarker.bindPopup(label);
            }
            else {
                locationMarker.setLatLng([latitude, longitude]);
                locationMarker.setPopupContent(label);
            }

            locationMarker.openPopup();
        });
    };

    document.querySelectorAll('.close-location-map').forEach(button => {
        button.addEventListener('click', function () {
            mapModal.close();
        });
    });

    previousButton.addEventListener('click', function () {
        if (current_page > 1) {
            fetchLocations(current_page - 1);
        }
    });

    nextButton.addEventListener('click', function () {
        if (current_page < last_page) {
            fetchLocations(current_page + 1);
        }
    });

    fetchLocations(1);
}