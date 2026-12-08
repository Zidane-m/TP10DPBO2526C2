<?php

// ViewModel untuk menyiapkan data kategori dan menghubungkannya ke template HTML
class KategoriViewModel
{
    private KategoriModel $model;

    // Menyimpan objek KategoriModel yang dipakai untuk mengambil dan mengubah data
    public function __construct(KategoriModel $model)
    {
        $this->model = $model;
    }

    // Merender halaman daftar kategori dengan mengisi baris tabel ke template
    public function renderList(string $viewPath): string
    {
        $daftarKategori = $this->model->getAll();
        $rowsHtml = '';

        foreach ($daftarKategori as $item) {
            $id = (int) $item['id'];
            $nama = $this->escape((string) $item['nama_kategori']);
            $deskripsi = $this->escape((string) $item['deskripsi']);

            $rowsHtml .= "<tr>
                <td>{$nama}</td>
                <td>{$deskripsi}</td>
                <td class=\"action-cell\">
                    <a class=\"action-link action-edit\" href=\"index.php?entity=kategori&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=kategori&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus kategori ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Kategori';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{kategori_rows}}' => $rowsHtml !== '' ? $rowsHtml : '<tr><td colspan="3">Data kosong</td></tr>',
        ]);
    }

    // Merender halaman formulir tambah atau ubah data kategori
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $kategori = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $kategori !== null;

        $formTitle = $isEdit ? 'Edit Kategori' : 'Tambah Kategori';
        $formAction = $isEdit
            ? 'index.php?entity=kategori&action=update&id=' . (int) $kategori['id']
            : 'index.php?entity=kategori&action=save';
        $namaKategori = $isEdit ? $this->escape((string) $kategori['nama_kategori']) : '';
        $deskripsi = $isEdit ? $this->escape((string) $kategori['deskripsi']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_kategori}}' => $namaKategori,
            '{{deskripsi}}' => $deskripsi,
        ]);
    }

    // Meneruskan perintah penambahan kategori baru ke model
    public function addKategori(string $namaKategori, string $deskripsi): bool
    {
        return $this->model->create($namaKategori, $deskripsi);
    }

    // Meneruskan perintah pembaruan data kategori ke model
    public function updateKategori(int $id, string $namaKategori, string $deskripsi): bool
    {
        return $this->model->update($id, $namaKategori, $deskripsi);
    }

    // Meneruskan perintah penghapusan data kategori ke model
    public function deleteKategori(int $id): bool
    {
        return $this->model->delete($id);
    }

    // Menggabungkan template konten dan layout utama dengan mengganti seluruh placeholder
    private function renderView(string $viewPath, string $title, array $replacements): string
    {
        $contentTemplate = (string) file_get_contents($viewPath);
        $content = str_replace(array_keys($replacements), array_values($replacements), $contentTemplate);

        $layoutPath = dirname($viewPath) . '/layout.html';
        $layoutTemplate = (string) file_get_contents($layoutPath);

        return str_replace(
            [
                '{{title}}',
                '{{nav_kategori}}',
                '{{nav_menu}}',
                '{{nav_pelanggan}}',
                '{{nav_pesanan}}',
                '{{content}}',
            ],
            [
                $this->escape($title),
                'active',
                '',
                '',
                '',
                $content,
            ],
            $layoutTemplate
        );
    }

    // Membersihkan karakter khusus HTML agar aman saat ditampilkan di halaman
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
