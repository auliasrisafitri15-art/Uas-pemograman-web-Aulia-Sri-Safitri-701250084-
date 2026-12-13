<?php
declare(strict_types=1);

class Mahasiswa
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
                'SELECT * FROM mahasiswa
                 WHERE nim LIKE :search OR nama LIKE :search OR program_studi LIKE :search
                 ORDER BY nama ASC'
            );
            $stmt->execute(['search' => '%' . $search . '%']);
        } else {
            $stmt = $this->pdo->query('SELECT * FROM mahasiswa ORDER BY nama ASC');
        }
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM mahasiswa WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByNim(string $nim): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM mahasiswa WHERE nim = :nim');
        $stmt->execute(['nim' => $nim]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO mahasiswa (nim, nama, program_studi, semester, jenis_kelamin)
             VALUES (:nim, :nama, :program_studi, :semester, :jenis_kelamin)'
        );
        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->pdo->prepare(
            'UPDATE mahasiswa SET nim = :nim, nama = :nama, program_studi = :program_studi,
             semester = :semester, jenis_kelamin = :jenis_kelamin WHERE id = :id'
        );
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM mahasiswa WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM mahasiswa')->fetchColumn();
    }
}
