document.addEventListener('DOMContentLoaded', function() {
    
    //==================================================
    // LOGIKA UNTUK HIDE/SHOW SIDEBAR NAVIGASI
    //==================================================
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const mainContainer = document.querySelector('.container');

    if (sidebarToggle && mainContainer) {
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            mainContainer.classList.add('sidebar-collapsed');
        }
        sidebarToggle.addEventListener('click', () => {
            mainContainer.classList.toggle('sidebar-collapsed');
            const isCollapsed = mainContainer.classList.contains('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        });
    }
    
    //==================================================
    // LOGIKA MODAL PEMBAYARAN & KOREKSI IURAN (SATUAN)
    //==================================================
    const iuranModal = document.getElementById('iuranModal');
    if (iuranModal) {
        const span = iuranModal.querySelector('.close-button');
        const openModalButtons = document.querySelectorAll('.open-modal-bayar');
        const editLinks = document.querySelectorAll('.edit-link');
        const modalTitle = document.getElementById('modalTitle');
        const modalAction = document.getElementById('modalAction');
        const modalIdWarga = document.getElementById('modalIdWarga');
        const modalBulan = document.getElementById('modalBulan');
        const modalTahun = document.getElementById('modalTahun');
        const modalIdIuran = document.getElementById('modalIdIuran');
        const modalIdTransaksi = document.getElementById('modalIdTransaksi');
        const modalNamaWarga = document.getElementById('modalNamaWarga');
        const modalBulanTahun = document.getElementById('modalBulanTahun');
        const modalTanggalBayar = document.getElementById('modalTanggalBayar');
        const modalJumlahBayar = document.getElementById('modalJumlahBayar');

        const openIuranModal = () => { iuranModal.style.display = 'block'; }
        const closeIuranModal = () => { iuranModal.style.display = 'none'; }

        openModalButtons.forEach(button => {
            button.addEventListener('click', function() {
                modalTitle.innerText = "Form Pembayaran Iuran";
                modalAction.value = "bayar";
                modalIdWarga.value = this.dataset.id_warga;
                modalNamaWarga.innerText = this.dataset.nama_warga;
                modalBulan.value = this.dataset.bulan;
                modalTahun.value = this.dataset.tahun;
                modalBulanTahun.innerText = this.dataset.bulan_tahun;
                modalJumlahBayar.value = this.dataset.nominal_iuran;
                modalTanggalBayar.valueAsDate = new Date();
                modalIdIuran.value = '';
                modalIdTransaksi.value = '';
                openIuranModal();
            });
        });

        editLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                modalTitle.innerText = "Form Koreksi Iuran";
                modalAction.value = "koreksi";
                modalIdIuran.value = this.dataset.id_iuran;
                modalIdTransaksi.value = this.dataset.id_transaksi;
                modalNamaWarga.innerText = this.dataset.nama_warga;
                modalBulanTahun.innerText = this.dataset.bulan_tahun;
                modalTanggalBayar.value = this.dataset.tanggal;
                modalJumlahBayar.value = this.dataset.jumlah;
                modalIdWarga.value = '';
                modalBulan.value = '';
                modalTahun.value = '';
                openIuranModal();
            });
        });

        if(span) { span.addEventListener('click', closeIuranModal); }
    }

    //==================================================
    // LOGIKA MODAL DATA WARGA
    //==================================================
    const wargaModal = document.getElementById('wargaModal');
    if (wargaModal) {
        const openTambahWargaButton = document.getElementById('openModalTambahWarga');
        const openEditWargaButtons = document.querySelectorAll('.open-modal-edit-warga');
        const closeModalWargaButton = wargaModal.querySelector('.close-button');
        const modalTitle = wargaModal.querySelector('#wargaModalTitle');
        const modalAction = wargaModal.querySelector('#wargaModalAction');
        const modalButton = wargaModal.querySelector('#wargaModalButton');
        const form = wargaModal.querySelector('form');
        const modalIdWarga = document.getElementById('modalIdWarga');
        const modalNama = document.getElementById('modalNamaWarga');
        const modalAlamat = document.getElementById('modalAlamat');
        const modalIuran = document.getElementById('modalNominalIuran');
        const modalStatus = document.getElementById('modalStatusWarga');

        const openWargaModal = () => { wargaModal.style.display = 'block'; }
        const closeWargaModal = () => { wargaModal.style.display = 'none'; }
        
        if (openTambahWargaButton) {
            openTambahWargaButton.addEventListener('click', function() {
                form.reset();
                modalTitle.innerText = "Form Tambah Warga";
                modalAction.value = "tambah";
                modalButton.innerText = "Tambah Warga";
                modalIdWarga.value = "";
                modalStatus.value = "aktif";
                openWargaModal();
            });
        }

        openEditWargaButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                modalTitle.innerText = "Form Ubah Data Warga";
                modalAction.value = "ubah";
                modalButton.innerText = "Simpan Perubahan";
                modalIdWarga.value = this.dataset.id;
                modalNama.value = this.dataset.nama;
                modalAlamat.value = this.dataset.alamat;
                modalIuran.value = this.dataset.iuran;
                modalStatus.value = this.dataset.status;
                openWargaModal();
            });
        });
        
        if (closeModalWargaButton) { closeModalWargaButton.addEventListener('click', closeWargaModal); }
    }
    
    //==================================================
    // LOGIKA MODAL TRANSAKSI
    //==================================================
    const transaksiModal = document.getElementById('transaksiModal');
    if (transaksiModal) {
        const openTambahTransaksiButton = document.getElementById('openModalTambahTransaksi');
        const openEditTransaksiButtons = document.querySelectorAll('.open-modal-edit-transaksi');
        const closeModalTransaksiButton = transaksiModal.querySelector('.close-button');
        const form = transaksiModal.querySelector('#formTransaksi');
        
        const openTransaksiModal = () => { transaksiModal.style.display = 'block'; }
        const closeTransaksiModal = () => { transaksiModal.style.display = 'none'; }
        const modalIdKategori = document.getElementById('modalIdKategori');
        const modalJenis = document.getElementById('modalJenis');

        if (modalIdKategori && modalJenis) {
            modalIdKategori.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value !== "" && selectedOption.dataset.jenis) {
                    const jenis = selectedOption.dataset.jenis;
                    modalJenis.value = jenis;
                    modalJenis.dispatchEvent(new Event('change'));
                }
            });
        }
        
        if (openTambahTransaksiButton) {
            openTambahTransaksiButton.addEventListener('click', function() {
                const modalTitle = transaksiModal.querySelector('#transaksiModalTitle');
                const modalAction = transaksiModal.querySelector('#transaksiModalAction');
                const modalButton = transaksiModal.querySelector('#transaksiModalButton');
                const tanggalInput = transaksiModal.querySelector('#modalTanggal');
                const jenisInput = transaksiModal.querySelector('#modalJenis');
                const labelPihakKedua = document.getElementById('labelPihakKedua');

                form.reset();
                modalTitle.innerText = "Form Tambah Transaksi Baru";
                modalAction.value = "tambah";
                modalButton.innerText = "Simpan Transaksi";
                tanggalInput.valueAsDate = new Date();
                
                if (labelPihakKedua && jenisInput) {
                    if (jenisInput.value === 'debit') {
                        labelPihakKedua.textContent = 'Diterima Dari (Pihak Pembayar)';
                    } else {
                        labelPihakKedua.textContent = 'Dibayarkan Kepada (Pihak Penerima)';
                    }
                }
                openTransaksiModal();
            });
        }

        openEditTransaksiButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const modalTitle = transaksiModal.querySelector('#transaksiModalTitle');
                const modalAction = transaksiModal.querySelector('#transaksiModalAction');
                const modalButton = transaksiModal.querySelector('#transaksiModalButton');
                const modalIdTransaksi = document.getElementById('modalIdTransaksi');
                const modalExistingPathBukti = document.getElementById('modalExistingPathBukti');
                const buktiPreviewContainer = document.getElementById('bukti-preview-container');
                const modalIdKategori = document.getElementById('modalIdKategori');
                const tanggalInput = transaksiModal.querySelector('#modalTanggal');
                const keteranganInput = transaksiModal.querySelector('#modalKeterangan');
                const jenisInput = transaksiModal.querySelector('#modalJenis');
                const jumlahInput = transaksiModal.querySelector('#modalJumlah');
                const pihakKeduaInput = document.getElementById('modalPihakKedua');
                const labelPihakKedua = document.getElementById('labelPihakKedua');

                form.reset();
                modalTitle.innerText = "Form Ubah Transaksi";
                modalAction.value = "ubah";
                modalButton.innerText = "Simpan Perubahan";

                const id = this.dataset.id;
                const pathBukti = this.dataset.path_bukti;

                modalIdTransaksi.value = id;
                modalExistingPathBukti.value = pathBukti;
                modalIdKategori.value = this.dataset.id_kategori;
                tanggalInput.value = this.dataset.tanggal;
                keteranganInput.value = this.dataset.keterangan;
                jenisInput.value = this.dataset.jenis;
                jumlahInput.value = this.dataset.jumlah;
                pihakKeduaInput.value = this.dataset.pihak_kedua;
                
                if (labelPihakKedua && jenisInput) {
                    if (jenisInput.value === 'debit') {
                        labelPihakKedua.textContent = 'Diterima Dari (Pihak Pembayar)';
                    } else {
                        labelPihakKedua.textContent = 'Dibayarkan Kepada (Pihak Penerima)';
                    }
                }

                if(buktiPreviewContainer) {
                    buktiPreviewContainer.innerHTML = "";
                    if (pathBukti) {
                        const buktiLink = document.createElement('a');
                        buktiLink.href = pathBukti;
                        buktiLink.target = '_blank';
                        buktiLink.innerText = 'Lihat Bukti Saat Ini';
                        buktiLink.style.marginRight = '15px';

                        const hapusButton = document.createElement('a');
                        hapusButton.href = `actions/aksi_transaksi.php?action=hapus_bukti&id=${id}`;
                        hapusButton.innerText = 'Hapus Bukti';
                        hapusButton.className = 'btn-danger-text';
                        hapusButton.onclick = (event) => confirm('Anda yakin ingin menghapus file bukti ini?');
                        
                        buktiPreviewContainer.appendChild(buktiLink);
                        buktiPreviewContainer.appendChild(hapusButton);
                    }
                }
                
                openTransaksiModal();
            });
        });
        
        const jenisInputEvent = transaksiModal.querySelector('#modalJenis');
        if(jenisInputEvent) {
            jenisInputEvent.addEventListener('change', () => {
                const labelPihakKedua = document.getElementById('labelPihakKedua');
                if (labelPihakKedua) {
                    if (jenisInputEvent.value === 'debit') {
                        labelPihakKedua.textContent = 'Diterima Dari (Pihak Pembayar)';
                    } else {
                        labelPihakKedua.textContent = 'Dibayarkan Kepada (Pihak Penerima)';
                    }
                }
            });
        }
        
        const pilihTemplate = document.getElementById('pilihTemplate');
        if (pilihTemplate) {
            pilihTemplate.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const keteranganInput = transaksiModal.querySelector('#modalKeterangan');
                const pihakKeduaInput = document.getElementById('modalPihakKedua');
                const jenisInput = transaksiModal.querySelector('#modalJenis');
                const jumlahInput = transaksiModal.querySelector('#modalJumlah');
                const modalIdKategori = document.getElementById('modalIdKategori');
                const labelPihakKedua = document.getElementById('labelPihakKedua');

                if (selectedOption.value !== "") {
                    keteranganInput.value = selectedOption.dataset.uraian;
                    pihakKeduaInput.value = selectedOption.dataset.pihak_kedua;
                    jenisInput.value = selectedOption.dataset.jenis;
                    jumlahInput.value = selectedOption.dataset.jumlah;
                    modalIdKategori.value = selectedOption.dataset.id_kategori;
                    
                    if (labelPihakKedua) {
                        if (jenisInput.value === 'debit') {
                            labelPihakKedua.textContent = 'Diterima Dari (Pihak Pembayar)';
                        } else {
                            labelPihakKedua.textContent = 'Dibayarkan Kepada (Pihak Penerima)';
                        }
                    }
                }
            });
        }

        if(closeModalTransaksiButton) { closeModalTransaksiButton.addEventListener('click', closeTransaksiModal); }
    }

    //==================================================
    // LOGIKA MODAL TEMPLATE TRANSAKSI
    //==================================================
    const templateModal = document.getElementById('templateModal');
    if (templateModal) {
        const openTambahTemplateButton = document.getElementById('openModalTambahTemplate');
        const openEditTemplateButtons = document.querySelectorAll('.open-modal-edit-template');
        const closeModalTemplateButton = templateModal.querySelector('.close-button');
        const modalTitle = templateModal.querySelector('#templateModalTitle');
        const modalAction = templateModal.querySelector('#templateModalAction');
        const modalButton = templateModal.querySelector('#templateModalButton');
        const form = templateModal.querySelector('form');
        const modalIdTemplate = document.getElementById('modalIdTemplate');
        const modalUraian = document.getElementById('modalUraianTemplate');
        const modalPihakKedua = document.getElementById('modalPihakKeduaTemplate');
        const modalIdKategoriTemplate = document.getElementById('modalIdKategoriTemplate');
        const modalJenis = document.getElementById('modalJenisTemplate');
        const modalJumlah = document.getElementById('modalJumlahTemplate');

        const openTemplateModal = () => { templateModal.style.display = 'block'; }
        const closeTemplateModal = () => { templateModal.style.display = 'none'; }
        
        if (openTambahTemplateButton) {
            openTambahTemplateButton.addEventListener('click', function() {
                form.reset();
                modalTitle.innerText = "Form Tambah Template";
                modalAction.value = "tambah";
                modalButton.innerText = "Tambah Template";
                modalIdTemplate.value = "";
                openTemplateModal();
            });
        }

        openEditTemplateButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                modalTitle.innerText = "Form Ubah Template";
                modalAction.value = "ubah";
                modalButton.innerText = "Simpan Perubahan";
                modalIdTemplate.value = this.dataset.id;
                modalUraian.value = this.dataset.uraian;
                modalPihakKedua.value = this.dataset.pihak_kedua;
                modalIdKategoriTemplate.value = this.dataset.id_kategori;
                modalJenis.value = this.dataset.jenis;
                modalJumlah.value = this.dataset.jumlah;
                openTemplateModal();
            });
        });

        if (closeModalTemplateButton) { closeModalTemplateButton.addEventListener('click', closeTemplateModal); }
    }

    //==================================================
    // LOGIKA MODAL IURAN KHUSUS (PROGRAM)
    //==================================================
    const programModal = document.getElementById('programModal');
    if (programModal) {
        const openTambahProgramButton = document.getElementById('openModalTambahProgram');
        const openEditProgramButtons = document.querySelectorAll('.open-modal-edit-program');
        const closeModalProgramButton = programModal.querySelector('.close-button');
        const form = programModal.querySelector('form');
        const modalTitle = programModal.querySelector('#programModalTitle');
        const modalAction = programModal.querySelector('#programModalAction');
        const modalButton = programModal.querySelector('#programModalButton');
        const modalIdProgram = document.getElementById('modalIdProgram');
        const modalNamaProgram = document.getElementById('modalNamaProgram');
        const modalIdKategoriProgram = document.getElementById('modalIdKategoriProgram');
        const modalNominalProgram = document.getElementById('modalNominalProgram');

        const openProgramModal = () => { programModal.style.display = 'block'; }
        const closeProgramModal = () => { programModal.style.display = 'none'; }
        
        if (openTambahProgramButton) {
            openTambahProgramButton.addEventListener('click', function() {
                form.reset();
                modalTitle.innerText = "Form Program Iuran Baru";
                modalAction.value = "tambah_program";
                modalButton.innerText = "Buat Program";
                modalIdProgram.value = "";
                openProgramModal();
            });
        }

        openEditProgramButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                form.reset();
                modalTitle.innerText = "Form Ubah Program Iuran";
                modalAction.value = "ubah_program";
                modalButton.innerText = "Simpan Perubahan";
                modalIdProgram.value = this.dataset.id;
                modalNamaProgram.value = this.dataset.nama;
                modalIdKategoriProgram.value = this.dataset.id_kategori;
                modalNominalProgram.value = this.dataset.nominal;
                openProgramModal();
            });
        });

        if (closeModalProgramButton) { closeModalProgramButton.addEventListener('click', closeProgramModal); }
    }
    
    //==================================================
    // LOGIKA MODAL-MODAL ADMINISTRASI
    //==================================================

    const kasModal = document.getElementById('kasModal');
    if (kasModal) {
        const openTambahKasButton = document.getElementById('openModalTambahKas');
        const openEditKasButtons = document.querySelectorAll('.open-modal-edit-kas');
        const closeModalKasButton = kasModal.querySelector('.close-button');
        const modalTitle = kasModal.querySelector('#kasModalTitle');
        const modalAction = kasModal.querySelector('#kasModalAction');
        const modalButton = kasModal.querySelector('#kasModalButton');
        const form = kasModal.querySelector('form');
        const modalIdKas = document.getElementById('modalIdKas');
        const modalNamaKas = document.getElementById('modalNamaKas');
        const modalDeskripsiKas = document.getElementById('modalDeskripsiKas');
        const modalSaldoAwal = document.getElementById('modalSaldoAwal');

        const openKasModal = () => { kasModal.style.display = 'block'; }
        const closeKasModal = () => { kasModal.style.display = 'none'; }
        
        if (openTambahKasButton) {
            openTambahKasButton.addEventListener('click', function() {
                form.reset();
                modalTitle.innerText = "Form Tambah Kas Baru";
                modalAction.value = "tambah";
                modalButton.innerText = "Simpan";
                modalIdKas.value = "";
                openKasModal();
            });
        }

        openEditKasButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                modalTitle.innerText = "Form Ubah Kas";
                modalAction.value = "ubah";
                modalButton.innerText = "Simpan Perubahan";
                modalIdKas.value = this.dataset.id;
                modalNamaKas.value = this.dataset.nama;
                modalDeskripsiKas.value = this.dataset.deskripsi;
                modalSaldoAwal.value = this.dataset.saldo;
                openKasModal();
            });
        });

        if (closeModalKasButton) { closeModalKasButton.addEventListener('click', closeKasModal); }
    }

    const kategoriModal = document.getElementById('kategoriModal');
    if (kategoriModal) {
        const openTambahKategoriButton = document.getElementById('openModalTambahKategori');
        const openEditKategoriButtons = document.querySelectorAll('.open-modal-edit-kategori');
        const closeModalKategoriButton = kategoriModal.querySelector('.close-button');
        const modalTitle = kategoriModal.querySelector('#kategoriModalTitle');
        const modalAction = kategoriModal.querySelector('#kategoriModalAction');
        const modalButton = kategoriModal.querySelector('#kategoriModalButton');
        const form = kategoriModal.querySelector('form');
        const modalIdKategori = document.getElementById('modalIdKategori');
        const modalNamaKategori = document.getElementById('modalNamaKategori');
        const modalJenisKategori = document.getElementById('modalJenisKategori');
        const modalIdKasKategori = document.getElementById('modalIdKasKategori');

        const openKategoriModal = () => { kategoriModal.style.display = 'block'; }
        const closeKategoriModal = () => { kategoriModal.style.display = 'none'; }
        
        if(openTambahKategoriButton) {
            openTambahKategoriButton.addEventListener('click', function() {
                form.reset();
                modalTitle.innerText = "Form Tambah Kategori";
                modalAction.value = "tambah";
                modalButton.innerText = "Simpan";
                modalIdKategori.value = "";
                openKategoriModal();
            });
        }

        openEditKategoriButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                modalTitle.innerText = "Form Ubah Kategori";
                modalAction.value = "ubah";
                modalButton.innerText = "Simpan Perubahan";
                modalIdKategori.value = this.dataset.id;
                modalNamaKategori.value = this.dataset.nama;
                modalJenisKategori.value = this.dataset.jenis;
                modalIdKasKategori.value = this.dataset.id_kas;
                openKategoriModal();
            });
        });

        if (closeModalKategoriButton) { closeModalKategoriButton.addEventListener('click', closeKategoriModal); }
    }

    const userModal = document.getElementById('userModal');
    if (userModal) {
        const openTambahUserButton = document.getElementById('openModalTambahUser');
        const openEditUserButtons = document.querySelectorAll('.open-modal-edit-user');
        const closeModalUserButton = userModal.querySelector('.close-button');
        const modalTitle = userModal.querySelector('#userModalTitle');
        const modalAction = userModal.querySelector('#userModalAction');
        const modalButton = userModal.querySelector('#userModalButton');
        const form = userModal.querySelector('form');
        const passwordHelp = userModal.querySelector('#passwordHelp');
        const modalIdUser = document.getElementById('modalIdUser');
        const modalUsername = document.getElementById('modalUsername');
        const modalNamaLengkap = document.getElementById('modalNamaLengkap');
        const modalPassword = document.getElementById('modalPassword');
        const modalKonfirmasiPassword = document.getElementById('modalKonfirmasiPassword');
        
        const openUserModal = () => { userModal.style.display = 'block'; }
        const closeUserModal = () => { userModal.style.display = 'none'; }

        if (openTambahUserButton) {
            openTambahUserButton.addEventListener('click', function() {
                form.reset();
                modalTitle.innerText = "Form Tambah User";
                modalAction.value = "tambah";
                modalButton.innerText = "Tambah User";
                modalIdUser.value = "";
                passwordHelp.style.display = 'none';
                modalPassword.setAttribute('required', 'required');
                modalKonfirmasiPassword.setAttribute('required', 'required');
                openUserModal();
            });
        }

        openEditUserButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                form.reset();
                modalTitle.innerText = "Form Ubah Data User";
                modalAction.value = "ubah";
                modalButton.innerText = "Simpan Perubahan";
                modalIdUser.value = this.dataset.id;
                modalUsername.value = this.dataset.username;
                modalNamaLengkap.value = this.dataset.nama;
                passwordHelp.style.display = 'block';
                modalPassword.removeAttribute('required');
                modalKonfirmasiPassword.removeAttribute('required');
                openUserModal();
            });
        });

        if (closeModalUserButton) { closeModalUserButton.addEventListener('click', closeUserModal); }
    }

    //==================================================
    // LOGIKA MODAL PEMBAYARAN CEPAT (IURAN)
    //==================================================
    const searchModal = document.getElementById('searchModal');
    if (searchModal) {
        const openSearchModalButton = document.getElementById('openSearchModalButton');
        const closeSearchModalButton = searchModal.querySelector('.close-button');

        const openSearchModal = () => { searchModal.style.display = 'block'; }
        const closeSearchModal = () => { searchModal.style.display = 'none'; }
        
        if(openSearchModalButton) {
            openSearchModalButton.addEventListener('click', openSearchModal);
        }
        if(closeSearchModalButton) {
            closeSearchModalButton.addEventListener('click', closeSearchModal);
        }
    }

    //==================================================
    // LOGIKA MODAL DOKUMENTASI PERTEMUAN
    //==================================================
    const pertemuanModal = document.getElementById('pertemuanModal');
    if (pertemuanModal) {
        const openTambahPertemuanButton = document.getElementById('openModalTambahPertemuan');
        const openEditPertemuanButtons = document.querySelectorAll('.open-modal-edit-pertemuan');
        const closeModalPertemuanButton = pertemuanModal.querySelector('.close-button');
        const modalTitle = pertemuanModal.querySelector('#pertemuanModalTitle');
        const modalAction = pertemuanModal.querySelector('#pertemuanModalAction');
        const modalButton = pertemuanModal.querySelector('#pertemuanModalButton');
        const form = pertemuanModal.querySelector('form');
        const modalIdPertemuan = document.getElementById('modalIdPertemuan');
        const modalTanggal = document.getElementById('modalTanggalPertemuan');
        const modalWaktu = document.getElementById('modalWaktuPertemuan');
        const modalIdWarga = document.getElementById('modalIdWarga');
        const modalLokasiTambahan = document.getElementById('modalLokasiTambahan');
        const modalAgenda = document.getElementById('modalAgenda');
        const modalNotulensi = document.getElementById('modalNotulensi');

        const openPertemuanModal = () => { pertemuanModal.style.display = 'block'; }
        const closePertemuanModal = () => { pertemuanModal.style.display = 'none'; }
        
        if (openTambahPertemuanButton) {
            openTambahPertemuanButton.addEventListener('click', function() {
                form.reset();
                modalTitle.innerText = "Form Jadwal Pertemuan Baru";
                modalAction.value = "tambah";
                modalButton.innerText = "Simpan Data";
                modalIdPertemuan.value = "";
                modalTanggal.valueAsDate = new Date();
                modalWaktu.value = "19:30";
                openPertemuanModal();
            });
        }

        openEditPertemuanButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                modalTitle.innerText = "Form Ubah Data Pertemuan";
                modalAction.value = "ubah";
                modalButton.innerText = "Simpan Perubahan";
                modalIdPertemuan.value = this.dataset.id;
                modalTanggal.value = this.dataset.tanggal;
                modalWaktu.value = this.dataset.waktu;
                modalIdWarga.value = this.dataset.id_warga;
                modalLokasiTambahan.value = this.dataset.lokasi_tambahan;
                modalAgenda.value = this.dataset.agenda;
                modalNotulensi.value = this.dataset.notulensi;
                openPertemuanModal();
            });
        });

        if (closeModalPertemuanButton) { closeModalPertemuanButton.addEventListener('click', closePertemuanModal); }
    }

    //==================================================
    // KODE BARU: LOGIKA MODAL DETAIL IURAN TAHUNAN
    //==================================================
    const detailIuranModal = document.getElementById('detailIuranModal');
    if (detailIuranModal) {
        const openButtons = document.querySelectorAll('.open-detail-iuran');
        const closeModalButton = detailIuranModal.querySelector('.close-button');
        const modalTitle = document.getElementById('detailIuranModalTitle');
        const modalInfo = document.getElementById('detailIuranWargaInfo');
        const tableBody = document.getElementById('detailIuranTbody');
        const monthNames = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

        const openDetailModal = () => detailIuranModal.style.display = 'block';
        const closeDetailModal = () => detailIuranModal.style.display = 'none';

        closeModalButton.addEventListener('click', closeDetailModal);

        openButtons.forEach(button => {
            button.addEventListener('click', function() {
                const idWarga = this.dataset.id_warga;
                const namaWarga = this.dataset.nama_warga;
                const tahun = this.dataset.tahun;

                modalTitle.innerText = `Detail Iuran ${tahun}`;
                modalInfo.innerHTML = `<div><span>Warga:</span><strong>${namaWarga}</strong></div>`;
                tableBody.innerHTML = '<tr><td colspan="4" style="text-align:center;">Memuat data...</td></tr>';
                openDetailModal();

                fetch(`ajax_get_iuran_warga.php?id_warga=${idWarga}&tahun=${tahun}`)
                    .then(response => response.json())
                    .then(data => {
                        tableBody.innerHTML = ''; 
                        if (data.status === 'sukses') {
                            for (let i = 1; i <= 12; i++) {
                                const bulanNum = String(i).padStart(2, '0');
                                const bulanData = data.iuran[bulanNum];
                                const row = document.createElement('tr');

                                let aksiHtml = '';
                                let tanggalHtml = '-';
                                let jumlahHtml = '-';

                                if (bulanData.status === 'lunas') {
                                    tanggalHtml = `<input type="date" class="form-control-sm" value="${bulanData.tanggal_bayar}">`;
                                    jumlahHtml = `<input type="number" class="form-control-sm" value="${bulanData.jumlah_bayar}">`;
                                    aksiHtml = `<button class="btn btn-sm btn-koreksi-iuran" 
                                                        data-id_iuran="${bulanData.id_iuran}" 
                                                        data-id_transaksi="${bulanData.id_transaksi}">
                                                    <i class="fas fa-save"></i> Simpan
                                                </button>`;
                                } else {
                                    aksiHtml = `<button class="btn btn-sm btn-bayar-dari-detail"
                                                        data-id_warga="${idWarga}"
                                                        data-nama_warga="${namaWarga}"
                                                        data-nominal_iuran="${data.nominal_iuran}"
                                                        data-bulan="${bulanNum}"
                                                        data-tahun="${tahun}"
                                                        data-bulan_tahun="${monthNames[i]} ${tahun}">
                                                    Bayar
                                                </button>`;
                                }
                                
                                row.innerHTML = `
                                    <td>${monthNames[i]}</td>
                                    <td>${tanggalHtml}</td>
                                    <td style="text-align:right;">${jumlahHtml}</td>
                                    <td style="text-align:center;">${aksiHtml}</td>
                                `;
                                tableBody.appendChild(row);
                            }
                        } else {
                            tableBody.innerHTML = '<tr><td colspan="4" style="text-align:center;">Gagal memuat data.</td></tr>';
                        }
                    });
            });
        });

        tableBody.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-koreksi-iuran')) {
                const button = e.target;
                const row = button.closest('tr');
                const tanggalInput = row.querySelector('input[type="date"]');
                const jumlahInput = row.querySelector('input[type="number"]');

                const formData = new FormData();
                formData.append('action', 'koreksi');
                formData.append('id_iuran', button.dataset.id_iuran);
                formData.append('id_transaksi', button.dataset.id_transaksi);
                formData.append('tanggal_bayar', tanggalInput.value);
                formData.append('jumlah_bayar', jumlahInput.value);

                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.disabled = true;

                fetch('actions/aksi_iuran.php', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(response => response.json())
                .then(result => {
                    if (result.status === 'sukses') {
                        button.innerHTML = '<i class="fas fa-check"></i> Tersimpan';
                        setTimeout(() => {
                           button.innerHTML = '<i class="fas fa-save"></i> Simpan'; 
                           button.disabled = false;
                        }, 2000);
                    } else {
                        alert('Gagal menyimpan perubahan.');
                        button.innerHTML = '<i class="fas fa-save"></i> Simpan'; 
                        button.disabled = false;
                    }
                })
                .catch(() => {
                    alert('Terjadi kesalahan jaringan.');
                    button.disabled = false;
                });
            }

            if (e.target.classList.contains('btn-bayar-dari-detail')) {
                const button = e.target;
                const iuranModal = document.getElementById('iuranModal');
                iuranModal.querySelector('#modalTitle').innerText = "Form Pembayaran Iuran";
                iuranModal.querySelector('#modalAction').value = "bayar";
                iuranModal.querySelector('#modalIdWarga').value = button.dataset.id_warga;
                iuranModal.querySelector('#modalNamaWarga').innerText = button.dataset.nama_warga;
                iuranModal.querySelector('#modalBulan').value = button.dataset.bulan;
                iuranModal.querySelector('#modalTahun').value = button.dataset.tahun;
                iuranModal.querySelector('#modalBulanTahun').innerText = button.dataset.bulan_tahun;
                iuranModal.querySelector('#modalJumlahBayar').value = button.dataset.nominal_iuran;
                iuranModal.querySelector('#modalTanggalBayar').valueAsDate = new Date();
                iuranModal.style.display = 'block';
            }
        });
    }

    //==================================================
    // LOGIKA GLOBAL UNTUK MENUTUP SEMUA MODAL
    //==================================================
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    });

    //==================================================
    // LOGIKA UNTUK FUNGSI TAB
    //==================================================
    const tabContainer = document.querySelector('.tab-container');
    if (tabContainer) {
        const tabButtons = tabContainer.querySelectorAll('.tab-button');
        const tabContents = tabContainer.querySelectorAll('.tab-content');
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetTab = button.dataset.tab;
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                button.classList.add('active');
                document.getElementById(targetTab).classList.add('active');
            });
        });
    }
});