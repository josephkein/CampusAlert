if (document.querySelector('#all-incident')){
    const searchInput = document.querySelector('#admin-incident-search');
    const statusFilter = document.querySelector('#admin-incident-status');
    const typeFilter = document.querySelector('#admin-incident-type');
    const fromDate = document.querySelector('#admin-incident-from');
    const toDate = document.querySelector('#admin-incident-to');
    const previousButton = document.querySelector('#admin-incident-previous');
    const nextButton = document.querySelector('#admin-incident-next');
    let current_page = 1;
    let last_page = 1;
    let latestRequest = 0;


    async function fetchIncidents(page) {
        let requestId = ++latestRequest;

        previousButton.disabled = true;
        nextButton.disabled = true;

        const params = new URLSearchParams();
        params.set('search', searchInput.value.trim());
        params.set('status', statusFilter.value);
        params.set('incident_type', typeFilter.value);
        params.set('from_date', fromDate.value);
        params.set('to_date', toDate.value);
        params.set('page', page);

        try{
        
            const response = await fetch(`/admin/all-incidents?${params.toString()}`, {
                headers: {
                    'Accept' : 'application/json',
                }
            });
            const data = await response.json();
            
            if (requestId !== latestRequest){
                return;
            }

            if (!response.ok){
                throw new Error(data.message || 'Unable to load incidents.');
            }

            if (data.incidents.current_page > data.incidents.last_page){
                await fetchIncidents(data.incidents.last_page);
                return;
            }

            current_page = data.incidents.current_page;
            last_page = data.incidents.last_page;

            renderIncidents(data);
        }catch(e){
            if (requestId !== latestRequest){
                return;
            }

            console.error('Error fetching incidents:', e);
            Swal.fire({ icon: 'error', title: 'Incidents unavailable', text: e.message });
        }
        finally{
            if (requestId === latestRequest){
                previousButton.disabled = current_page <= 1;
                nextButton.disabled = current_page >= last_page;
            }
        }
    }

    function renderIncidents(data) {
        
        let tbody = document.querySelector('#admin-tbody');
        tbody.innerHTML = '';

        data.incidents.data.forEach(incident => {

            let time = new Date(incident.created_at)
            .toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true,
                timeZone: 'Asia/Manila',
            });
            tbody.innerHTML += `
             <tr class="align-top transition hover:bg-[#fffaf4]">
                <td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">${ escapeHtml(incident.reference_code) }</td>
                <td class="px-6 py-4 font-semibold text-[#252a3d]">${ escapeHtml(incident.incident_type?.name ?? 'Unknown incident type') }</td>
                <td class="px-6 py-4 text-[#697087]">${ escapeHtml(incident.location?.name ?? 'Pinned location') }</td>
                <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#fff0e8] text-[#b45f39]">${ escapeHtml(incident.latest_status_logs?.status ?? 'Not recorded') }</span></td>
                <td class="whitespace-nowrap px-6 py-4 text-[#697087]">${ time }</td>
                <td class="px-6 py-4 text-right">
                    <a href="/admin/all-incidents/${encodeURIComponent(incident.id)}" aria-label="View incident details" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#dfe2eb] px-4 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">View</a>
                </td>
            </tr>
            `
        });

        if (data.incidents.data.length === 0){
            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-10 text-center text-[#697087]">No incidents found.</td></tr>';
        }

        document.querySelector('#pageNo').textContent = `Page ${current_page} of ${last_page}`;
        document.querySelector('#showingPageNo').innerHTML = `Showing <span class="font-bold text-[#252a3d]">${ data.incidents.from ?? 0 }&ndash;${ data.incidents.to ?? 0 }</span> of <span class="font-bold text-[#252a3d]">${ data.incidents.total}</span> records`;

    }

    function escapeHtml(value) {
        let text = document.createElement('span');
        text.textContent = value ?? '';
        return text.innerHTML;
    }

    nextButton.addEventListener('click', function() {
        if (current_page < last_page) {
            fetchIncidents(current_page + 1);
        }
    });

    previousButton.addEventListener('click', function() {
        if (current_page > 1) {
            fetchIncidents(current_page - 1);
        }
    });

    // debounce search

    let timer;

    searchInput.addEventListener('input', () => {
        clearTimeout(timer);

        timer = setTimeout(() => {
            fetchIncidents(1);
        }, 300);

    });

    typeFilter.addEventListener('change', () => {
        clearTimeout(timer);
        fetchIncidents(1);
    });

    fromDate.addEventListener('change', () => {
        clearTimeout(timer);
        fetchIncidents(1);
    });

    toDate.addEventListener('change', () => {
        clearTimeout(timer);
        fetchIncidents(1);
    });

    statusFilter.addEventListener('change', () => {
        clearTimeout(timer);
        fetchIncidents(1);
    });

    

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

            const queryParams = new URLSearchParams(window.location.search);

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
        fetchIncidents(current_page);
    }

    loadPage();

}
