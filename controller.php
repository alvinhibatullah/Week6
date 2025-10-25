<?php
include 'model.php';

$model = new Model();

$action = $_GET['action'] ?? 'tampil';

$upload_dir = 'uploads';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

switch ($action) {
    
    case 'simpan':
        $foto_name = "";
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0 && !empty($_FILES['foto']['name'])) {
            $foto_name = time() . "_" . basename($_FILES['foto']['name']);
            $target_file = $upload_dir . "/" . $foto_name;
            move_uploaded_file($_FILES['foto']['tmp_name'], $target_file);
        }
        
        $model->simpanData($_POST, $foto_name);
        
        header("Location: controller.php?action=tampil");
        exit;

    case 'hapus':
        $id = $_GET['id'];
        $model->hapusData($id);
        header("Location: controller.php?action=tampil");
        exit;

    case 'ubah':
        $id = $_GET['id'];
        $foto_name = $_POST['foto_lama'];

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0 && !empty($_FILES['foto']['name'])) {
            $foto_name = time() . "_" . basename($_FILES['foto']['name']);
            $target_file = $upload_dir . "/" . $foto_name;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                if ($_POST['foto_lama'] && $_POST['foto_lama'] != $foto_name && file_exists($upload_dir . "/" . $_POST['foto_lama'])) {
                    unlink($upload_dir . "/" . $_POST['foto_lama']);
                }
            }
        }
        
        $model->ubahData($id, $_POST, $foto_name);
        
        header("Location: controller.php?action=tampil");
        exit;

    case 'tambah':
        $view_mode = 'form';
        include 'view.php';
        break;

    case 'edit':
        $id = $_GET['id'];
        $data_edit = $model->getMahasiswaById($id);
        $view_mode = 'form';
        include 'view.php'; 
        break;

    case 'tampil':
    default:
        $data_tampil = $model->getAllMahasiswa();
        $view_mode = 'list';
        include 'view.php';
        break;
}
?>