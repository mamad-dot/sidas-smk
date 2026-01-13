document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('user-modal');
    const btnAddUser = document.getElementById('btn-add-user');
    const closeModal = modal.querySelector('.close-button');
    const cancelBtn = document.getElementById('cancel-btn');
    const userForm = document.getElementById('user-form');
    const modalTitle = document.getElementById('modal-title');
    const tableBody = document.getElementById('user-table-body');

    // Function to open modal
    const openModal = (title, data = {}) => {
        modalTitle.textContent = title;
        userForm.reset();
        document.getElementById('user-id').value = data.id || '';
        document.getElementById('username').value = data.username || '';
        document.getElementById('nama').value = data.nama || '';
        document.getElementById('role').value = data.role || 'Staf';
        document.getElementById('username').readOnly = !!data.id; // Disable username editing for existing users
        modal.style.display = 'block';
    };

    // Function to close modal
    const close = () => {
        modal.style.display = 'none';
    };

    // Event listeners
    btnAddUser.addEventListener('click', () => openModal('Tambah User'));
    closeModal.addEventListener('click', close);
    cancelBtn.addEventListener('click', close);
    window.addEventListener('click', (e) => {
        if (e.target == modal) {
            close();
        }
    });

    // Handle form submission
    userForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const userId = formData.get('id');
        const action = userId ? 'update_user' : 'add_user';
        formData.append('action', action);

        fetch('php/actions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // Handle table actions (edit/delete)
    tableBody.addEventListener('click', function (e) {
        const target = e.target.closest('button');
        if (!target) return;

        const row = target.closest('tr');
        const userId = row.dataset.id;

        if (target.classList.contains('btn-edit')) {
            fetch('php/actions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=get_user&id=${userId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    openModal('Edit User', data.data);
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }

        if (target.classList.contains('btn-delete')) {
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                fetch('php/actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=delete_user&id=${userId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        row.remove();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
    });
});