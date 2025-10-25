<?php
if (!isset($view_mode)) {
    die("<h1>Akses Dilarang!</h1><p>File ini adalah bagian dari 'view' dan tidak boleh diakses secara langsung. <br>Silakan buka file <strong>controller.php</strong> untuk menjalankan aplikasi.</p>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Data Mahasiswa (MVC)</title>
    
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px 30px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        h1 {
            color: #1a237e;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
            text-align: center;
        }
        h2 {
            color: #333;
            margin-top: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        
        .form-container {
            background: #fdfdfd;
            border: 1px solid #eee;
            padding: 20px 30px;
            border-radius: 8px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .form-group input[type="text"],
        .form-group input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; 
        }
        .form-group .foto-preview {
            margin-top: 10px;
        }
        .foto-preview img {
            max-width: 120px;
            height: auto;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .btn {
            text-decoration: none;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, box-shadow 0.2s;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-link {
            background-color: #6c757d;
            color: white;
            display: inline-block;
            margin-left: 10px;
        }
        .btn-link:hover {
            background-color: #5a6268;
        }

        .controls {
            margin: 20px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: middle;
        }
        table th {
            background-color: #f9f9f9;
            font-weight: 600;
        }
        table img {
            max-width: 80px;
            height: auto;
            border-radius: 4px;
            display: block;
        }
        table tr:nth-child(even) {
            background-color: #fdfdfd;
        }
        table .link-edit {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
        }
        table .link-hapus {
            color: #dc3545;
            text-decoration: none;
            font-weight: 600;
            margin-left: 10px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Sistem Data Mahasiswa (MVC Sederhana)</h1>

        <?php
        
        if ($view_mode == 'list'):
        ?>
            <h2>Daftar Mahasiswa</h2>
            
            <div class="controls">
                <a href="controller.php?action=tambah" class="btn btn-primary">Tambah Data Mahasiswa</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Program Studi</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data_tampil)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Data mahasiswa masih kosong.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data_tampil as $mhs): ?>
                        <tr>
                            <td><?php echo $mhs['ID']; ?></td>
                            <td><?php echo htmlspecialchars($mhs['NIM']); ?></td>
                            <td><?php echo htmlspecialchars($mhs['Nama']); ?></td>
                            <td><?php echo htmlspecialchars($mhs['Kelas']); ?></td>
                            <td><?php echo htmlspecialchars($mhs['Program_Studi']); ?></td>
                            <td>
                                <?php if (!empty($mhs['Foto'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($mhs['Foto']); ?>" alt="Foto <?php echo htmlspecialchars($mhs['Nama']); ?>">
                                <?php else: ?>
                                    (Tidak ada foto)
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="controller.php?action=edit&id=<?php echo $mhs['ID']; ?>" class="link-edit">Ubah</a>
                                <a href="controller.php?action=hapus&id=<?php echo $mhs['ID']; ?>" class="link-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php
        elseif ($view_mode == 'form'):
            
            $is_edit = isset($data_edit);
            $action_url = $is_edit ? "controller.php?action=ubah&id=" . $data_edit['ID'] : "controller.php?action=simpan";
            
            $default_nim = $data_edit['NIM'] ?? '';
            $default_nama = $data_edit['Nama'] ?? '';
            $default_kelas = $data_edit['Kelas'] ?? '';
            $default_prodi = $data_edit['Program_Studi'] ?? '';
            $default_foto = $data_edit['Foto'] ?? '';
            $form_title = $is_edit ? "Ubah Data Mahasiswa" : "Tambah Data Mahasiswa";
        ?>

            <div class="form-container">
                <h2><?php echo $form_title; ?></h2>
                
                <form action="<?php echo $action_url; ?>" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($default_foto); ?>">

                    <div class="form-group">
                        <label>NIM:</label>
                        <input type="text" name="nim" value="<?php echo htmlspecialchars($default_nim); ?>" required maxlength="15">
                    </div>
                    <div class="form-group">
                        <label>Nama:</label>
                        <input type="text" name="nama" value="<?php echo htmlspecialchars($default_nama); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kelas:</label>
                        <input type="text" name="kelas" value="<?php echo htmlspecialchars($default_kelas); ?>">
                    </div>
                    <div class="form-group">
                        <label>Program Studi:</label>
                        <input type="text" name="prodi" value="<?php echo htmlspecialchars($default_prodi); ?>">
                    </div>
                    <div classs="form-group">
                        <label>Foto:</label>
                        <input type="file" name="foto" accept="image/*">
                    </div>
                    
                    <?php if ($is_edit && !empty($default_foto)): ?>
                    <div class="form-group foto-preview">
                        <label>Foto Saat Ini:</label>
                        <img src="uploads/<?php echo htmlspecialchars($default_foto); ?>" alt="Foto saat ini">
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group" style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary"><?php echo $is_edit ? "Update Data" : "Simpan Data"; ?></button>
                        <a href="controller.php" class="btn btn-link">Batal</a>
                    </div>
                </form>
            </div>

        <?php
        endif;
        ?>

    </div>
</body>
</html>