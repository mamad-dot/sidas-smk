document.addEventListener('DOMContentLoaded', function() {
    const uploadModal = document.getElementById('upload-modal');
    const openModalBtn = document.getElementById('btn-upload-document');
    const closeModalBtn = uploadModal.querySelector('.close-button');
    const cancelBtn = document.getElementById('cancel-upload-btn');
    const uploadForm = document.getElementById('upload-form');
    const tableBody = document.getElementById('document-table-body');

    // --- Modal Logic ---
    const openModal = () => {
        uploadForm.reset();
        uploadModal.style.display = 'flex';
    };

    const closeModal = () => {
        uploadModal.style.display = 'none';
    };

    if (openModalBtn) {
        openModalBtn.addEventListener('click', openModal);
    }
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', closeModal);
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeModal);
    }
    window.addEventListener('click', (event) => {
        if (event.target == uploadModal) {
            closeModal();
        }
    });

    // --- CRUD Logic ---

    // Form Submission (Upload)
    uploadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('action', 'upload_document');

        fetch('php/actions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengunggah file.');
        });
    });

    // Delete button click
    if (tableBody) {
        tableBody.addEventListener('click', function(e) {
            const deleteButton = e.target.closest('.btn-delete');
            if (!deleteButton) return;

            const row = deleteButton.closest('tr');
            const id = row.dataset.id;

            if (confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) {
                const formData = new FormData();
                formData.append('action', 'delete_document');
                formData.append('id', id);

                fetch('php/actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        row.remove();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal menghapus dokumen.');
                });
            }
        });
    }
});