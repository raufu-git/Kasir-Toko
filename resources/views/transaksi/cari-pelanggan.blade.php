<form action="" method="get" id="formCariPelanggan">
    <div class="input-group">
        <input type="text" class="form-control" id="searchPelanggan" placeholder="Nama Pelanggan">
        <div class="input-group-append">
            <button type="submit" class="btn btn-primary">Cari</button>
            <button type="button" class="btn btn-secondary" onclick="setCustomer()">CUSTOMER</button>
        </div>
    </div>
</form>
<table class="table table-sm mt-3">
    <thead>
        <tr>
            <th colspan="2" class="border-0">Hasil Pencarian:</th>
        </tr>
    </thead>
    <tbody id="resultPelanggan"></tbody>
</table>

@push('scripts')
<script>
$(function(){
    let typingTimer;
    const inputPelanggan = $('#searchPelanggan');

    inputPelanggan.on('keyup', function(){
        clearTimeout(typingTimer);
        const search = $(this).val();

        typingTimer = setTimeout(() => {
            if (search.length >= 1) {
                fetchCariPelanggan(search);
            } else {
                $('#resultPelanggan').html(''); // kosongkan hasil pencarian
            }
        }, 500);
    });
});

// Fungsi ambil data pelanggan dari server
function fetchCariPelanggan(search){
    $.getJSON("/transaksi/pelanggan", { search: search }, function(response){
        $('#resultPelanggan').html('');
        if(response.length > 0){
            response.forEach(item => addResultPelanggan(item));
        } 
        // jika tidak ada hasil, tetap kosong, tidak set default Customer
    });
}

// Buat row hasil pencarian
function addResultPelanggan(item){
    const { id, nama } = item;
    const btnAdd = `<button type="button" class="btn btn-xs btn-success" onclick="addPelanggan(${id})">Add</button>`;
    const btnCustomer = `<button type="button" class="btn btn-xs btn-primary" onclick="setCustomer()">CUSTOMER</button>`;
    const row = `<tr>
        <td>${nama}</td>
        <td class="text-right">
            ${btnAdd}
        </td>
    </tr>`;
    $('#resultPelanggan').append(row);
}

// Tombol khusus CUSTOMER, hanya set nama & id
function setCustomer(){
    $.getJSON("/transaksi/pelanggan?search=CUSTOMER", function(response){
        if(response.length > 0){
            const customer = response[0]; // ambil baris pertama yang namanya CUSTOMER
            addPelanggan(customer.id);
        }
    });
}


// Tambah pelanggan ke cart
function addPelanggan(id){
    $.post("/transaksi/pelanggan", { id: id }, function(response){
        fetchCart();
    }, "json");
}

// Fetch cart (integrasi dengan form transaksi)
function fetchCart(){
    $.getJSON("/cart",function(response){
        $('#resultCart').empty();

        const { items, subtotal, tax_amount, total, extra_info } = response;

        $('#subtotal').html(formatRupiah(subtotal));
        $('#taxAmount').html(formatRupiah(tax_amount));
        $('#total, #totalJumlah').html(formatRupiah(total));
        $('#totalBayar').val(total);

        for (const property in items){
            addRow(items[property]);
        }

        if (!Object.keys(items).length){
            $('#resultCart').html(`<tr><td colspan="5" class="text-center">Tidak ada data</td></tr>`);
        }

        // Set nama pelanggan hanya kalau ada di cart, kalau tidak biarkan kosong / manual via CUSTOMER
        if (!Array.isArray(extra_info) && extra_info.pelanggan) {
            const { id, nama } = extra_info.pelanggan;
            $('#namaPelanggan').val(nama);
            $('#pelangganId').val(id);
        }
    });
}

// Fungsi addRow & formatRupiah tetap sama seperti sebelumnya
function addRow(item){
    const { hash, title, quantity, price, options, total_price } = item;

    let btn = `<button type="button" class="btn btn-xs btn-danger" onClick="eDel('${hash}')">
                <i class="fas fa-times"></i>
                </button>`;

    const {diskon,harga_produk} = options;
    const nilai_diskon = diskon ? `(-${diskon}%)` : ""; 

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

function formatRupiah(angka) {
    return "Rp " + new Intl.NumberFormat("id-ID").format(angka);
}

function eUpdateQty(hash, qty){
    $.ajax({
        type: "PUT",
        url: "/cart/" + hash,
        data: { quantity: qty },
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
</script>
@endpush
