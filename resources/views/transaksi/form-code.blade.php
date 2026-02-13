<form action="#" class="card card-green card-outline" id="formBarcode">
    <div class="card-body">
        <div class="input-group mb-2">
            <input type="text" class="form-control" id="barcode" placeholder="Kode / Barcode">
            <div class="input-group-append">
                <button type="button" class="btn btn-primary" id="scanBarcode">
                    <i class="fas fa-qrcode"></i> Scan
                </button>
                <button type="button" class="btn btn-warning" id="stopScanner" style="display:none;">
                <i class="fas fa-stop"></i> Stop
                </button>
                <button type="reset" class="btn btn-danger" id="resetBarcode">
                    Clear
                </button>
            </div>
        </div>
        <div class="invalid-feedback" id="msgErrorBarcode"></div>
        <div id="reader" style="width:280px; display:none; margin-top:10px;"></div>
    </div>
</form>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(function(){
    $.ajaxSetup({
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });

    $('#barcode').focus();
    $('#resetBarcode').click(function(){ $('#barcode').focus(); });

    // ===== FORM MANUAL (tetap) =====
    $('#formBarcode').submit(function(e){
        e.preventDefault();
        let kode_produk = cleanKode($('#barcode').val());
        if(kode_produk){ addItem(kode_produk); }
    });

    // ===== SCANNER =====
    let html5QrCode = null;
    let isScanning = false;
    let lastCode = null;
    let lastScanAt = 0; // ms

    $('#scanBarcode').on('click', function(){
        if (!isScanning) startScanner();
        else Swal.fire({icon:'info', title:'Scanner sudah aktif', timer:900, showConfirmButton:false});
    });

    $('#stopScanner').on('click', function(){
        stopScanner();
    });

    function startScanner(){
        if (isScanning) return;

        $('#reader').show();
        $('#stopScanner').show();

        if (!html5QrCode) html5QrCode = new Html5Qrcode("reader");

        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: 250 },
            (qrCodeMessage) => {
                // bersihkan supaya hanya angka
                const kodeProduk = cleanKode(qrCodeMessage);
                const now = Date.now();

                if (!kodeProduk) return;

                // debounce: hindari kirim berulang dalam 1 detik untuk kode yang sama
                if (kodeProduk === lastCode && (now - lastScanAt) < 1000) return;

                lastCode = kodeProduk;
                lastScanAt = now;

                // isi input + submit form (flow sama kayak ketik manual)
                $('#barcode').val(kodeProduk);
                $('#formBarcode').trigger('submit');
            }
        ).then(() => {
            isScanning = true;
        }).catch(err => {
            isScanning = false;
            $('#stopScanner').hide();
            Swal.fire({icon:'error', title:'Kamera gagal dibuka', text:String(err)});
        });
    }

    function stopScanner(){
        if (!html5QrCode || !isScanning) {
            $('#reader').hide(); $('#stopScanner').hide();
            isScanning = false; return;
        }
        html5QrCode.stop()
            .then(() => html5QrCode.clear())
            .then(() => {
                isScanning = false;
                $('#reader').hide();
                $('#stopScanner').hide();
            })
            .catch(err => {
                isScanning = false;
                $('#reader').hide();
                $('#stopScanner').hide();
                console.error("Gagal stop/clear kamera", err);
            });
    }

    function cleanKode(raw){
        if(!raw) return '';
        let kode = raw.trim();

        // URL -> ambil bagian terakhir
        if (kode.startsWith('http')) kode = kode.split('/').pop();

        // FORMAT-123 -> ambil belakangnya
        if (kode.includes('-')) kode = kode.split('-').pop();

        // sisakan angka saja
        kode = kode.replace(/\D/g, '');

        return kode;
    }
    });

    // ====== POST ke cart (tetap) ======
    function addItem(kode_produk){
        if (kode_produk.includes('-')) { kode_produk = kode_produk.split('-')[1]; }
        kode_produk = kode_produk.trim();

        $('#msgErrorBarcode').removeClass('d-block').html('');
        $('#barcode').removeClass('is-invalid').prop('disabled', false);

        $.post("/cart", { 'kode_produk': kode_produk }, function(response){
            fetchCart();
            Swal.fire({ icon:'success', title:'Berhasil', text:'Produk berhasil ditambahkan', timer:500, showConfirmButton:false });
        }, "json")
        .fail(function(error){
            if (error.status == 422) {
                $('#msgErrorBarcode').addClass('d-block').html(error.responseJSON.errors.kode_produk[0]);
                $('#barcode').addClass('is-invalid');
            }
        })
        .always(function(){
            $('#barcode').val('').prop('disabled', false).focus();
        });
    }
</script>
@endpush