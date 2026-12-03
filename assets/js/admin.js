/**
 * Admin Panel Interactive Helpers
 */
document.addEventListener('DOMContentLoaded', function () {
    // Candidate Detail Modal
    const detailModalEl = document.getElementById('candidateDetailModal');
    if (detailModalEl) {
        detailModalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('modalCandNomor').textContent = '#' + btn.getAttribute('data-nomor');
            document.getElementById('modalCandNama').textContent = btn.getAttribute('data-nama');
            document.getElementById('modalCandKelas').textContent = btn.getAttribute('data-kelas');
            document.getElementById('modalCandVisi').textContent = btn.getAttribute('data-visi');
            document.getElementById('modalCandMisi').textContent = btn.getAttribute('data-misi');
            const img = document.getElementById('modalCandFoto');
            const photo = btn.getAttribute('data-foto');
            if (photo) {
                img.src = photo;
                img.classList.remove('d-none');
            } else {
                img.classList.add('d-none');
            }
        });
    }
});
