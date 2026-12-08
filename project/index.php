<?php

/*
 * Saya Muhammad Zidan Mirza Fedrieka dengan NIM 2507692 mengerjakan Tugas Praktikum 10
 * dalam mata kuliah Desain Pemrograman Berorientasi Objek untuk keberkahan-Nya
 * maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.
 */

// Entry point aplikasi yang mengatur routing antara entitas dan aksi CRUD
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/KategoriModel.php';
require_once __DIR__ . '/Models/MenuModel.php';
require_once __DIR__ . '/Models/PelangganModel.php';
require_once __DIR__ . '/Models/PesananModel.php';
require_once __DIR__ . '/ViewModels/KategoriViewModel.php';
require_once __DIR__ . '/ViewModels/MenuViewModel.php';
require_once __DIR__ . '/ViewModels/PelangganViewModel.php';
require_once __DIR__ . '/ViewModels/PesananViewModel.php';

// Membaca parameter entitas dan aksi dari URL
$entity = $_GET['entity'] ?? 'kategori';
$action = $_GET['action'] ?? 'list';

if ($entity === 'kategori') {
    $model = new KategoriModel($pdo);
    $vm = new KategoriViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/kategori_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/kategori_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/kategori_form.html', $id);
            break;
        case 'save':
            $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
            $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
            $vm->addKategori($namaKategori, $deskripsi);
            header('Location: index.php?entity=kategori&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
            $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
            $vm->updateKategori($id, $namaKategori, $deskripsi);
            header('Location: index.php?entity=kategori&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteKategori($id);
            header('Location: index.php?entity=kategori&action=list');
            exit;
        default:
            echo 'Aksi tidak valid.';
            break;
    }
} elseif ($entity === 'menu') {
    $menuModel = new MenuModel($pdo);
    $kategoriModel = new KategoriModel($pdo);
    $vm = new MenuViewModel($menuModel, $kategoriModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/menu_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/menu_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/menu_form.html', $id);
            break;
        case 'save':
            $idKategori = (int) ($_POST['id_kategori'] ?? 0);
            $namaMenu = trim((string) ($_POST['nama_menu'] ?? ''));
            $harga = (int) ($_POST['harga'] ?? 0);
            $vm->addMenu($idKategori, $namaMenu, $harga);
            header('Location: index.php?entity=menu&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $idKategori = (int) ($_POST['id_kategori'] ?? 0);
            $namaMenu = trim((string) ($_POST['nama_menu'] ?? ''));
            $harga = (int) ($_POST['harga'] ?? 0);
            $vm->updateMenu($id, $idKategori, $namaMenu, $harga);
            header('Location: index.php?entity=menu&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteMenu($id);
            header('Location: index.php?entity=menu&action=list');
            exit;
        default:
            echo 'Aksi tidak valid.';
            break;
    }
} elseif ($entity === 'pelanggan') {
    $model = new PelangganModel($pdo);
    $vm = new PelangganViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/pelanggan_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/pelanggan_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/pelanggan_form.html', $id);
            break;
        case 'save':
            $namaPelanggan = trim((string) ($_POST['nama_pelanggan'] ?? ''));
            $noHp = trim((string) ($_POST['no_hp'] ?? ''));
            $vm->addPelanggan($namaPelanggan, $noHp);
            header('Location: index.php?entity=pelanggan&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $namaPelanggan = trim((string) ($_POST['nama_pelanggan'] ?? ''));
            $noHp = trim((string) ($_POST['no_hp'] ?? ''));
            $vm->updatePelanggan($id, $namaPelanggan, $noHp);
            header('Location: index.php?entity=pelanggan&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deletePelanggan($id);
            header('Location: index.php?entity=pelanggan&action=list');
            exit;
        default:
            echo 'Aksi tidak valid.';
            break;
    }
} elseif ($entity === 'pesanan') {
    $pesananModel = new PesananModel($pdo);
    $menuModel = new MenuModel($pdo);
    $pelangganModel = new PelangganModel($pdo);
    $vm = new PesananViewModel($pesananModel, $menuModel, $pelangganModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/pesanan_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/pesanan_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/pesanan_form.html', $id);
            break;
        case 'save':
            $idMenu = (int) ($_POST['id_menu'] ?? 0);
            $idPelanggan = (int) ($_POST['id_pelanggan'] ?? 0);
            $jumlah = (int) ($_POST['jumlah'] ?? 1);
            $tanggalPesan = trim((string) ($_POST['tanggal_pesan'] ?? date('Y-m-d')));
            $vm->addPesanan($idMenu, $idPelanggan, $jumlah, $tanggalPesan);
            header('Location: index.php?entity=pesanan&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $idMenu = (int) ($_POST['id_menu'] ?? 0);
            $idPelanggan = (int) ($_POST['id_pelanggan'] ?? 0);
            $jumlah = (int) ($_POST['jumlah'] ?? 1);
            $tanggalPesan = trim((string) ($_POST['tanggal_pesan'] ?? date('Y-m-d')));
            $vm->updatePesanan($id, $idMenu, $idPelanggan, $jumlah, $tanggalPesan);
            header('Location: index.php?entity=pesanan&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deletePesanan($id);
            header('Location: index.php?entity=pesanan&action=list');
            exit;
        default:
            echo 'Aksi tidak valid.';
            break;
    }
} else {
    echo 'Entitas tidak valid.';
}
