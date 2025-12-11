// filter kategori pada user
function filterMenu(kategori, btnElement) {
    $('.btn-filter').removeClass('active');
    $(btnElement).addClass('active');

    let visibleItems = 0;

    $('.menu-item').each(function() {
        let itemKategori = $(this).data('kategori');
        
        if (kategori === 'all' || itemKategori === kategori) {
            $(this).fadeIn();
            visibleItems++;
        } else {
            $(this).hide();
        }
    });

    if(visibleItems === 0) {
        $('#noMenuFound').removeClass('d-none');
    } else {
        $('#noMenuFound').addClass('d-none');
    }
}

// Pencarian pada user
$(document).ready(function() {
    $('#searchInput').on('keyup', function() {
        let keyword = $(this).val().toLowerCase();
        let visibleItems = 0;

        $('.menu-item').each(function() {
            let namaMenu = $(this).data('nama');
            
            if (namaMenu.indexOf(keyword) > -1) {
                $(this).show();
                visibleItems++;
            } else {
                $(this).hide();
            }
        });

        if(visibleItems === 0) {
            $('#noMenuFound').removeClass('d-none');
        } else {
            $('#noMenuFound').addClass('d-none');
        }
    });
});


// Keranjang pada user
function tambahKeKeranjang(id, nama) {
    $.ajax({
        url: 'keranjang.php', 
        method: 'POST',
        data: { action: 'add', id_prod: id },
        dataType: 'json',
        success: function(response) {
            $('#cart-count').text(response.total_items);

            let notifHtml = `
                <div class="alert alert-success alert-dismissible fade show rounded-0 mb-0 shadow text-center fw-bold" role="alert">
                    <i class="fas fa-check-circle me-2"></i> ${nama} ditambahkan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            $('#top-notification').html(notifHtml).fadeIn();
            setTimeout(() => { $('#top-notification').fadeOut(); }, 2000);
        }
    });
}

function bukaKeranjang() {
    var modal = new bootstrap.Modal(document.getElementById('modalKeranjang'));
    modal.show();
    $('#isi-keranjang').load('keranjang.php?action=view', function() {
        let total = $('#hidden-total-cart').val();
        $('#total-harga-footer').text('Total: Rp ' + (total ? parseInt(total).toLocaleString() : 0));
    });
}

function hapusItem(id) {
    $.post('keranjang.php', { action: 'delete', id_prod: id }, function() {
        $('#isi-keranjang').load('keranjang.php?action=view', function() {
            let total = $('#hidden-total-cart').val();
            $('#total-harga-footer').text('Total: Rp ' + (total ? parseInt(total).toLocaleString() : 0));
        });
    });
}

function kosongkanKeranjang() {
    $.post('keranjang.php', { action: 'clear' }, function() {
        $('#isi-keranjang').load('keranjang.php?action=view', function() {
             $('#total-harga-footer').text('Total: Rp 0');
        });
        $('#cart-count').text('0');
    });
}

function tampilkanFormBayar() {
    let total = $('#hidden-total-cart').val();
    
    if (!total || total == 0) {
        $('#modalKeranjang').modal('hide');
        
        var modalKosong = new bootstrap.Modal(document.getElementById('modalKosong'));
        modalKosong.show();
        return;
    }

    $('#modalKeranjang').modal('hide');
    var modalCheckout = new bootstrap.Modal(document.getElementById('modalCheckout'));
    modalCheckout.show();
}

// Pop-up bayar pada user
function prosesBayar() {
    let nama = $('#nama_cust').val();
    let meja = $('#no_meja').val();

    if (nama == '' || meja == '') {
        Swal.fire({ icon: 'error', text: 'Nama dan Nomor Meja harus diisi.' });
        return;
    }

    $.ajax({
        url: 'keranjang.php',
        method: 'POST',
        data: {
            action: 'checkout',
            nama_cust: nama,
            no_table: meja
        },
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                $('#modalCheckout').modal('hide'); 
                
                $('#cart-count').text('0'); 
                $('#nama_cust').val('');
                $('#no_meja').val('');

                var modalSukses = new bootstrap.Modal(document.getElementById('modalSukses'));
                modalSukses.show();

            } else {
                Swal.fire('Gagal', 'Error: ' + res.msg, 'error');
            }
        }
    });
}