
<?php

// CLASS DATABASE
// Cetakan untuk membuat objek yang bertugas mengelola koneksi
// dan operasi CRUD ke database HikeMate.
class Database
{
    // PROPERTY KONEKSI DATABASE
    // Menyimpan objek koneksi PDO dan informasi database.
    private $db;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "db_hikemate";
    private $port = "3306";


    // CONSTRUCTOR
    // Otomatis dijalankan ketika objek Database dibuat dengan new Database().
    // Bertugas menghubungkan PHP dengan database MySQL.
    public function __construct()
    {
        $this->db = new PDO(
            "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname",
            $this->username,
            $this->password
        );

        // Mengatur agar error database menghasilkan exception.
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Mengatur hasil query agar berbentuk associative array.
        $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }


    // BUILD WHERE
    // Membuat kondisi WHERE dari array.
    // Contoh: ["id" => 1] menjadi "id=?" dengan nilai [1].
    // Method private berarti hanya digunakan dari dalam class Database.
    private function buildWhere($where)
    {
        $parts = [];
        $values = [];

        foreach ($where as $key => $value) {
            $parts[] = "$key=?";
            $values[] = $value;
        }

        return [implode(" AND ", $parts), $values];
    }


    // SHOW
    // Mengambil seluruh data dari tabel yang ditentukan.
    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();

        return $query->fetchAll();
    }


    // GET WHERE
    // Mengambil seluruh data yang memenuhi kondisi WHERE.
    public function getWhere($tabel, $where)
    {
        list($cond, $vals) = $this->buildWhere($where);

        $query = $this->db->prepare("SELECT * FROM $tabel WHERE $cond");
        $query->execute($vals);

        return $query->fetchAll();
    }


    // GET
    // Mengambil satu data pertama yang memenuhi kondisi WHERE.
    public function get($tabel, $where)
    {
        list($cond, $vals) = $this->buildWhere($where);

        $query = $this->db->prepare("SELECT * FROM $tabel WHERE $cond LIMIT 1");
        $query->execute($vals);

        return $query->fetch();
    }


    
    // COUNT WHERE
    // Menghitung jumlah data dalam tabel.
    // Bisa menggunakan kondisi WHERE atau menghitung seluruh data.
    public function countWhere($tabel, $where = [])
    {
        $sql = "SELECT COUNT(*) AS total FROM $tabel";
        $vals = [];

        // Jika kondisi tidak kosong, tambahkan WHERE.
        if (!empty($where)) {
            list($cond, $vals) = $this->buildWhere($where);
            $sql .= " WHERE $cond";
        }

        $query = $this->db->prepare($sql);
        $query->execute($vals);

        return $query->fetch()['total'];
    }


    // DELETE
    // Menghapus data dari tabel berdasarkan kondisi WHERE.
    public function del($tabel, $where)
    {
        list($cond, $vals) = $this->buildWhere($where);

        $query = $this->db->prepare("DELETE FROM $tabel WHERE $cond");
        $query->execute($vals);

        return $query->rowCount();
    }

        // INSERT
    // Menambahkan data baru ke dalam tabel database.
    public function insert($table, $data = [])
    {
        try {
            // Mengambil nama kolom dari array.
            $columns = implode(',', array_keys($data));

            // Membuat placeholder (?) sesuai jumlah data.
            $placeholder = implode(',', array_fill(0, count($data), '?'));

            // Menyiapkan perintah INSERT.
            $statement = $this->db->prepare(
                "INSERT INTO $table ($columns) VALUES ($placeholder)"
            );

            // Menjalankan query dengan nilai dari array.
            $statement->execute(array_values($data));

            // Mengembalikan 1 jika berhasil.
            return 1;

        } catch (PDOException $e) {

            // Mengembalikan 0 jika terjadi kesalahan.
            return 0;
        }
    }

        // SAVE
    // Memperbarui data yang sudah ada berdasarkan kondisi tertentu.
    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            // Menyiapkan bagian kolom dan placeholder untuk UPDATE.
            $set = [];
            $vals = [];

            foreach ($setvals as $key => $value) {
                $set[] = "$key=?";
                $vals[] = $value;
            }

            // Membuat kondisi WHERE.
            list($cond, $condVals) = $this->buildWhere($condition);

            // Menyiapkan query UPDATE.
            $stmt = $this->db->prepare(
                "UPDATE $tabel SET " . implode(", ", $set) . " WHERE $cond"
            );

            // Menggabungkan nilai UPDATE dan nilai WHERE.
            $stmt->execute(array_merge($vals, $condVals));

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

        // SQL
    // Menjalankan query SQL yang ditulis secara langsung.
    public function sql($sql)
    {
        $query = $this->db->prepare($sql);

        $query->execute();

        return $query->fetchAll();
    }
}

?>
