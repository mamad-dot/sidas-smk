document.addEventListener('DOMContentLoaded', function () {
    const importBtn = document.querySelector('.btn-import');
    const importModal = document.getElementById('import-modal');
    const closeModal = document.querySelector('.close-button');
    const importForm = document.getElementById('import-form');
    const importFile = document.getElementById('import-file');

    if (importBtn) {
        importBtn.addEventListener('click', (e) => {
            e.preventDefault();
            importModal.style.display = 'block';
        });
    }

    if (closeModal) {
        closeModal.addEventListener('click', () => {
            importModal.style.display = 'none';
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target == importModal) {
            importModal.style.display = 'none';
        }
    });

    if (importForm) {
        importForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const file = importFile.files[0];
            if (!file) {
                alert('Pilih file Excel untuk diimpor.');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'import_excel');
            formData.append('import_file', file);

            fetch('php/actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Coba untuk mendapatkan response sebagai teks terlebih dahulu
                return response.text().then(text => {
                    try {
                        // Coba parsing sebagai JSON
                        const data = JSON.parse(text);
                        if (data.success) {
                            alert('Data berhasil diimpor!');
                            window.location.reload();
                        } else {
                            // Tampilkan pesan error dari server jika ada
                            alert('Terjadi kesalahan: ' + data.message);
                        }
                    } catch (err) {
                        // Jika parsing JSON gagal, berarti response adalah error PHP
                        // Tampilkan seluruh response text untuk debugging
                        console.error("Server response is not valid JSON:", text);
                        // Tampilkan pesan error yang lebih informatif
                        const errorMessage = "Terjadi kesalahan pada server. Silakan cek konsol browser (F12) untuk detail teknis.\n\nServer Response:\n" + text.substring(0, 500); // Tampilkan sebagian dari error
                        alert(errorMessage);
                    }
                });
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                alert('Terjadi kesalahan jaringan saat mencoba mengimpor data.');
            });
        });
    }
});