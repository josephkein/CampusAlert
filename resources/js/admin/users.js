if (document.querySelector('#users-management')) {

    const searchInput = document.querySelector('#admin-user-search');
    const roleFilter = document.querySelector('#admin-user-role');
    const previousButton = document.querySelector('#admin-user-previous');
    const nextButton = document.querySelector('#admin-user-next');
    const tbody = document.querySelector('#users-tbody');
    const addUserModal = document.querySelector('#add-user-modal');
    const editUserModal = document.querySelector('#edit-user-modal');
    const addForm = document.querySelector('#add-user-form');
    const editForm = document.querySelector('#edit-user-form');
    const addSaveButton = document.querySelector('#add-user-save');
    const editSaveButton = document.querySelector('#edit-user-save');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const currentUserId = Number(document.querySelector('#users-management').dataset.currentUserId);
    let current_page = 1;
    let last_page = 1;
    let users = [];
    let selectedUserId = null;
    let deletingUser = false;
    let requestNumber = 0;
    let timer;

    function escapeHtml(value) {
        let text = document.createElement('span');
        text.textContent = value ?? '';
        return text.innerHTML;
    }

    async function fetchUsers(page) {
        const thisRequest = ++requestNumber;
        previousButton.disabled = true;
        nextButton.disabled = true;

        let params = new URLSearchParams();
        params.set('role', roleFilter.value);
        params.set('search', searchInput.value.trim());
        params.set('page', page);

        try{
            const response = await fetch('/admin/users?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            // Ignore an older response if another filter request has started.
            if (thisRequest !== requestNumber) return;

            if (!response.ok){
                throw new Error(data.message || 'Unable to load users.');
            }

            // Deleting the last row on a page can remove that page.
            if (data.current_page > data.last_page){
                await fetchUsers(data.last_page);
                return;
            }

            current_page = data.current_page;
            last_page = data.last_page;
            users = data.data;
            renderUsers();

            document.querySelector('#admin-user-summary').innerHTML = `Showing <span class="font-bold text-[#252a3d]">${ data.from ?? 0 }&ndash;${ data.to ?? 0 }</span> of <span class="font-bold text-[#252a3d]">${ data.total}</span> records`;
        }
        catch(error){
            if (thisRequest !== requestNumber) return;
            console.error(error);
            document.querySelector('#admin-user-summary').textContent = 'Unable to refresh users.';
            Swal.fire({ icon: 'error', title: 'Users unavailable', text: error.message });
        }
        finally{
            if (thisRequest === requestNumber){
                previousButton.disabled = current_page <= 1;
                nextButton.disabled = current_page >= last_page;
            }
        }
    }

    function renderUsers() {
        tbody.innerHTML = '';

        if (users.length === 0){
            tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-10 text-center text-[#697087]">No users found.</td></tr>';
            return;
        }

        users.forEach(user => {
            let firstName = user.first_name ?? '';
            let lastName = user.last_name ?? '';
            let initials = firstName.charAt(0).toUpperCase() + lastName.charAt(0).toUpperCase();
            let role = user.role === 'admin' ? 'Administrator' : 'Responder';
            let userId = Number(user.id);
            let date = new Date(user.created_at).toLocaleDateString('en-US', {
                month: 'short', day: 'numeric', year: 'numeric', timeZone: 'Asia/Manila',
            });

            tbody.innerHTML += `
                <tr class="align-top transition hover:bg-[#fffaf4]">
                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-xs font-bold text-[#606993]">${escapeHtml(initials)}</span><div><p class="font-bold text-[#252a3d]">${escapeHtml(firstName + ' ' + lastName)}</p><p class="mt-1 text-xs text-[#8c93aa]">${escapeHtml(role)}</p></div></div></td>
                    <td class="px-6 py-4 text-[#697087]">${escapeHtml(user.email)}</td>
                    <td class="px-6 py-4"><span class="inline-flex rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">${escapeHtml(role)}</span></td>
                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">${escapeHtml(date)}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" onclick="openEditUserModal(${userId})" aria-label="Edit user" title="Edit user" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                            </button>
                            <button type="button" onclick="deleteUser(${userId})" ${userId === currentUserId ? 'disabled' : ''} aria-label="Delete user" title="${userId === currentUserId ? 'You cannot delete your own account' : 'Delete user'}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#f0d9dc] text-sm text-[#b14c56] transition hover:border-[#b14c56] hover:bg-[#fceced] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#b14c56] disabled:cursor-not-allowed disabled:opacity-40">
                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                            </button>
                        </div>
                    </td>
                </tr>`;
        });
    }

    document.querySelector('#add-user-button').addEventListener('click', function () {
        if (addSaveButton.disabled) return;
        addForm.reset();
        addUserModal.showModal();
    });

    // Inline onclick buttons need these functions on window.
    window.openEditUserModal = function (userId) {
        if (editSaveButton.disabled) return;
        let user = users.find(user => user.id === userId);
        if (!user) return;

        selectedUserId = user.id;
        editForm.reset();
        editForm.action = '/admin/users/' + user.id;
        document.querySelector('#edit-user-first-name').value = user.first_name;
        document.querySelector('#edit-user-last-name').value = user.last_name;
        document.querySelector('#edit-user-email').value = user.email;
        document.querySelector('#edit-user-role').value = user.role;
        editUserModal.showModal();
    };

    addForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (addSaveButton.disabled) return;

        const originalContent = addSaveButton.innerHTML;
        addSaveButton.disabled = true;
        addSaveButton.textContent = 'Adding...';

        try{
            const response = await fetch(addForm.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: new FormData(addForm),
            });
            const data = await response.json();

            if (!response.ok){
                let message = data.errors ? Object.values(data.errors).flat().join('\n') : data.message;
                throw new Error(message || 'Unable to add user.');
            }

            addUserModal.close();
            addForm.reset();
            await Swal.fire({ icon: 'success', title: 'User added', text: data.message, timer: 1500, showConfirmButton: false });
            clearTimeout(timer);
            searchInput.value = '';
            roleFilter.value = '';
            await fetchUsers(1);
        }
        catch(error){
            console.error(error);
            // Keep alerts inside the open dialog so they appear above it.
            await Swal.fire({ target: addUserModal.open ? addUserModal : document.body, icon: 'error', title: 'User not added', text: error.message });
        }
        finally{
            addSaveButton.disabled = false;
            addSaveButton.innerHTML = originalContent;
        }
    });

    editForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (editSaveButton.disabled || selectedUserId === null) return;

        const originalContent = editSaveButton.innerHTML;
        editSaveButton.disabled = true;
        editSaveButton.textContent = 'Saving...';

        try{
            const response = await fetch(editForm.action, {
                // FormData includes Blade's _method=PATCH field.
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: new FormData(editForm),
            });
            const data = await response.json();

            if (!response.ok){
                let message = data.errors ? Object.values(data.errors).flat().join('\n') : data.message;
                throw new Error(message || 'Unable to update user.');
            }

            editUserModal.close();
            editForm.reset();
            selectedUserId = null;
            await Swal.fire({ icon: 'success', title: 'User updated', text: data.message, timer: 1500, showConfirmButton: false });
            await fetchUsers(current_page);
        }
        catch(error){
            console.error(error);
            await Swal.fire({ target: editUserModal.open ? editUserModal : document.body, icon: 'error', title: 'User not updated', text: error.message });
        }
        finally{
            editSaveButton.disabled = false;
            editSaveButton.innerHTML = originalContent;
        }
    });

    window.deleteUser = async function (userId) {
        if (deletingUser || userId === currentUserId) return;
        let user = users.find(user => user.id === userId);
        if (!user) return;
        deletingUser = true;

        try{
            const result = await Swal.fire({
                icon: 'warning',
                title: 'Delete this user?',
                text: `This permanently deletes the account of ${user.first_name} ${user.last_name}.`,
                showCancelButton: true,
                confirmButtonText: 'Yes, delete user',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#b14c56',
                cancelButtonColor: '#606993',
                focusCancel: true,
            });

            if (!result.isConfirmed) return;

            Swal.fire({ title: 'Deleting user...', allowOutsideClick: false, allowEscapeKey: false, didOpen: () => Swal.showLoading() });
            const response = await fetch('/admin/users/' + userId, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            });
            const data = await response.json();

            if (!response.ok){
                throw new Error(data.message || 'Unable to delete user.');
            }

            await Swal.fire({ icon: 'success', title: 'User deleted', text: data.message, timer: 1500, showConfirmButton: false });
            await fetchUsers(current_page);
        }
        catch(error){
            console.error(error);
            await Swal.fire({ icon: 'error', title: 'User not deleted', text: error.message });
        }
        finally{
            deletingUser = false;
        }
    };

    searchInput.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(() => fetchUsers(1), 300);
    });

    roleFilter.addEventListener('change', function () {
        clearTimeout(timer);
        fetchUsers(1);
    });

    previousButton.addEventListener('click', function () {
        if (current_page > 1) fetchUsers(current_page - 1);
    });

    nextButton.addEventListener('click', function () {
        if (current_page < last_page) fetchUsers(current_page + 1);
    });

    fetchUsers(1);
}