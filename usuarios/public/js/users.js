document.addEventListener('DOMContentLoaded', () => {
    const tableLoader = document.getElementById('tableLoader');
    const usersTable = document.getElementById('usersTable');
    const usersTbody = document.getElementById('usersTbody');

    const modal = document.getElementById('userModal');
    const modalTitle = document.getElementById('modalTitle');
    const closeModal = document.getElementById('closeModal');
    const btnNuevoUsuario = document.getElementById('btnNuevoUsuario');

    const userForm = document.getElementById('userForm');
    const userId = document.getElementById('userId');
    const userName = document.getElementById('userName');
    const userEmailInput = document.getElementById('userEmail');
    const userPassword = document.getElementById('userPassword');
    const passwordHelp = document.getElementById('passwordHelp');
    const btnSave = document.getElementById('btnSave');

    loadUsers();

    function openModal() {
        modal.classList.add('active');
    }

    function closeModalFn() {
        modal.classList.remove('active');
    }

    function resetForm() {
        userForm.reset();
        userId.value = '';
        userPassword.required = true;
        passwordHelp.style.display = 'none';
        modalTitle.textContent = 'Nuevo Usuario';
    }

    btnNuevoUsuario.addEventListener('click', () => {
        resetForm();
        openModal();
    });

    closeModal.addEventListener('click', closeModalFn);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModalFn();
        }
    });

    async function loadUsers() {
        usersTable.classList.add('hidden');
        tableLoader.classList.remove('hidden');

        try {
            const response = await fetch(`${BASE_URL}/users/apiIndex`);
            const result = await response.json();

            if (result.success) {
                renderUsers(result.data);
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (error) {
            Swal.fire('Error', 'No se pudo cargar la lista de usuarios', 'error');
        } finally {
            tableLoader.classList.add('hidden');
            usersTable.classList.remove('hidden');
        }
    }

    function renderUsers(users) {
        usersTbody.innerHTML = '';

        if (!users || users.length === 0) {
            usersTbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay usuarios registrados</td></tr>';
            return;
        }

        users.forEach(user => {
            const tr = document.createElement('tr');
            const deleteBtn = user.id == CURRENT_USER_ID
                ? ''
                : `<button class="btn btn-danger btn-sm" onclick="deleteUser(${user.id})">Eliminar</button>`;

            tr.innerHTML = `
                <td>${user.id}</td>
                <td>${escapeHtml(user.name)}</td>
                <td>${escapeHtml(user.email)}</td>
                <td>${escapeHtml(user.created_at ?? '')}</td>
                <td class="actions">
                    <button class="btn btn-info btn-sm" onclick="editUser(${user.id})">Editar</button>
                    ${deleteBtn}
                </td>
            `;
            usersTbody.appendChild(tr);
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    window.editUser = async function (id) {
        try {
            const response = await fetch(`${BASE_URL}/users/apiShow/${id}`);
            const result = await response.json();

            if (result.success) {
                const user = result.data;
                userId.value = user.id;
                userName.value = user.name;
                userEmailInput.value = user.email;

                userPassword.value = '';
                userPassword.required = false;
                passwordHelp.style.display = 'block';

                modalTitle.textContent = 'Editar Usuario';
                openModal();
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (error) {
            Swal.fire('Error', 'No se pudo cargar el usuario', 'error');
        }
    };

    window.deleteUser = function (id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: '¡No podrás revertir esto!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch(`${BASE_URL}/users/apiDelete/${id}`, {
                        method: 'POST'
                    });
                    const resData = await response.json();

                    if (resData.success) {
                        Swal.fire('¡Eliminado!', resData.message, 'success');
                        loadUsers();
                    } else {
                        Swal.fire('Error', resData.message, 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'Ocurrió un error al eliminar', 'error');
                }
            }
        });
    };

    userForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const id = userId.value;
        const name = userName.value.trim();
        const email = userEmailInput.value.trim();
        const password = userPassword.value;

        const data = { name, email, password };
        const url = id ? `${BASE_URL}/users/apiUpdate/${id}` : `${BASE_URL}/users/apiStore`;

        const originalText = btnSave.textContent;
        btnSave.textContent = 'Guardando...';
        btnSave.disabled = true;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await response.json();

            if (result.success) {
                closeModalFn();
                Swal.fire('¡Éxito!', result.message, 'success');
                loadUsers();
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (error) {
            Swal.fire('Error', 'Ocurrió un error en la solicitud', 'error');
        } finally {
            btnSave.textContent = originalText;
            btnSave.disabled = false;
        }
    });
});
