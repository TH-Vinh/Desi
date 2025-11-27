<?php
require "../Admin/connect.php";

if(isset($_GET['maphim'])) {
    $maphim = $_GET['maphim'];

  
    $conn->begin_transaction();

    try {
      
        $sql_delete_child = "DELETE FROM lich_chieu WHERE maphim='$maphim'";
        if ($conn->query($sql_delete_child) === FALSE) {
            throw new Exception("Error deleting from lich_chieu: " . $conn->error);
        }

        $sql_delete_parent = "DELETE FROM phim_dang_chieu WHERE maphim='$maphim'";
        if ($conn->query($sql_delete_parent) === FALSE) {
            throw new Exception("Error deleting from phim_dang_chieu: " . $conn->error);
        }

     
        $conn->commit();
        echo "<script>alert('Xóa phim thành công.'); setTimeout(function(){ window.location.href = '../Admin/phim_dang_chieu.php'; }, 100);</script>";
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        echo "Lỗi: " . $e->getMessage();
    }
}

$conn->close();
?>
