<form action="" method="get" id="formCariProduk">
    <div class="input-group">
        <input type="text" class="form-control" id="searchProduk" placeholder="Nama Produk">
        <div class="input-group-append">
            <button type="submit" class="btn btn-primary">
                Cari
            </button>
        </div>
    </div>
</form>
<table class="table table-sm mt-3">
    <thead>
        <tr>
            <th colspan="2" class="border-0">Hasil Pencarian :</th>
        </tr>
    </thead>
    <tbody id="resultProduk"></tbody>
</table>
@push('scripts')
<script>
    $(function(){
        let typingTimer;
        const inputProduk = $('#searchProduk');

        inputProduk.on('keyup', function(){
            clearTimeout(typingTimer);
            const search = $(this).val();

            typingTimer = setTimeout(() => {
                if (search.length >= 1) {
                    fetchCariProduk(search);
                } else {
                    $('#resultProduk').html(''); // kosongin hasil kalau kurang dari 3 huruf
                }
            }, 400); // delay 0.4 detik
        });
    });

    function fetchCariProduk(search) {
        $.getJSON("/transaksi/produk", { search: search }, function(response){
            $('#resultProduk').html('');
            response.forEach(item => addResultProduk(item));
        });
    }

    function addResultProduk(item){
        const { nama_produk, kode_produk } = item;
        const btn = `<button type="button" class="btn btn-xs btn-success" onclick="addItem('${kode_produk}')">Add</button>`;
        const row = `<tr>
            <td>${nama_produk}</td>
            <td class="text-right">${btn}</td>
        </tr>`;
        $('#resultProduk').append(row);
    }
</script>
@endpush