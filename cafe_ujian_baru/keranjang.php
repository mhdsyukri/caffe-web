<?php
session_start();
include 'database/connection.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

// tambah menu ke keranjang
if ($action == 'add' && isset($_POST['id_prod'])) {
    $id = $_POST['id_prod'];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += 1;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    echo json_encode(['total_items' => array_sum($_SESSION['cart'])]);
    exit;
}

// hapus item tertentu
if ($action == 'delete' && isset($_POST['id_prod'])) {
    $id = $_POST['id_prod'];
    unset($_SESSION['cart'][$id]);
    exit;
}

// mengkosongkan keranjang
if ($action == 'clear') {
    $_SESSION['cart'] = [];
    exit;
}

// tampilan keranjang pop-up
if ($action == 'view') {
    if (empty($_SESSION['cart'])) {
        echo '<div class="text-center py-4">
                <i class="fas fa-shopping-basket fa-3x text-muted mb-3"></i>
                <p class="text-muted">Keranjang masih kosong nih.</p>
              </div>';
        echo '<input type="hidden" id="hidden-total-cart" value="0">';
        exit;
    }

    $ids = array_keys($_SESSION['cart']);
    $ids_string = implode(',', $ids);
    $query = mysqli_query($conn, "SELECT * FROM product WHERE id IN ($ids_string)");

    echo '<table class="table align-middle">';
    echo '<tbody>';
    
    $grand_total = 0;
    while ($row = mysqli_fetch_assoc($query)) {
        $qty = $_SESSION['cart'][$row['id']];
        $subtotal = $row['harga'] * $qty;
        $grand_total += $subtotal;

        echo '<tr>
                <td width="60"><img src="assets/img_uploads/'.$row['gambar'].'" class="rounded" width="50" height="50" style="object-fit:cover;"></td>
                <td>
                    <div class="fw-bold">'.$row['nama'].'</div>
                    <small class="text-muted">Rp '.number_format($row['harga']).' x '.$qty.'</small>
                </td>
                <td class="text-end fw-bold">Rp '.number_format($subtotal).'</td>
                <td class="text-end" width="10">
                    <button class="btn btn-sm btn-light text-danger" onclick="hapusItem('.$row['id'].')"><i class="fas fa-times"></i></button>
                </td>
              </tr>';
    }
    echo '</tbody></table>';
    echo '<input type="hidden" id="hidden-total-cart" value="'.$grand_total.'">';
    exit;
}

// checkout pop-up
if ($action == 'checkout') {
    $nama = $_POST['nama_cust'];
    $meja = $_POST['no_table'];

    if (!empty($_SESSION['cart'])) {
        $q_order = "INSERT INTO pesanan (nama_cust, no_table) VALUES ('$nama', '$meja')";
        if (mysqli_query($conn, $q_order)) {
            $id_order = mysqli_insert_id($conn);

            $ids = array_keys($_SESSION['cart']);
            $ids_string = implode(',', $ids);
            $q_prod = mysqli_query($conn, "SELECT * FROM product WHERE id IN ($ids_string)");

            while ($prod = mysqli_fetch_assoc($q_prod)) {
                $qty = $_SESSION['cart'][$prod['id']];
                $total_harga = $prod['harga'] * $qty;
                $id_prod = $prod['id'];
                mysqli_query($conn, "INSERT INTO detail_pesanan (id_ord, id_prod, jumlah, total) VALUES ('$id_order', '$id_prod', '$qty', '$total_harga')");
            }
            unset($_SESSION['cart']);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['status' => 'empty']);
    }
    exit;
}
?>