<?php

// Model untuk mengelola data pesanan pada tabel pesanan
class PesananModel
{
    private PDO $db;

    // Menyimpan koneksi PDO untuk digunakan oleh seluruh kueri pesanan
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil seluruh data pesanan beserta detail menu dan nama pelanggan
    public function getAll(): array
    {
        $sql = 'SELECT p.id, p.id_menu, m.nama_menu, m.harga, p.id_pelanggan, pl.nama_pelanggan, p.jumlah, p.tanggal_pesan
                FROM pesanan p
                INNER JOIN menu m ON p.id_menu = m.id
                INNER JOIN pelanggan pl ON p.id_pelanggan = pl.id
                ORDER BY p.id ASC';
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu data pesanan berdasarkan id
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_menu, id_pelanggan, jumlah, tanggal_pesan FROM pesanan WHERE id = :id'
        );
        $stmt->execute([
            ':id' => $id,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambahkan data pesanan baru ke database
    public function create(int $idMenu, int $idPelanggan, int $jumlah, string $tanggalPesan): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pesanan (id_menu, id_pelanggan, jumlah, tanggal_pesan)
             VALUES (:id_menu, :id_pelanggan, :jumlah, :tanggal_pesan)'
        );

        return $stmt->execute([
            ':id_menu' => $idMenu,
            ':id_pelanggan' => $idPelanggan,
            ':jumlah' => $jumlah,
            ':tanggal_pesan' => $tanggalPesan,
        ]);
    }

    // Memperbarui data pesanan yang sudah ada berdasarkan id
    public function update(int $id, int $idMenu, int $idPelanggan, int $jumlah, string $tanggalPesan): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE pesanan
             SET id_menu = :id_menu,
                 id_pelanggan = :id_pelanggan,
                 jumlah = :jumlah,
                 tanggal_pesan = :tanggal_pesan
             WHERE id = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':id_menu' => $idMenu,
            ':id_pelanggan' => $idPelanggan,
            ':jumlah' => $jumlah,
            ':tanggal_pesan' => $tanggalPesan,
        ]);
    }

    // Menghapus data pesanan berdasarkan id
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM pesanan WHERE id = :id');

        return $stmt->execute([
            ':id' => $id,
        ]);
    }
}
