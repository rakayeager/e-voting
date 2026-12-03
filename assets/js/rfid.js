/**
 * RFID Reader (USB Keyboard-Wedge) & Manual UID Simulation Handler
 */
document.addEventListener('DOMContentLoaded', function () {
    const rfidTabBtn = document.getElementById('tab-rfid-btn');
    const tokenTabBtn = document.getElementById('tab-token-btn');
    const rfidInput = document.getElementById('rfidUidInput');
    const tokenInput = document.getElementById('tokenInput');
    const rfidForm = document.getElementById('rfidLoginForm');

    const statusBox = document.getElementById('rfidStatusBox');
    const statusIcon = document.getElementById('rfidStatusIcon');
    const statusTitle = document.getElementById('rfidStatusTitle');
    const statusDesc = document.getElementById('rfidStatusDesc');

    function setRfidState(state, title, desc) {
        if (!statusBox) return;
        statusBox.classList.remove('is-waiting', 'is-detected', 'is-verifying', 'is-success', 'is-error');
        statusBox.classList.add(state);

        if (statusIcon) {
            statusIcon.className = 'fs-3 ';
            if (state === 'is-waiting') statusIcon.className += 'fa-solid fa-wifi fa-rotate-90';
            else if (state === 'is-detected') statusIcon.className += 'fa-solid fa-id-card';
            else if (state === 'is-verifying') statusIcon.className += 'fa-solid fa-spinner fa-spin';
            else if (state === 'is-success') statusIcon.className += 'fa-solid fa-circle-check';
            else if (state === 'is-error') statusIcon.className += 'fa-solid fa-circle-xmark';
        }
        if (statusTitle) statusTitle.textContent = title;
        if (statusDesc) statusDesc.textContent = desc;
    }

    if (rfidTabBtn && rfidInput) {
        rfidTabBtn.addEventListener('shown.bs.tab', function () {
            rfidInput.focus();
        });
    }

    if (tokenTabBtn && tokenInput) {
        tokenTabBtn.addEventListener('shown.bs.tab', function () {
            tokenInput.focus();
        });
    }

    if (rfidInput) {
        rfidInput.addEventListener('input', function () {
            const val = rfidInput.value.trim();
            if (val.length > 0) {
                setRfidState('is-detected', 'Kartu / UID Terdeteksi', 'UID "' + val.toUpperCase() + '" siap diverifikasi.');
            } else {
                setRfidState('is-waiting', 'Menunggu Kartu RFID...', 'Tempelkan kartu pada RFID reader USB atau ketik UID secara manual.');
            }
        });
    }

    if (rfidForm && rfidInput) {
        rfidForm.addEventListener('submit', function (e) {
            if (rfidInput.value.trim() === '') {
                e.preventDefault();
                setRfidState('is-error', 'UID Kosong', 'Tempelkan kartu RFID atau masukkan UID terlebih dahulu.');
                rfidInput.focus();
                return;
            }
            setRfidState('is-verifying', 'Memverifikasi Identitas...', 'Sedang mencocokkan UID dengan database pemilih.');
        });
    }
});
