@push('scripts')
<script>
  $(function () {
    $(document).on('click', '.btn-delete', function (e) {
        e.preventDefault();

        let url = $(this).data('url');

        Swal.fire({
            title: "Apakah kamu yakin?",
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, hapus!"
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan alert sukses dulu, otomatis hilang setelah 1.5 detik (1500 ms)
                Swal.fire({
                    title: "Berhasil dihapus!",
                    text: "Data kamu sudah dihapus.",
                    icon: "success",
                    timer: 1500,
                    showConfirmButton: false,
                    willClose: () => {
                        // Setelah Swal sukses close, baru submit form delete
                        let form = $('<form>', {
                            method: 'POST',
                            action: url
                        }).append(
                            $('<input>', { type: 'hidden', name: '_token', value: $('meta[name="csrf-token"]').attr('content') }),
                            $('<input>', { type: 'hidden', name: '_method', value: 'DELETE' })
                        );

                        $('body').append(form);
                        form.submit();
                    }
                });
            }
        });
    });
});
</script>
@endpush