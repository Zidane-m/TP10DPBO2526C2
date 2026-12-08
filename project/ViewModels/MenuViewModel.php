<?php

// ViewModel untuk menyiapkan data menu dan menghubungkannya ke template HTML
class MenuViewModel
{
    private MenuModel $menuModel;
    private KategoriModel $kategoriModel;

    // Menyimpan MenuModel dan KategoriModel untuk operasi CRUD serta opsi dropdown kategori
    public function __construct(MenuModel $menuModel, KategoriModel $kategoriModel)
    {
        $this->menuModel = $menuModel;
        $this->kategoriModel = $kategoriModel;
    }

    // Merender halaman daftar menu beserta kategori dan harga berformat rupiah
    public function renderList(string $viewPath): string
    {
        $daftarMenu = $this->menuModel->getAll();
        $rowsHtml = '';

        foreach ($daftarMenu as $item) {
            $id = (int) $item['id'];
            $namaMenu = $this->escape((string) $item['nama_menu']);
            $namaKategori = $this->escape((string) $item['nama_kategori']);
            $harga = 'Rp ' . number_format((int) $item['harga'], 0, ',', '.');

            $rowsHtml .= "<tr>
                <td>{$namaMenu}</td>
                <td>{$namaKategori}</td>
                <td>{$harga}</td>
                <td class=\"action-cell\">
                    <a class=\"action-link action-edit\" href=\"index.php?entity=menu&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=menu&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus menu ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Menu';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{menu_rows}}' => $rowsHtml !== '' ? $rowsHtml : '<tr><td colspan="4">Data kosong</td></tr>',
        ]);
    }

    // Merender halaman formulir tambah atau ubah data menu dengan pilihan kategori
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $menu = $id !== null ? $this->menuModel->getById($id) : null;
        $isEdit = $menu !== null;

        $formTitle = $isEdit ? 'Edit Menu' : 'Tambah Menu';
        $formAction = $isEdit
            ? 'index.php?entity=menu&action=update&id=' . (int) $menu['id']
            : 'index.php?entity=menu&action=save';
        $selectedKategori = $isEdit ? (int) $menu['id_kategori'] : 0;
        $namaMenu = $isEdit ? $this->escape((string) $menu['nama_menu']) : '';
        $harga = $isEdit ? $this->escape((string) $menu['harga']) : '';

        $daftarKategori = $this->kategoriModel->getAll();
        $kategoriOptions = '<option value="">-- Pilih Kategori --</option>';

        foreach ($daftarKategori as $kategori) {
            $katId = (int) $kategori['id'];
            $katNama = $this->escape((string) $kategori['nama_kategori']);
            $selected = $katId === $selectedKategori ? ' selected' : '';
            $kategoriOptions .= "<option value=\"{$katId}\"{$selected}>{$katNama}</option>";
        }

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{kategori_options}}' => $kategoriOptions,
            '{{nama_menu}}' => $namaMenu,
            '{{harga}}' => $harga,
        ]);
    }

    // Meneruskan perintah penambahan menu baru ke model
    public function addMenu(int $idKategori, string $namaMenu, int $harga): bool
    {
        return $this->menuModel->create($idKategori, $namaMenu, $harga);
    }

    // Meneruskan perintah pembaruan data menu ke model
    public function updateMenu(int $id, int $idKategori, string $namaMenu, int $harga): bool
    {
        return $this->menuModel->update($id, $idKategori, $namaMenu, $harga);
    }

    // Meneruskan perintah penghapusan data menu ke model
    public function deleteMenu(int $id): bool
    {
        return $this->menuModel->delete($id);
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
                'active',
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
