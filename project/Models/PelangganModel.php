<?php

// Model untuk mengelola data pelanggan pada tabel pelanggan
class PelangganModel
{
    private PDO $db;

    // Menyimpan koneksi PDO untuk digunakan oleh seluruh kueri pelanggan
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil seluruh data pelanggan dari database
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nama_pelanggan, no_hp FROM pelanggan ORDER BY id ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu data pelanggan berdasarkan id
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nama_pelanggan, no_hp FROM pelanggan WHERE id = :id');
        $stmt->execute([
            ':id' => $id,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambahkan data pelanggan baru ke database
    public function create(string $namaPelanggan, string $noHp): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pelanggan (nama_pelanggan, no_hp) VALUES (:nama_pelanggan, :no_hp)'
        );

        return $stmt->execute([
            ':nama_pelanggan' => $namaPelanggan,
            ':no_hp' => $noHp,
        ]);
    }

    // Memperbarui data pelanggan yang sudah ada berdasarkan id
    public function update(int $id, string $namaPelanggan, string $noHp): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE pelanggan SET nama_pelanggan = :nama_pelanggan, no_hp = :no_hp WHERE id = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':nama_pelanggan' => $namaPelanggan,
            ':no_hp' => $noHp,
        ]);
    }

    // Menghapus data pelanggan berdasarkan id
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM pelanggan WHERE id = :id');

        return $stmt->execute([
            ':id' => $id,
        ]);
    }
}
