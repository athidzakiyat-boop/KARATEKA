<?php
class Database
{
    private $db = null;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "karate";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO("mysql:host={$this->servername};port={$this->port};dbname={$this->dbname};charset=utf8mb4", $this->username, $this->password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->query("SELECT 1 FROM users LIMIT 1");
            $this->ensureKarateSchema();
        } catch (Exception $e) {
            try {
                $pdoInit = new PDO("mysql:host={$this->servername};port={$this->port};charset=utf8mb4", $this->username, $this->password);
                $pdoInit->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $pdoInit->exec("CREATE DATABASE IF NOT EXISTS `{$this->dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
                $pdoInit->exec("USE `{$this->dbname}`");

                $sqlFile = __DIR__ . "/database.sql";
                if (is_file($sqlFile)) {
                    $rawSql = file_get_contents($sqlFile);
                    $rawSql = preg_replace('/^--.*$/m', '', $rawSql);
                    $rawSql = preg_replace('/CREATE DATABASE.*?;/is', '', $rawSql);
                    $rawSql = preg_replace('/USE\s+\w+\s*;/is', '', $rawSql);
                    $queries = explode(";", $rawSql);
                    foreach ($queries as $q) {
                        $q = trim($q);
                        if ($q !== "") {
                            $pdoInit->exec($q);
                        }
                    }
                }

                $this->db = new PDO("mysql:host={$this->servername};port={$this->port};dbname={$this->dbname};charset=utf8mb4", $this->username, $this->password);
                $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (Exception $initEx) {
                die("Connection failed: " . $initEx->getMessage());
            }
        }
    }

    private function ensureKarateSchema()
    {
        try {
            // Pastikan kolom nama dan sabuk tersedia pada tabel users
            $cols = $this->db->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('nama', $cols)) {
                $this->db->exec("ALTER TABLE users ADD COLUMN nama VARCHAR(100) NOT NULL DEFAULT '' AFTER id");
                $this->db->exec("UPDATE users SET nama = user WHERE nama = ''");
            }
            if (!in_array('sabuk', $cols)) {
                $this->db->exec("ALTER TABLE users ADD COLUMN sabuk VARCHAR(50) NOT NULL DEFAULT 'Putih (Kyu 10)' AFTER pass");
            }

            // Migrasi otomatis role lama (dosen -> senpai, mahasiswa -> atlet) jika masih ada
            $roleCol = $this->db->query("SHOW COLUMNS FROM users LIKE 'role'")->fetch(PDO::FETCH_ASSOC);
            if ($roleCol && (strpos($roleCol['Type'], 'dosen') !== false || strpos($roleCol['Type'], 'mahasiswa') !== false)) {
                $this->db->exec("ALTER TABLE users MODIFY COLUMN role ENUM('admin','dosen','mahasiswa','senpai','atlet') NOT NULL");
                $this->db->exec("UPDATE users SET role = 'senpai' WHERE role = 'dosen'");
                $this->db->exec("UPDATE users SET role = 'atlet' WHERE role = 'mahasiswa'");
                $this->db->exec("UPDATE users SET user = 'senpai' WHERE user = 'dosen'");
                $this->db->exec("UPDATE users SET user = 'atlet' WHERE user = 'mahasiswa'");
                $this->db->exec("ALTER TABLE users MODIFY COLUMN role ENUM('admin','senpai','atlet') NOT NULL");
            }

            // Pastikan tabel presensi_latihan dan jadwal_latihan tersedia
            $this->db->exec("CREATE TABLE IF NOT EXISTS presensi_latihan (
                id INT AUTO_INCREMENT PRIMARY KEY,
                tanggal DATE NOT NULL,
                materi VARCHAR(150) NOT NULL,
                user_id INT NOT NULL,
                status ENUM('Hadir','Izin','Sakit','Alpa') NOT NULL DEFAULT 'Hadir',
                keterangan VARCHAR(255) DEFAULT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )");

            $this->db->exec("CREATE TABLE IF NOT EXISTS jadwal_latihan (
                id INT AUTO_INCREMENT PRIMARY KEY,
                hari VARCHAR(30) NOT NULL,
                jam VARCHAR(30) NOT NULL,
                materi VARCHAR(150) NOT NULL,
                tempat VARCHAR(100) NOT NULL,
                senpai_pengampu VARCHAR(100) NOT NULL
            )");

            $cekJadwal = (int)$this->db->query("SELECT COUNT(*) FROM jadwal_latihan")->fetchColumn();
            if ($cekJadwal === 0) {
                $this->db->exec("INSERT INTO jadwal_latihan (hari, jam, materi, tempat, senpai_pengampu) VALUES
                    ('Rabu', '16:00 - 18:00 WIB', 'Kihon & Kata Dasar', 'Dojo Utama', 'Senpai Pembina'),
                    ('Sabtu', '15:30 - 18:00 WIB', 'Kumite & Fisik Atlet', 'Dojo Utama', 'Senpai Pembina'),
                    ('Minggu', '08:00 - 10:30 WIB', 'Latihan Gabungan & Simulasi Ujian Kyu', 'Aula GOR', 'Senpai Pembina')
                ");
            }
        } catch (Exception $e) {
            // Abaikan jika sudah sesuai
        }
    }

    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getWhere($tabel, $where)
    {
        $setCondition = [];
        foreach ($where as $key => $value) {
            $setCondition[] = $key . "=" . $this->db->quote((string)$value);
        }
        $s = "SELECT * FROM $tabel WHERE " . implode(" AND ", $setCondition);
        $query = $this->db->prepare($s);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get($tabel, $where)
    {
        $setCondition = [];
        foreach ($where as $key => $value) {
            $setCondition[] = $key . "=" . $this->db->quote((string)$value);
        }
        $s = "SELECT * FROM $tabel WHERE " . implode(" AND ", $setCondition) . " LIMIT 1";
        $query = $this->db->prepare($s);
        $query->execute();
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function countWhere($tabel, $where)
    {
        $setCondition = [];
        foreach ($where as $key => $value) {
            $setCondition[] = $key . "=" . $this->db->quote((string)$value);
        }
        $query = $this->db->prepare("SELECT * FROM $tabel WHERE " . implode(" AND ", $setCondition));
        $query->execute();
        return $query->rowCount();
    }

    public function del($tabel, $where)
    {
        $setCondition = [];
        foreach ($where as $key => $value) {
            $setCondition[] = $key . "=" . $this->db->quote((string)$value);
        }
        $query = $this->db->prepare("DELETE FROM $tabel WHERE " . implode(" AND ", $setCondition));
        $query->execute();
        return $query->rowCount();
    }

    public function insert($table, $data = [])
    {
        try {
            $columnsString = implode(',', array_keys($data));
            $valuesArray = array_values($data);
            $valuesPlaceholder = rtrim(str_repeat('?,', count($valuesArray)), ',');
            $query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)";
            $statement = $this->db->prepare($query);
            $statement->execute($valuesArray);
            return 1;
        } catch (\PDOException $e) {
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $setExp = [];
            foreach ($setvals as $key => $value) {
                $setExp[] = $key . "=" . $this->db->quote((string)$value);
            }
            $setCondition = [];
            foreach ($condition as $key => $value) {
                $setCondition[] = $key . "=" . $this->db->quote((string)$value);
            }
            $stmt = $this->db->prepare("UPDATE $tabel SET " . implode(", ", $setExp) . " WHERE " . implode(" AND ", $setCondition));
            $stmt->execute();
            return 1;
        } catch (Exception $e) {
            return 0;
        }
    }

    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
