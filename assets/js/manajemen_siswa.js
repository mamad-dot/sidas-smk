document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('student-modal');
    const addStudentBtn = document.getElementById('btn-add-student');
    const closeButton = modal.querySelector('.close-button');
    const studentForm = document.getElementById('student-form');
    const modalTitle = document.getElementById('modal-title');
    const studentIdField = document.getElementById('student-id');
    const tableBody = document.getElementById('student-table-body');
    const cancelBtn = document.getElementById('cancel-btn');

    // --- Modal Logic ---
    const openModal = (title = 'Tambah Siswa', student = null) => {
        modalTitle.textContent = title;
        studentForm.reset();
        studentIdField.value = '';

        if (student) {
            studentIdField.value = student.id;
            document.getElementById('nis').value = student.nis;
            document.getElementById('nama').value = student.nama;
            document.getElementById('kelas').value = student.kelas;
            if (student.tanggal_lahir) {
                document.getElementById('tanggal_lahir').value = student.tanggal_lahir;
            }
            document.getElementById('alamat').value = student.alamat;
            document.getElementById('status').value = student.status;
        }
        modal.style.display = 'flex';
    };

    const closeModal = () => {
        modal.style.display = 'none';
    };

    if (addStudentBtn) {
        addStudentBtn.addEventListener('click', () => openModal());
    }
    if (closeButton) {
        closeButton.addEventListener('click', closeModal);
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeModal);
    }
    window.addEventListener('click', (event) => {
        if (event.target == modal) {
            closeModal();
        }
    });

    // --- CRUD Logic ---

    // Form Submission (Add/Update) with Enhanced Error Handling
    studentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const studentId = studentIdField.value;
        
        const action = studentId ? 'update_student' : 'add_student';
        formData.append('action', action);

        fetch('php/actions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            // Clone the response to be able to read it twice
            const clonedResponse = response.clone();
            // Try to parse as JSON, if it fails, read as text
            return response.json().catch(() => {
                return clonedResponse.text().then(text => {
                    throw new Error('Respons server tidak valid. Isi respons:\n\n' + text);
                });
            });
        })
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Operasi Gagal: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            alert('Terjadi Kesalahan Kritis: ' + error.message);
        });
    });

    // Edit and Delete button clicks
    if (tableBody) {
        tableBody.addEventListener('click', function(e) {
            const target = e.target;
            const actionButton = target.closest('.btn-action');

            if (!actionButton) return;

            const row = target.closest('tr');
            const id = row.dataset.id;

            // Edit button
            if (actionButton.classList.contains('btn-edit')) {
                const formData = new FormData();
                formData.append('action', 'get_student');
                formData.append('id', id);

                fetch('php/actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        openModal('Edit Data Siswa', data.data);
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal mengambil data siswa.');
                });
            }

            // Delete button
            if (actionButton.classList.contains('btn-delete')) {
                if (confirm('Apakah Anda yakin ingin menghapus siswa ini?')) {
                    const formData = new FormData();
                    formData.append('action', 'delete_student');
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
                        alert('Gagal menghapus data siswa.');
                    });
                }
            }
        });
    }
});