<?php
declare(strict_types=1);

class Nilai
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public static function hitungAkhir(float $tugas, float $uts, float $uas): float
    {
        return round(($tugas * 0.20) + ($uts * 0.30) + ($uas * 0.50), 2);
    }

    public static function nilaiHuruf(float $nilai): string
    {
        if ($nilai >= 85) return 'A';
        if ($nilai >= 75) return 'B';
        if ($nilai >= 65) return 'C';
        if ($nilai >= 50) return 'D';
        return 'E';
    }

    public static function statusKelulusan(string $huruf): string
    {
        return in_array($huruf, ['A', 'B', 'C'], true) ? 'Lulus' : 'Tidak Lulus';
    }

    public function all(array $filters = []): array
    {
        $sql = 'SELECT n.*, m.nim, m.nama, m.program_studi, m.semester,
                       mk.kode_mk, mk.nama_mk
                FROM nilai n
                JOIN mahasiswa m ON m.id = n.mahasiswa_id
                JOIN mata_kuliah mk ON mk.id = n.mata_kuliah_id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= ' AND (m.nim LIKE :search OR m.nama LIKE :search OR mk.kode_mk LIKE :search OR mk.nama_mk LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['mahasiswa_id'])) {
            $sql .= ' AND n.mahasiswa_id = :mahasiswa_id';
            $params['mahasiswa_id'] = (int) $filters['mahasiswa_id'];
        }
        if (!empty($filters['mata_kuliah_id'])) {
            $sql .= ' AND n.mata_kuliah_id = :mata_kuliah_id';
            $params['mata_kuliah_id'] = (int) $filters['mata_kuliah_id'];
        }
        if (!empty($filters['semester'])) {
            $sql .= ' AND m.semester = :semester';
            $params['semester'] = (int) $filters['semester'];
        }
        $sql .= ' ORDER BY m.nama ASC, mk.nama_mk ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM nilai WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO nilai (mahasiswa_id, mata_kuliah_id, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, nilai_huruf, status_kelulusan)
             VALUES (:mahasiswa_id, :mata_kuliah_id, :nilai_tugas, :nilai_uts, :nilai_uas, :nilai_akhir, :nilai_huruf, :status_kelulusan)'
        );
        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->pdo->prepare(
            'UPDATE nilai SET mahasiswa_id = :mahasiswa_id, mata_kuliah_id = :mata_kuliah_id,
             nilai_tugas = :nilai_tugas, nilai_uts = :nilai_uts, nilai_uas = :nilai_uas,
             nilai_akhir = :nilai_akhir, nilai_huruf = :nilai_huruf,
             status_kelulusan = :status_kelulusan WHERE id = :id'
        );
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM nilai WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM nilai')->fetchColumn();
    }

    public function average(): float
    {
        $value = $this->pdo->query('SELECT AVG(nilai_akhir) FROM nilai')->fetchColumn();
        return $value === false || $value === null ? 0.0 : round((float) $value, 2);
    }

    public function distribution(): array
    {
        $result = $this->pdo->query(
            'SELECT nilai_huruf, COUNT(*) AS total FROM nilai GROUP BY nilai_huruf'
        )->fetchAll();
        $distribution = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0];
        foreach ($result as $row) {
            $distribution[$row['nilai_huruf']] = (int) $row['total'];
        }
        return $distribution;
    }
}
