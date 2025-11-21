<script>
document.addEventListener('DOMContentLoaded', function() {
    const asalInput = document.getElementById('asal');
    const tujuanInput = document.getElementById('tujuan');
    const beratInput = document.getElementById('berat');
    const jumlahInput = document.getElementById('jumlah');
    const estimasiHargaDisplay = document.getElementById('estimasi_harga');
    const estimasiTarifHidden = document.getElementById('estimasi_tarif');
    const hargaLoading = document.getElementById('harga_loading');
    const hargaError = document.getElementById('harga_error');

    // Elemen koordinat
    const asalLatInput = document.getElementById('asal_latitude');
    const asalLngInput = document.getElementById('asal_longitude');
    const tujuanLatInput = document.getElementById('tujuan_latitude');
    const tujuanLngInput = document.getElementById('tujuan_longitude');

    const csrfToken = '{{ csrf_token() }}';

    // Mapping wilayah → koordinat
    const lokasiKoordinat = {
    'banten': { lat: -6.405817, lng: 106.064018 },
    'dki jakarta': { lat: -6.2088, lng: 106.8456 },
    'bogor': { lat: -6.595038, lng: 106.816635 },
    'bandung': { lat: -6.9175, lng: 107.6191 },
    'surabaya': { lat: -7.2575, lng: 112.7521 },
    'semarang': { lat: -7.0051, lng: 110.4381 },
    'medan': { lat: 3.5952, lng: 98.6722 },
    'padang': { lat: -0.9471, lng: 100.4172 },
    'palembang': { lat: -2.9761, lng: 104.7754 },
    'makassar': { lat: -5.1477, lng: 119.4327 },
    'denpasar': { lat: -8.6500, lng: 115.2167 },
    'yogyakarta': { lat: -7.7956, lng: 110.3695 },
    'solo': { lat: -7.5666, lng: 110.8166 },
    'samarinda': { lat: -0.5022, lng: 117.1537 }
};


    function isiKoordinat(wilayah, latEl, lngEl) {
        const key = wilayah.trim().toLowerCase();
        if (lokasiKoordinat[key]) {
            latEl.value = lokasiKoordinat[key].lat;
            lngEl.value = lokasiKoordinat[key].lng;
        } else {
            latEl.value = '';
            lngEl.value = '';
        }
    }

    function showLoading() {
        hargaLoading.style.display = 'block';
        hargaError.style.display = 'none';
        estimasiHargaDisplay.value = 'Menghitung...';
    }

    function hideLoading() {
        hargaLoading.style.display = 'none';
    }

    function showError() {
        hargaLoading.style.display = 'none';
        hargaError.style.display = 'block';
        estimasiHargaDisplay.value = 'Error';
        estimasiTarifHidden.value = '';
    }

    function resetHargaDisplay() {
        estimasiHargaDisplay.value = 'Rp 0';
        estimasiTarifHidden.value = '0';
        hideLoading();
        hargaError.style.display = 'none';
    }

    async function hitungHarga() {
        let asal = asalInput.value.trim().toLowerCase();
        let tujuan = tujuanInput.value.trim().toLowerCase();
        let berat = parseFloat(beratInput.value);
        let jumlah = parseInt(jumlahInput.value);

        // Isi koordinat otomatis
        isiKoordinat(asal, asalLatInput, asalLngInput);
        isiKoordinat(tujuan, tujuanLatInput, tujuanLngInput);

        showLoading();

        if (!asal || !tujuan || isNaN(berat) || berat <= 0 || isNaN(jumlah) || jumlah <= 0) {
            estimasiHargaDisplay.value = 'Lengkapi data';
            estimasiTarifHidden.value = '';
            hideLoading();
            return;
        }

        try {
            const response = await fetch("{{ route('cek.tarif') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    asal: asal,
                    tujuan: tujuan,
                    berat: berat,
                    jumlah: jumlah
                })
            });

            if (!response.ok) {
                showError();
                return;
            }

            const data = await response.json();

            if (data.total !== undefined && data.total !== null) {
                estimasiHargaDisplay.value = 'Rp ' + data.total;
                estimasiTarifHidden.value = String(data.total).replace(/\./g, '');
            } else {
                resetHargaDisplay();
            }
        } catch (error) {
            console.error('Error fetching estimasi harga:', error);
            showError();
        } finally {
            hideLoading();
        }
    }

    asalInput.addEventListener('change', hitungHarga);
    tujuanInput.addEventListener('change', hitungHarga);
    beratInput.addEventListener('input', hitungHarga);
    jumlahInput.addEventListener('input', hitungHarga);
});
</script>
