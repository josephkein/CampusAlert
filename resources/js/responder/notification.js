if (document.querySelector('#notifications-page')){
    let page = document.querySelector('#notifications-page');
    let ul = document.querySelector('#notification_ul');
    let list = document.querySelector('#notifications-list');
    let loading = document.querySelector('#notifications-loading');
    let empty = document.querySelector('#notifications-empty');
    let error = document.querySelector('#notifications-error');
    let previousButton = document.querySelector('#notifications-previous');
    let nextButton = document.querySelector('#notifications-next');
    let markAllButton = document.querySelector('#notifications-mark-all-read');
    let filterButtons = page.querySelectorAll('[data-filter]');
    let currentPage = 1;
    let lastPage = 1;
    let unreadCount = 0;
    let filter = 'all';
    let latestRequest = 0;
    let isUpdating = false;

    async function fetchNotifications(pageNumber = 1){
        let requestId = ++latestRequest;
        loading.hidden = false;
        empty.hidden = true;
        error.hidden = true;
        ul.hidden = true;
        previousButton.disabled = true;
        nextButton.disabled = true;

        try{
            let response = await fetch(`/responder/notifications/data?filter=${filter}&page=${pageNumber}`, {
                headers: { 'Accept': 'application/json' },
            });

            let data = await response.json();

            if (requestId !== latestRequest){
                return;
            }

            if (!response.ok || !data.success){
                throw new Error(data.message || 'Unable to load notifications.');
            }

            // Reading or deleting the last item on a page can reduce the page count.
            if (data.notifications.current_page > data.notifications.last_page){
                await fetchNotifications(data.notifications.last_page);
                return;
            }

            currentPage = data.notifications.current_page;
            lastPage = data.notifications.last_page;
            renderNotifications(data.notifications.data);
            updateUnreadCount(data.unread_count);

            document.querySelector('#notifications-range').textContent = `${data.notifications.from ?? 0}-${data.notifications.to ?? 0}`;
            document.querySelector('#notifications-total').textContent = data.notifications.total;
            document.querySelector('#notifications-page-number').textContent = `Page ${currentPage} of ${lastPage}`;
            empty.hidden = data.notifications.data.length !== 0;
            ul.hidden = false;
            list.scrollTop = 0;
        }
        catch(e){
            if (requestId !== latestRequest){
                return;
            }
            console.error(e);
            error.hidden = false;
        }
        finally{
            if (requestId === latestRequest){
                loading.hidden = true;
                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;
            }
        }
    }

    function renderNotifications(notifications){
        ul.innerHTML = '';

        notifications.forEach(notification => {
            let incident = notification.incident;
            let status = incident?.latest_status_logs?.status;
            let incidentUrl = `/responder/active-incidents/${encodeURIComponent(incident?.id)}`;

            if (['resolved', 'cancelled', 'invalid'].includes(status)){
                incidentUrl = `/responder/incident-history/${encodeURIComponent(incident.id)}`;
            }

            ul.innerHTML += `<li class="${notification.is_read ? 'bg-white' : 'bg-[#f7f8fc]'} px-5 py-5 sm:px-6">
                <div class="flex items-start gap-3 sm:gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-flag" aria-hidden="true"></i></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-bold leading-6 text-[#252a3d] sm:text-base">New incident reported</h3>
                            ${notification.is_read ? '' : '<span class="rounded-full bg-[#e5e8f3] px-2 py-0.5 text-[10px] font-bold text-[#606993]">Unread</span>'}
                        </div>
                        <p class="mt-1 break-words text-sm leading-6 text-[#697087]">${escapeHtml(incident?.incident_type?.name ?? 'Incident')} reported at ${escapeHtml(incident?.location?.name ?? 'a pinned location')}.</p>
                        <div class="mt-2 flex flex-wrap gap-x-3 gap-y-1 text-xs text-[#8c93aa]">
                            <span class="font-bold text-[#606993]">${escapeHtml(incident?.reference_code ?? 'Reference unavailable')}</span>
                            <span>${new Date(notification.created_at).toLocaleString('en-PH', { timeZone: 'Asia/Manila', month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true })}</span>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1">
                            ${incident ? `<button type="button" data-action="view" data-id="${Number(notification.id)}" data-url="${incidentUrl}" class="min-h-10 text-xs font-bold text-[#606993] hover:underline disabled:opacity-50">View incident <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i></button>` : '<span class="text-xs text-[#697087]">Incident unavailable</span>'}
                            ${notification.is_read ? '<span class="text-xs text-[#8c93aa]"><i class="fa-solid fa-check" aria-hidden="true"></i> Read</span>' : `<button type="button" data-action="read" data-id="${Number(notification.id)}" class="min-h-10 text-xs font-semibold text-[#697087] hover:text-[#606993] disabled:opacity-50">Mark as read</button>`}
                            <button type="button" data-action="delete" data-id="${Number(notification.id)}" class="ml-auto min-h-10 text-xs font-semibold text-red-600 hover:underline disabled:opacity-50">Delete</button>
                        </div>
                    </div>
                </div>
            </li>`;
        });
    }

    function updateUnreadCount(count){
        unreadCount = count;
        document.querySelectorAll('[data-notification-unread-count]').forEach(element => element.textContent = count);
        document.querySelectorAll('[data-notification-indicator]').forEach(element => {
            element.classList.toggle('hidden', count === 0);
            element.classList.toggle('flex', count > 0);
        });
        markAllButton.disabled = count === 0 || isUpdating;
    }

    // All changes go through authenticated routes; the server checks notification ownership.
    async function updateNotification(url, method){
        let response = await fetch(url, {
            method: method,
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
        });

        let data = await response.json();

        if (!response.ok || !data.success){
            throw new Error(data.message || 'Unable to update notifications.');
        }

        return data;
    }

    ul.addEventListener('click', async (e) => {
        let button = e.target.closest('button[data-action]');

        if (!button || isUpdating){
            return;
        }

        isUpdating = true;
        ul.querySelectorAll('button').forEach(element => element.disabled = true);
        markAllButton.disabled = true;

        try{
            let action = button.dataset.action;
            let id = button.dataset.id;

            if (action === 'delete'){
                let result = await Swal.fire({ icon: 'warning', title: 'Delete this notification?', text: 'The incident itself will stay in the system.', showCancelButton: true, confirmButtonText: 'Delete' });

                if (!result.isConfirmed){
                    return;
                }

                let data = await updateNotification(`/responder/notifications/${id}`, 'DELETE');
                updateUnreadCount(data.unread_count);
            } else {
                let data = await updateNotification(`/responder/notifications/${id}/read`, 'PATCH');
                updateUnreadCount(data.unread_count);

                if (action === 'view'){
                    window.location.assign(button.dataset.url);
                    return;
                }
            }

            await fetchNotifications(currentPage);
        }
        catch(e){
            console.error(e);
            Swal.fire({ icon: 'error', title: 'Notification not updated', text: e.message });
        }
        finally{
            isUpdating = false;
            ul.querySelectorAll('button').forEach(element => element.disabled = false);
            markAllButton.disabled = unreadCount === 0;
        }
    });

    markAllButton.addEventListener('click', async () => {
        if (isUpdating){
            return;
        }

        isUpdating = true;
        markAllButton.disabled = true;

        try{
            await updateNotification('/responder/notifications/read-all', 'PATCH');
            updateUnreadCount(0);
            await fetchNotifications(currentPage);
        }
        catch(e){
            console.error(e);
            Swal.fire({ icon: 'error', title: 'Notifications not updated', text: e.message });
        }
        finally{
            isUpdating = false;
            markAllButton.disabled = unreadCount === 0;
        }
    });

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            filter = button.dataset.filter;
            filterButtons.forEach(element => {
                let selected = element.dataset.filter === filter;
                element.setAttribute('aria-pressed', selected);
                element.classList.toggle('bg-[#606993]', selected);
                element.classList.toggle('text-white', selected);
                element.classList.toggle('text-[#697087]', !selected);
            });
            fetchNotifications(1);
        });
    });

    previousButton.addEventListener('click', () => {
        if (currentPage > 1){
            fetchNotifications(currentPage - 1);
        }
    });

    nextButton.addEventListener('click', () => {
        if (currentPage < lastPage){
            fetchNotifications(currentPage + 1);
        }
    });

    document.querySelector('#notifications-retry').addEventListener('click', () => fetchNotifications(currentPage));

    function escapeHtml(value){
        let text = document.createElement('span');
        text.textContent = value ?? '';
        return text.innerHTML;
    }

    // Fetch saved records again when a live push arrives.
    document.addEventListener('incident-notification-received', () => {
        fetchNotifications(1);
    });

    fetchNotifications();
}
