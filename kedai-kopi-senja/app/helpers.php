<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return BASE_URL . ($path !== '' ? '/' . $path : '/');
}

function page_url(string $page, array $params = []): string
{
    return url('index.php?' . http_build_query(['page' => $page] + $params));
}

function redirect(string $page, array $params = []): never
{
    header('Location: ' . page_url($page, $params));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function consume_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($message) ? $message : null;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $submitted = (string) ($_POST['_token'] ?? '');
    $known = (string) ($_SESSION['csrf_token'] ?? '');

    if ($known === '' || $submitted === '' || !hash_equals($known, $submitted)) {
        http_response_code(419);
        exit('Sesi formulir tidak valid atau kedaluwarsa. Muat ulang halaman lalu coba kembali.');
    }
}

function rupiah(int|float|string|null $amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function role_label(string $role): string
{
    return match ($role) {
        'owner' => 'Owner',
        'admin' => 'Admin',
        'kasir' => 'Kasir',
        default => ucfirst($role),
    };
}

function format_datetime(?string $value): string
{
    if (!$value) {
        return '-';
    }
    return date('d M Y, H:i', strtotime($value));
}

function is_valid_date(string $date): bool
{
    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    return $parsed instanceof DateTime && $parsed->format('Y-m-d') === $date;
}

function image_path(?string $relativePath): string
{
    if (!$relativePath) {
        return url('assets/img/menu-placeholder.svg');
    }
    return url($relativePath);
}

function save_menu_image(array $file, ?string $existing = null): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $existing;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gambar gagal diunggah. Coba pilih file lain.');
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
    }

    $temporaryPath = (string) ($file['tmp_name'] ?? '');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    }

    $directory = BASE_DIR . '/uploads/menus';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Folder penyimpanan gambar tidak dapat dibuat.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($temporaryPath, $directory . '/' . $filename)) {
        throw new RuntimeException('Gambar tidak dapat disimpan di server.');
    }

    return 'uploads/menus/' . $filename;
}

function delete_menu_image(?string $relativePath): void
{
    if (!$relativePath || !str_starts_with($relativePath, 'uploads/menus/')) {
        return;
    }

    $fullPath = BASE_DIR . '/' . $relativePath;
    if (is_file($fullPath)) {
        @unlink($fullPath);
    }
}

function abort_forbidden(): never
{
    http_response_code(403);
    $title = 'Akses Ditolak';
    require BASE_DIR . '/pages/errors/403.php';
    exit;
}

function abort_not_found(): never
{
    http_response_code(404);
    $title = 'Halaman Tidak Ditemukan';
    require BASE_DIR . '/pages/errors/404.php';
    exit;
}

function require_role(array $roles): void
{
    $user = current_user();
    if (!$user || !in_array($user['role'], $roles, true)) {
        abort_forbidden();
    }
}

function money_input(mixed $v): int { if(!is_numeric($v)) return -1; $n=(float)$v; return ($n>=0 && $n<=999999999999) ? (int)round($n) : -1; }
function can_view_transaction(array $t): bool { $u=current_user(); return $u && ($u['role']==='owner'||$u['role']==='admin'||(int)$t['kasir_id']===(int)$u['id']); }
function log_stock(PDO $pdo,int $menuId,int $userId,string $type,int $change,int $before,int $after,string $note='',?int $transactionId=null): void { $q=$pdo->prepare('INSERT INTO riwayat_stok(menu_id,user_id,jenis_aktivitas,jumlah_perubahan,stok_sebelum,stok_sesudah,keterangan,transaksi_id) VALUES(?,?,?,?,?,?,?,?)');$q->execute([$menuId,$userId,$type,$change,$before,$after,$note?:null,$transactionId]); }
function query_date_range(): array { $from=(string)($_GET['from']??date('Y-m-01'));$to=(string)($_GET['to']??date('Y-m-d'));if(!is_valid_date($from))$from=date('Y-m-01');if(!is_valid_date($to))$to=date('Y-m-d');return [$from,$to]; }
