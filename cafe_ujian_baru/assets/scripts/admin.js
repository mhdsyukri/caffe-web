$(document).ready(function() {

    // Tombol hapus pada admin
    $('.btn-hapus').on('click', function(e){
        e.preventDefault(); 
        const href = $(this).attr('href');

        Swal.fire({
            title: 'Yakin mau dihapus?',
            text: "Data yang dihapus tidak bisa kembali!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.location.href = href; 
            }
        });
    });

    // tombol edit pada admin
    $('.btn-edit').on('click', function(){
        const id = $(this).data('id');
        const nama = $(this).data('nama');
        const kategory = $(this).data('kategory');
        const harga = $(this).data('harga');
        const deskripsi = $(this).data('deskripsi');
        const foto = $(this).data('foto');

        $('#edit_id').val(id);
        $('#edit_nama').val(nama);
        $('#edit_kategori').val(kategory);
        $('#edit_harga').val(harga);
        $('#edit_deskripsi').val(deskripsi);
        $('#edit_foto_lama').val(foto);
        
        $('#preview_foto').text(foto);
    });

});

// Pencarian dan filter pada admin
$(document).ready(function() {
    
    function filterTable() {
        var searchValue = $('#adminSearchInput').val().toLowerCase();
        var categoryValue = $('#adminCategoryFilter').val();
        var visibleCount = 0;

        $('.menu-row').each(function() {
            var namaMenu = $(this).find('.nama-menu').text().toLowerCase();
            var kategori = $(this).find('.kategori-badge').text();

            var matchSearch = namaMenu.indexOf(searchValue) > -1;
            
            var matchCategory = (categoryValue === 'all') || (kategori === categoryValue);

            if (matchSearch && matchCategory) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        if(visibleCount === 0) {
            $('#noDataFound').removeClass('d-none');
        } else {
            $('#noDataFound').addClass('d-none');
        }
    }

    $('#adminSearchInput').on('keyup', filterTable);
    $('#adminCategoryFilter').on('change', filterTable);

});