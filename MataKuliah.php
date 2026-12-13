<?php
declare(strict_types=1);

class MataKuliah
{
    protected PDO $pdo;
    private array $data = [];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function setData(array $data): void
    {
        $this->data = $data;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function all(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM mata_kuliah
                 WHERE kode_mk LIKE :search OR nama_mk LIKE :search OR dosen_pengampu LIKE :search
                 ORDER BY nama_mk ASC'
            );
            $stmt->execute(['search' => '%' . $search . '%']);
        } else {
            $stmt = $this->pdo->query('SELECT * FROM mata_kuliah ORDER BY nama_mk ASC');
        }
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM mata_kuliah WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, dosen_pengampu)
             VALUES (:kode_mk, :nama_mk, :sks, :dosen_pengampu)'
        );
        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->pdo->prepare(
            'UPDATE mata_kuliah SET kode_mk = :kode_mk, nama_mk = :nama_mk,
             sks = :sks, dosen_pengampu = :dosen_pengampu WHERE id = :id'
        );
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM mata_kuliah WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM mata_kuliah')->fetchColumn();
    }
}
