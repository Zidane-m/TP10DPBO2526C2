<?php

// ViewModel untuk menyiapkan data pelanggan dan menghubungkannya ke template HTML
class PelangganViewModel
{
    private PelangganModel $model;

    // Menyimpan objek PelangganModel yang dipakai untuk mengambil dan mengubah data
    public function __construct(PelangganModel $model)
    {
        $this->model = $model;
    }

    // Merender halaman daftar pelanggan dengan mengisi baris tabel ke template
    public function renderList(string $viewPath): string
    {
        $daftarPelanggan = $this->model->getAll();
        $rowsHtml = '';

        foreach ($daftarPelanggan as $item) {
            $id = (int) $item['id'];
            $nama = $this->escape((string) $item['nama_pelanggan']);
            $noHp = $this->escape((string) $item['no_hp']);

            $rowsHtml .= "<tr>
                <td>{$nama}</td>
                <td>{$noHp}</td>
                <td class=\"action-cell\">
                    <a class=\"action-link action-edit\" href=\"index.php?entity=pelanggan&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=pelanggan&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus pelanggan ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Pelanggan';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{pelanggan_rows}}' => $rowsHtml !== '' ? $rowsHtml : '<tr><td colspan="3">Data kosong</td></tr>',
        ]);
    }

    // Merender halaman formulir tambah atau ubah data pelanggan
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $pelanggan = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $pelanggan !== null;

        $formTitle = $isEdit ? 'Edit Pelanggan' : 'Tambah Pelanggan';
        $formAction = $isEdit
            ? 'index.php?entity=pelanggan&action=update&id=' . (int) $pelanggan['id']
            : 'index.php?entity=pelanggan&action=save';
        $namaPelanggan = $isEdit ? $this->escape((string) $pelanggan['nama_pelanggan']) : '';
        $noHp = $isEdit ? $this->escape((string) $pelanggan['no_hp']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_pelanggan}}' => $namaPelanggan,
            '{{no_hp}}' => $noHp,
        ]);
    }

    // Meneruskan perintah penambahan pelanggan baru ke model
    public function addPelanggan(string $namaPelanggan, string $noHp): bool
    {
        return $this->model->create($namaPelanggan, $noHp);
    }

    // Meneruskan perintah pembaruan data pelanggan ke model
    public function updatePelanggan(int $id, string $namaPelanggan, string $noHp): bool
    {
        return $this->model->update($id, $namaPelanggan, $noHp);
    }

    // Meneruskan perintah penghapusan data pelanggan ke model
    public function deletePelanggan(int $id): bool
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
                '',
                '',
                'active',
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
