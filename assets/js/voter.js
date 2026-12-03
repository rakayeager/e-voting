/**
 * Voter Voting Booth Confirmation Modal Handler
 */
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('voteConfirmModal');
    if (!modalEl || typeof bootstrap === 'undefined') return;

    const modal = new bootstrap.Modal(modalEl);
    const idInput = document.getElementById('confirmCandidateId');
    const nomorEl = document.getElementById('confirmCandNomor');
    const namaEl = document.getElementById('confirmCandNama');
    const kelasEl = document.getElementById('confirmCandKelas');
    const fotoEl = document.getElementById('confirmCandFoto');

    document.querySelectorAll('.btn-choose-candidate').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = btn.getAttribute('data-id');
            const nomor = btn.getAttribute('data-nomor');
            const nama = btn.getAttribute('data-nama');
            const kelas = btn.getAttribute('data-kelas');
            const foto = btn.getAttribute('data-foto');

            if (idInput) idInput.value = id;
            if (nomorEl) nomorEl.textContent = 'Kandidat #' + nomor;
            if (namaEl) namaEl.textContent = nama;
            if (kelasEl) kelasEl.textContent = kelas;

            if (fotoEl) {
                if (foto) {
                    fotoEl.src = foto;
                    fotoEl.classList.remove('d-none');
                } else {
                    fotoEl.classList.add('d-none');
                }
            }

            modal.show();
        });
    });
});
