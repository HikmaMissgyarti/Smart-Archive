<?php
header('Content-Type: application/json');

function out($data, $code = 200) { http_response_code($code); echo json_encode($data); exit; }
function fail($msg) { out(['error' => $msg], 400); }

try {
    require 'config.php';
    $action = $_GET['action'] ?? '';

    if ($action === 'list') {
        out([
            'folders'   => $pdo->query('SELECT id, nama, parent_id FROM folders ORDER BY nama')->fetchAll(),
            'documents' => $pdo->query('SELECT id, nama, folder_id, ukuran FROM documents ORDER BY nama')->fetchAll(),
        ]);
    }

    if ($action === 'download') {
        $q = $pdo->prepare('SELECT nama, nama_file FROM documents WHERE id = ?');
        $q->execute([(int)($_GET['id'] ?? 0)]);
        $d = $q->fetch();
        $path = $d ? __DIR__ . '/uploads/' . $d['nama_file'] : '';
        if (!$d || !is_file($path)) fail('File tidak ditemukan.');
        header('Content-Type: application/octet-stream');
        header("Content-Disposition: attachment; filename*=UTF-8''" . rawurlencode($d['nama']));
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    // Aksi yang mengubah data hanya boleh dari aplikasi ini
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_APP'] ?? '') !== 'arsip') {
        fail('Permintaan tidak valid.');
    }
    $parent = !empty($_POST['parent']) ? (int)$_POST['parent'] : null;
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'add_folder') {
        $nama = trim($_POST['nama'] ?? '');
        if ($nama === '' || strlen($nama) > 100) fail('Nama folder harus 1-100 karakter.');
        $pdo->prepare('INSERT INTO folders (nama, parent_id) VALUES (?, ?)')->execute([$nama, $parent]);
        out(['ok' => true]);
    }

    if ($action === 'upload') {
        $f = $_FILES['file'] ?? null;
        if (!$f || $f['error'] !== UPLOAD_ERR_OK) fail('Unggah gagal. Cek ukuran file (maks. 10 MB).');
        if ($f['size'] > 10 * 1024 * 1024) fail('Ukuran file maksimal 10 MB.');
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $boleh = ['pdf','doc','docx','xls','xlsx','ppt','pptx','txt','csv','jpg','jpeg','png','zip'];
        if (!in_array($ext, $boleh)) fail('Jenis file tidak didukung.');
        $simpan = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $simpan)) fail('File tidak bisa disimpan.');
        $pdo->prepare('INSERT INTO documents (folder_id, nama, nama_file, ukuran) VALUES (?, ?, ?, ?)')
            ->execute([$parent, $f['name'], $simpan, $f['size']]);
        out(['ok' => true]);
    }

    if ($action === 'delete_doc' || $action === 'delete_folder') {
        if ($action === 'delete_doc') {
            $q = $pdo->prepare('SELECT nama_file FROM documents WHERE id = ?');
            $q->execute([$id]);
            $files = $q->fetchAll(PDO::FETCH_COLUMN);
            $pdo->prepare('DELETE FROM documents WHERE id = ?')->execute([$id]);
        } else {
            // Kumpulkan semua subfolder agar file fisiknya ikut terhapus
            $ids = [$id];
            $q = $pdo->prepare('SELECT id FROM folders WHERE parent_id = ?');
            for ($i = 0; $i < count($ids); $i++) {
                $q->execute([$ids[$i]]);
                $ids = array_merge($ids, $q->fetchAll(PDO::FETCH_COLUMN));
            }
            $in = implode(',', array_fill(0, count($ids), '?'));
            $s = $pdo->prepare("SELECT nama_file FROM documents WHERE folder_id IN ($in)");
            $s->execute($ids);
            $files = $s->fetchAll(PDO::FETCH_COLUMN);
            $pdo->prepare('DELETE FROM folders WHERE id = ?')->execute([$id]); // cascade
        }
        foreach ($files as $file) @unlink(__DIR__ . '/uploads/' . $file);
        out(['ok' => true]);
    }
    fail('Aksi tidak dikenal.');
} catch (PDOException $e) {
    out(['error' => 'Database bermasalah: ' . $e->getMessage()], 500);
}
