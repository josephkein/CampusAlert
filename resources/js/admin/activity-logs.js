if (document.querySelector('#activity-logs')) {
    const roleFilter = document.querySelector('#admin-activity-role');
    const fromDate = document.querySelector('#admin-activity-from');
    const toDate = document.querySelector('#admin-activity-to');
    const previousButton = document.querySelector('#admin-activity-previous');
    const nextButton = document.querySelector('#admin-activity-next');
    let current_page = 1;
    let last_page = 1;
    let latestRequest = 0;
    
    async function fetchActivity(page) {
        let requestId = ++latestRequest;

        previousButton.disabled = true;
        nextButton.disabled = true;

        let params = new URLSearchParams();
        params.set('role', roleFilter.value);
        params.set('from_date', fromDate.value);
        params.set('to_date', toDate.value);
        params.set('page', page);

        try{

            const response = await fetch(`/admin/activity-logs?${params.toString()}`, {
                'headers': {
                    'Accept' : 'application/json',
                }
            });

            const data = await response.json();

            if (requestId !== latestRequest){
                return;
            }

            if (!response.ok){
                throw new Error(data.message || 'Unable to load activity logs.');
            }

            if (data.current_page > data.last_page){
                await fetchActivity(data.last_page);
                return;
            }

            current_page = data.current_page;
            last_page = data.last_page;

            

            renderActivity(data);
            
        }
        catch(e){
            if (requestId !== latestRequest){
                return;
            }

            console.error(e);
            Swal.fire({ icon: 'error', title: 'Activity logs unavailable', text: e.message });
        }
        finally{
            if (requestId === latestRequest){
                previousButton.disabled = current_page <= 1;
                nextButton.disabled = current_page >= last_page;
            }
        }

    }

    fetchActivity(current_page);

    function renderActivity(data) {

        let tbody = document.querySelector('#activity-tbody');
        tbody.innerHTML = '';

        data.data.forEach(activity => {
            let actorName = 'Guest Reporter';
            let actorRole = 'Public';

            if (activity.user){
                actorName = activity.user.first_name;
                actorRole = activity.user.role;
            }
            else if (activity.action !== 'Submitted Incident'){
                actorName = 'User unavailable';
                actorRole = 'Account unavailable';
            }

            let date = new Date(activity.created_at).toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                timeZone: 'Asia/Manila',
            });

            let time = new Date(activity.created_at)
            .toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true,
                timeZone: 'Asia/Manila',
            });


            tbody.innerHTML += `
                <tr class="transition hover:bg-[#fffaf4]">
                    <td class="whitespace-nowrap px-6 py-4"><time class="font-semibold text-[#252a3d]">${escapeHtml(date)}</time><p class="mt-1 text-xs text-[#8c93aa]">${escapeHtml(time)}</p></td>
                    <td class="px-6 py-4"><p class="font-bold text-[#252a3d]">${escapeHtml(actorName)}</p><p class="mt-1 text-xs text-[#8c93aa]">${escapeHtml(actorRole)}</p></td>
                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold bg-[#fff0e8] text-[#b45f39]">${escapeHtml(activity.action)}</span></td>
                    <td class="px-6 py-4"><p class="max-w-md text-sm leading-6 text-[#697087]">${escapeHtml(activity.description)}</p></td>
                </tr>`
        });

        if (data.data.length === 0){
            tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-10 text-center text-[#697087]">No activity logs found.</td></tr>';
        }

        document.querySelector('#pageOf').textContent = `Page ${escapeHtml(current_page)} of ${escapeHtml(last_page)}`;
        document.querySelector('#pageShowing').innerHTML = `Showing <span class="font-bold text-[#252a3d]">${escapeHtml(data.from ?? 0)}&ndash;${escapeHtml(data.to ?? 0)}</span> of <span class="font-bold text-[#252a3d]">${escapeHtml(data.total)}</span> records`;

    }

    function escapeHtml(value) {
        let text = document.createElement('span');
        text.textContent = value ?? '';
        return text.innerHTML;
    }

    nextButton.addEventListener('click', () => {
        if (current_page < last_page){
            fetchActivity(current_page + 1);
        }  
    });

    previousButton.addEventListener('click', () => {
        if (current_page > 1){
            fetchActivity(current_page - 1);
        } 
    });

    roleFilter.addEventListener('change', () => {
        fetchActivity(1);
    });

    fromDate.addEventListener('change', () => {
        fetchActivity(1);
    });

    toDate.addEventListener('change', () => {
        fetchActivity(1);
    });

}
