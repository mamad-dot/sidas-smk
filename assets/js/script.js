document.addEventListener('DOMContentLoaded', function () {
    // Sidebar Toggle for Mobile
    const menuToggler = document.querySelector('.menu-toggler');
    const sidebar = document.querySelector('.sidebar');

    if (menuToggler && sidebar) {
        menuToggler.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }

    document.addEventListener('click', function (event) {
        if (sidebar && sidebar.classList.contains('open')) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggler = menuToggler.contains(event.target);

            if (!isClickInsideSidebar && !isClickOnToggler) {
                sidebar.classList.remove('open');
            }
        }
    });

    // Active Sidebar Menu
    const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            // e.preventDefault(); // Uncomment if you want to handle navigation with JS
            sidebarLinks.forEach(l => l.parentElement.classList.remove('active'));
            this.parentElement.classList.add('active');
        });
    });

    // Modal Logic
    const modal = document.getElementById('add-student-modal');
    const addStudentBtn = document.getElementById('add-student-btn');
    const closeButton = document.querySelector('.close-button');

    if (modal && addStudentBtn && closeButton) {
        addStudentBtn.onclick = function () {
            modal.style.display = 'block';
        }
        closeButton.onclick = function () {
            modal.style.display = 'none';
        }
        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    }

    // Handle Form Submission (Add Student)
    const addStudentForm = document.getElementById('add-student-form');
    if (addStudentForm) {
        addStudentForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const nis = document.getElementById('nis').value;
            const nama = document.getElementById('nama').value;
            const kelas = document.getElementById('kelas').value;
            const status = document.getElementById('status').value;
            
            // For now, just log it and add to table. Later, this will be a PHP call.
            console.log({ nis, nama, kelas, status });
            
            const tableBody = document.getElementById('student-table-body');
            const newRow = tableBody.insertRow(0);
            
            let statusClass = '';
            if (status === 'Aktif') statusClass = 'active';
            if (status === 'Pindah') statusClass = 'moved';
            if (status === 'Lulus') statusClass = 'graduated';

            newRow.innerHTML = `
                <td>${nis}</td>
                <td>${nama}</td>
                <td>${kelas}</td>
                <td><span class="status ${statusClass}">${status}</span></td>
            `;

            modal.style.display = 'none';
            this.reset();
            alert('Siswa berhasil ditambahkan! (Data belum tersimpan permanen)');
        });
    }

    // Live Search/Filter Logic
    const searchInput = document.getElementById('search-input');
    const searchBy = document.getElementById('search-by');
    const studentTableBody = document.getElementById('student-table-body');

    if (searchInput && studentTableBody) {
        searchInput.addEventListener('keyup', function () {
            const searchTerm = this.value.toLowerCase();
            const filterBy = searchBy.value; // 'nama' or 'nis'
            const rows = studentTableBody.getElementsByTagName('tr');

            Array.from(rows).forEach(row => {
                const nisCell = row.cells[0];
                const nameCell = row.cells[1];
                let cellToSearch = filterBy === 'nama' ? nameCell : nisCell;
                
                if (cellToSearch) {
                    const cellText = cellToSearch.textContent || cellToSearch.innerText;
                    if (cellText.toLowerCase().indexOf(searchTerm) > -1) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    }
    
    // Placeholder alerts for other buttons
    document.getElementById('import-excel-btn')?.addEventListener('click', () => alert('Fitur "Import Data Excel" sedang dalam pengembangan.'));
    document.getElementById('view-all-btn')?.addEventListener('click', (e) => {
        e.preventDefault();
        alert('Fitur "Lihat Semua" akan menampilkan halaman daftar siswa lengkap.');
    });
    document.querySelectorAll('.download-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            alert('Fitur unduh dokumen sedang dalam pengembangan.');
        });
    });
});

    // Profile dropdown
    const profileDropdown = document.querySelector('.profile-dropdown');
    if (profileDropdown) {
        profileDropdown.addEventListener('click', function (event) {
            this.classList.toggle('active');
            event.stopPropagation();
        });
    }

    // Close dropdown when clicking outside
    window.addEventListener('click', function (e) {
        if (!profileDropdown.contains(e.target)) {
            profileDropdown.classList.remove('active');
        }
    });