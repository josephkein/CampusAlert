if (document.querySelector('#incidents-active')){
    let searchInput = document.querySelector('#incident-search');
    let statusFilter = document.querySelector('#incident-status');
    let typeFilter = document.querySelector('#incident_type');
    let assignmentFilter = document.querySelector('#incident-assignment');
    let previousButton = document.querySelector('#active-previous');
    let nextButton = document.querySelector('#active-next');
    let queryParams = new URLSearchParams(window.location.search);
    let currentPage = Number(queryParams.get('page')) || 1;
    let lastPage = 1;
    let latestRequest = 0;
    let timer;

    searchInput.value = queryParams.get('search') ?? '';
    statusFilter.value = queryParams.get('status') ?? '';
    assignmentFilter.value = queryParams.get('assignment') ?? '';
    typeFilter.disabled = true;

    // Send the search, selected filters, and the requested page together.
    async function fetchIncidents(page = 1) {
        let requestId = ++latestRequest;
        let params = new URLSearchParams();
        params.set('search', searchInput.value.trim());
        params.set('status', statusFilter.value);
        params.set('incident_type', typeFilter.value);
        params.set('assignment', assignmentFilter.value);
        params.set('page', page);

        previousButton.disabled = true;
        nextButton.disabled = true;

        try{
            let response = await fetch(`/responder/active-incidents?${params.toString()}`, {
                headers: {
                    'Accept' : 'application/json',
                }
            });

            if (!response.ok){
                throw new Error(`Unable to fetch incident!`);
            }

            let data = await response.json();

            // Ignore an older response if a newer request has started.
            if (requestId !== latestRequest){
                return;
            }

            if (!data.success){
                throw new Error('Failed to fetch incidents!');
            }

            if (page > data.incidents.last_page){
                fetchIncidents(data.incidents.last_page);
                return;
            }

            renderIncidents(data);
            renderPagination(data);
        }
        catch(e){
            if (requestId !== latestRequest){
                return;
            }

            console.error(e);
            Swal.fire({
                icon: 'error',
                title: 'Incidents unavailable',
                text: 'Unable to load incidents. Please refresh the page and try again.',
            });
        }
        finally{
            if (requestId === latestRequest){
                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;
            }
        }
    }

    // Start again from page 1 when the search or any filter changes.
    searchInput.addEventListener('input', () => {
        clearTimeout(timer);
        previousButton.disabled = true;
        nextButton.disabled = true;

        timer = setTimeout(() => {
            fetchIncidents(1);
        }, 300);
    });

    statusFilter.addEventListener('change', () => {
        clearTimeout(timer);
        fetchIncidents(1);
    });

    typeFilter.addEventListener('change', () => {
        clearTimeout(timer);
        fetchIncidents(1);
    });

    assignmentFilter.addEventListener('change', () => {
        clearTimeout(timer);
        fetchIncidents(1);
    });

    previousButton.addEventListener('click', () => {
        if (currentPage > 1){
            fetchIncidents(currentPage - 1);
        }
    });

    nextButton.addEventListener('click', () => {
        if (currentPage < lastPage){
            fetchIncidents(currentPage + 1);
        }
    });

    function renderPagination(data) {
        currentPage = data.incidents.current_page;
        lastPage = data.incidents.last_page;

        document.querySelector('#incident-length').textContent = `${data.incidents.from ?? 0}-${data.incidents.to ?? 0}`;
        document.querySelector('#total_incident').textContent = data.incidents.total;
        document.querySelector('#active-page-number').textContent = `Page ${currentPage} of ${lastPage}`;
    }

    // Render the records returned for the selected page.
    function renderIncidents(data) {
        let tbody = document.querySelector('#incidents-active');
        tbody.innerHTML = '';

        if (data.incidents.data.length === 0){
            tbody.innerHTML = `<tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm font-semibold text-[#697087]">No incident records found.</td>
                            </tr>`;
            return;
        }

        data.incidents.data.forEach(incident => {
            tbody.innerHTML += `<tr class="transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">${escapeHtml(incident.reference_code)}</td>
                                    <td class="px-6 py-4 font-semibold text-[#252a3d]">${escapeHtml(incident.incident_type?.name ?? 'N/A')}</td>
                                    <td class="px-6 py-4 text-[#697087]">${escapeHtml(incident.location?.name ?? 'Custom map location')}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full bg-[#fff0e8] px-3 py-1 text-xs font-bold text-[#b45f39]">${escapeHtml(incident.latest_status_logs?.status ?? 'Unknown')} </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">${new Date(incident.created_at).toLocaleTimeString('en-PH', { timeZone: 'Asia/Manila', hour: '2-digit', minute: '2-digit', hour12: true })}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="/responder/active-incidents/${encodeURIComponent(incident.id)}" class="rounded-lg border border-[#dfe2eb] px-4 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8]">View</a>
                                    </td>
                                </tr>`;
        });
    }

    // Display database text safely inside the table's HTML.
    function escapeHtml(value) {
        let text = document.createElement('span');
        text.textContent = value ?? '';
        return text.innerHTML;
    }

    // Populate the type filter with the IDs and names saved in the database.
    async function incidentTypes(){
        try{
            let response = await fetch('/incidentTypes', {
                headers: {
                    'Accept': 'application/json',
                }
            });

            if (!response.ok){
                throw new Error('Unable to load incident types.');
            }

            let data = await response.json();

            data.forEach(type => {
                let option = document.createElement('option');
                option.value = type.id;
                option.textContent = type.name;
                typeFilter.appendChild(option);
            });

            typeFilter.value = queryParams.get('incident_type') ?? '';
            typeFilter.disabled = false;
        }
        catch(e){
            console.error(e);
            Swal.fire({
                icon: 'error',
                title: 'Incident types unavailable',
                text: 'Unable to load incident types. Please refresh the page and try again.',
            });
        }
    }

    async function loadPage(){
        await incidentTypes();
        fetchIncidents(currentPage);
    }

    loadPage();
}
