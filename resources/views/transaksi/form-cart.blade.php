<div class="card card-green card-outline">
    <div class="card-body">
        <h3 class="m-0 text-right"><span id="totalJumlah">0</span> ,-</h3>
    </div>
</div>

<form action="{{ route('transaksi.store') }}" method="POST" class="card card-green card-outline">
    @csrf
    <div class="card-body">
        <p class="text-right">
            Tanggal : {{ $tanggal }}
        </p>
        <div class="row">
            <div class="col">
                <label>Nama Pelanggan</label>
                <input type="text" 
                    class="form-control @error('pelanggan_id') is-invalid @enderror" 
                    id="namaPelanggan"
                    disabled>
                <input type="hidden" name="pelanggan_id" id="pelangganId" value="0">
            </div>
            <div class="col">
                <label>Nama Kasir</label>
                <input type="text" class="form-control" value="{{ $nama_kasir }}" disabled>
            </div>
        </div>
         
        <table class="table table-striped table-hover table-bordered mt-3">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Diskon</th>
                    <th>Sub Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="resultCart">
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data.</td>
                </tr>
            </tbody>
        </table>

        <div class="row mt-3">
            <div class="col-2 offset-6">
                <p>Total</p>
                <p>Pajak 10 %</p>
                <p>Total Bayar</p>
            </div>
            <div class="col-4 text-right">
                <p id="subtotal">0</p>
                <p id="taxAmount">0</p>
                <p id="total">0</p>
            </div>
        </div>

        <div class="col-6 offset-6">
            <hr class="mt-0">
            <div class="input-group">
                <div class="input-group-append">
                    <span class="input-group-text">Cash</span>
                </div>
                <input type="text" 
                id="cashInput"
                name="cash" 
                class="form-control @error('cash') is-invalid @enderror" 
                placeholder="Jumlah Cash"
                value="{{ old('cash') }}">

            </div>
            <input type="hidden" name="total_bayar" id="totalBayar" />
            @error('cash')
            <div class="invalid-feedback d-block">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="col-12 form-inline mt-3">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mr-2">Ke Transaksi</a>
            <a href="{{ route('cart.clear') }}" class="btn btn-danger">Kosongkan</a>
            <button type="submit" class="btn btn-success ml-auto">
                <i class="fas fa-money-bill-wave mr-2"></i>Bayar Transaksi
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
    $(function(){
        fetchCart();
    });

    function fetchCart(){
        $.getJSON("/cart",function(response){
            $('#resultCart').empty();

            const {
                items,
                subtotal,
                tax_amount,
                total,
                extra_info
            } = response;

            $('#subtotal').html(formatRupiah(subtotal));
            $('#taxAmount').html(formatRupiah(tax_amount));
            $('#total, #totalJumlah').html(formatRupiah(total));
            $('#totalBayar').val(total);

            for (const property in items){
                addRow(items[property])
            }

            if (Array.isArray(items)){
                $('#resultCart').html(`<tr><td colspan="5" class="text-center">Tidak ada data</td></tr>`);
            }

            if (!Array.isArray(extra_info) && extra_info.pelanggan) {
                const { id, nama } = extra_info.pelanggan;
                $('#namaPelanggan').val(nama);
                $('#pelangganId').val(id);
            }
        });
    }

    function addRow(item){
        const {
            hash,
            title,
            quantity,
            price,
            options,
            total_price
        } = item;

        let btn = `<button type="button" class="btn btn-xs btn-danger" onClick="eDel('${hash}')">
                    <i class="fas fa-times"></i>
                    </button>`;

        const {diskon,harga_produk} = options;
        const nilai_diskon = diskon?`(-${diskon}%)`: ""; 

        const row = `<tr>
            <td>${title}</td>
            <td>
               <input type="number" min="1" value="${quantity}" 
    class="form-control form-control-sm text-center"
    style="width:70px"
    onChange="eUpdateQty('${hash}', this.value)">
            </td>
            <td>${formatRupiah(harga_produk)}</td>
            <td>${nilai_diskon}</td>
            <td>${formatRupiah(total_price)}</td>
            <td>${btn}</td>
            </tr>`;

        $('#resultCart').append(row);
    }

    // Format angka ke Rp
    function formatRupiah(angka) {
        return "Rp " + new Intl.NumberFormat("id-ID").format(angka);
    }

    function eUpdateQty(hash, qty){
        $.ajax({
            type: "PUT",
            url: "/cart/" + hash,
            data: {
                quantity: qty
            },
            dataType: "json",
            success: function(response){
                fetchCart();
            }
        });
    }

    function eDel(hash){
        $.ajax({
            type: "DELETE",
            url: "/cart/" + hash,
            dataType: "json",
            success: function(response){
                fetchCart()
            }
        });
    }

    $(document).ready(function () {
        const cashInput = document.getElementById('cashInput');

        // Format otomatis saat ketik
        cashInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, ""); 
            if (value) {
                this.value = formatRupiah(value);
            } else {
                this.value = "";
            }
        });

        // Validasi sebelum submit
        $('form').on('submit', function(e) {
            let rawCash = $('#cashInput').val().replace(/[^0-9]/g, ''); 
            let totalBayar = parseInt($('#totalBayar').val());

            if (parseInt(rawCash) < totalBayar) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Uang Tidak Cukup',
                    text: 'Jumlah cash kurang dari total pembayaran!',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            $('#cashInput').val(rawCash);
        });
    });
</script>
@endpush