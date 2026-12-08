<?php

// Model untuk mengelola data menu kedai kopi pada tabel menu
class MenuModel
{
    private PDO $db;

    // Menyimpan koneksi PDO untuk digunakan oleh seluruh kueri menu
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil seluruh data menu beserta nama kategorinya
    public function getAll(): array
    {
        $sql = 'SELECT m.id, m.id_kategori, k.nama_kategori, m.nama_menu, m.harga
                FROM menu m
                INNER JOIN kategori k ON m.id_kategori = k.id
                ORDER BY m.id ASC';
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu data menu berdasarkan id
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_kategori, nama_menu, harga FROM menu WHERE id = :id'
        );
        $stmt->execute([
            ':id' => $id,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambahkan data menu baru ke database
    public function create(int $idKategori, string $namaMenu, int $harga): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO menu (id_kategori, nama_menu, harga) VALUES (:id_kategori, :nama_menu, :harga)'
        );

        return $stmt->execute([
            ':id_kategori' => $idKategori,
            ':nama_menu' => $namaMenu,
            ':harga' => $harga,
        ]);
    }

    // Memperbarui data menu yang sudah ada berdasarkan id
    public function update(int $id, int $idKategori, string $namaMenu, int $harga): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE menu SET id_kategori = :id_kategori, nama_menu = :nama_menu, harga = :harga WHERE id = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':id_kategori' => $idKategori,
            ':nama_menu' => $namaMenu,
            ':harga' => $harga,
        ]);
    }

    // Menghapus data menu berdasarkan id
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM menu WHERE id = :id');

        return $stmt->execute([
            ':id' => $id,
        ]);
    }
}
