<?php

// Model untuk mengelola data kategori menu pada tabel kategori
class KategoriModel
{
    private PDO $db;

    // Menyimpan koneksi PDO untuk digunakan oleh seluruh kueri kategori
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil seluruh data kategori dari database
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nama_kategori, deskripsi FROM kategori ORDER BY id ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu data kategori berdasarkan id
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nama_kategori, deskripsi FROM kategori WHERE id = :id');
        $stmt->execute([
            ':id' => $id,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambahkan data kategori baru ke database
    public function create(string $namaKategori, string $deskripsi): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO kategori (nama_kategori, deskripsi) VALUES (:nama_kategori, :deskripsi)'
        );

        return $stmt->execute([
            ':nama_kategori' => $namaKategori,
            ':deskripsi' => $deskripsi,
        ]);
    }

    // Memperbarui data kategori yang sudah ada berdasarkan id
    public function update(int $id, string $namaKategori, string $deskripsi): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE kategori SET nama_kategori = :nama_kategori, deskripsi = :deskripsi WHERE id = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':nama_kategori' => $namaKategori,
            ':deskripsi' => $deskripsi,
        ]);
    }

    // Menghapus data kategori berdasarkan id
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = :id');

        return $stmt->execute([
            ':id' => $id,
        ]);
    }
}
