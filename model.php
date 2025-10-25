<?php
class Model {
    private $conn;

    public function __construct() {
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db   = "akademik";

        $this->conn = new mysqli($host, $user, $pass, $db);

        if ($this->conn->connect_error) {
            die("Koneksi database ke '$db' gagal: " . $this->conn->connect_error);
        }
    }

    public function getAllMahasiswa() {
        $sql = "SELECT * FROM mahasiswa ORDER BY ID DESC";
        $result = $this->conn->query($sql);
        $data = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getMahasiswaById($id) {
        $sql = "SELECT * FROM mahasiswa WHERE ID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function simpanData($data, $foto) {
        $sql = "INSERT INTO mahasiswa (NIM, Nama, Kelas, Program_Studi, Foto) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $data['nim'], $data['nama'], $data['kelas'], $data['prodi'], $foto);
        return $stmt->execute();
    }

    public function ubahData($id, $data, $foto) {
        if (empty($foto)) {
            $sql = "UPDATE mahasiswa SET NIM = ?, Nama = ?, Kelas = ?, Program_Studi = ? WHERE ID = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssi", $data['nim'], $data['nama'], $data['kelas'], $data['prodi'], $id);
        } else {
            $sql = "UPDATE mahasiswa SET NIM = ?, Nama = ?, Kelas = ?, Program_Studi = ?, Foto = ? WHERE ID = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssi", $data['nim'], $data['nama'], $data['kelas'], $data['prodi'], $foto, $id);
        }
        return $stmt->execute();
    }

    public function hapusData($id) {
        $data = $this->getMahasiswaById($id);
        if ($data && !empty($data['Foto']) && file_exists("uploads/" . $data['Foto'])) {
            unlink("uploads/" . $data['Foto']);
        }

        $sql = "DELETE FROM mahasiswa WHERE ID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function __destruct() {
        $this->conn->close();
    }
}
?>