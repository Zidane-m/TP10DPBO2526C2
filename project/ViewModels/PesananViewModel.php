<?php

// ViewModel untuk menyiapkan data pesanan dan menghubungkannya ke template HTML
class PesananViewModel
{
    private PesananModel $pesananModel;
    private MenuModel $menuModel;
    private PelangganModel $pelangganModel;

    // Menyimpan PesananModel, MenuModel, dan PelangganModel untuk operasi CRUD serta dropdown relasi
    public function __construct(
        PesananModel $pesananModel,
        MenuModel $menuModel,
        PelangganModel $pelangganModel
    ) {
        $this->pesananModel = $pesananModel;
        $this->menuModel = $menuModel;
        $this->pelangganModel = $pelangganModel;
    }

    // Merender halaman daftar pesanan lengkap dengan perhitungan total harga
    public function renderList(string $viewPath): string
    {
        $daftarPesanan = $this->pesananModel->getAll();
        $rowsHtml = '';

        foreach ($daftarPesanan as $item) {
            $id = (int) $item['id'];
            $tanggal = $this->escape((string) $item['tanggal_pesan']);
            $namaPelanggan = $this->escape((string) $item['nama_pelanggan']);
            $namaMenu = $this->escape((string) $item['nama_menu']);
            $jumlah = (int) $item['jumlah'];
            $totalHarga = 'Rp ' . number_format($jumlah * (int) $item['harga'], 0, ',', '.');

            $rowsHtml .= "<tr>
                <td>{$tanggal}</td>
                <td>{$namaPelanggan}</td>
                <td>{$namaMenu}</td>
                <td>{$jumlah}</td>
                <td>{$totalHarga}</td>
                <td class=\"action-cell\">
                    <a class=\"action-link action-edit\" href=\"index.php?entity=pesanan&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=pesanan&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus pesanan ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Pesanan';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{pesanan_rows}}' => $rowsHtml !== '' ? $rowsHtml : '<tr><td colspan="6">Data kosong</td></tr>',
        ]);
    }

    // Merender halaman formulir tambah atau ubah data pesanan dengan pilihan pelanggan dan menu
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $pesanan = $id !== null ? $this->pesananModel->getById($id) : null;
        $isEdit = $pesanan !== null;

        $formTitle = $isEdit ? 'Edit Pesanan' : 'Tambah Pesanan';
        $formAction = $isEdit
            ? 'index.php?entity=pesanan&action=update&id=' . (int) $pesanan['id']
            : 'index.php?entity=pesanan&action=save';
        $selectedPelanggan = $isEdit ? (int) $pesanan['id_pelanggan'] : 0;
        $selectedMenu = $isEdit ? (int) $pesanan['id_menu'] : 0;
        $jumlah = $isEdit ? $this->escape((string) $pesanan['jumlah']) : '1';
        $tanggalPesan = $isEdit ? $this->escape((string) $pesanan['tanggal_pesan']) : date('Y-m-d');

        $daftarPelanggan = $this->pelangganModel->getAll();
        $pelangganOptions = '<option value="">-- Pilih Pelanggan --</option>';

        foreach ($daftarPelanggan as $pelanggan) {
            $pelId = (int) $pelanggan['id'];
            $pelNama = $this->escape((string) $pelanggan['nama_pelanggan']);
            $selected = $pelId === $selectedPelanggan ? ' selected' : '';
            $pelangganOptions .= "<option value=\"{$pelId}\"{$selected}>{$pelNama}</option>";
        }

        $daftarMenu = $this->menuModel->getAll();
        $menuOptions = '<option value="">-- Pilih Menu --</option>';

        foreach ($daftarMenu as $menu) {
            $menuId = (int) $menu['id'];
            $menuNama = $this->escape((string) $menu['nama_menu']);
            $menuHarga = 'Rp ' . number_format((int) $menu['harga'], 0, ',', '.');
            $selected = $menuId === $selectedMenu ? ' selected' : '';
            $menuOptions .= "<option value=\"{$menuId}\"{$selected}>{$menuNama} ({$menuHarga})</option>";
        }

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{pelanggan_options}}' => $pelangganOptions,
            '{{menu_options}}' => $menuOptions,
            '{{jumlah}}' => $jumlah,
            '{{tanggal_pesan}}' => $tanggalPesan,
        ]);
    }

    // Meneruskan perintah penambahan pesanan baru ke model
    public function addPesanan(int $idMenu, int $idPelanggan, int $jumlah, string $tanggalPesan): bool
    {
        return $this->pesananModel->create($idMenu, $idPelanggan, $jumlah, $tanggalPesan);
    }

    // Meneruskan perintah pembaruan data pesanan ke model
    public function updatePesanan(int $id, int $idMenu, int $idPelanggan, int $jumlah, string $tanggalPesan): bool
    {
        return $this->pesananModel->update($id, $idMenu, $idPelanggan, $jumlah, $tanggalPesan);
    }

    // Meneruskan perintah penghapusan data pesanan ke model
    public function deletePesanan(int $id): bool
    {
        return $this->pesananModel->delete($id);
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
                '',
                'active',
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
