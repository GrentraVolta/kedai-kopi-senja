<?php
declare(strict_types=1);
require_once __DIR__.'/config/app.php'; require_once __DIR__.'/config/database.php'; require_once __DIR__.'/app/helpers.php'; require_once __DIR__.'/app/auth.php';
$page=(string)($_GET['page']??'dashboard');
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $action=(string)($_POST['action']??'');
 $map=['login'=>'login','logout'=>'logout','menu_save'=>'menu_save','menu_stock'=>'menu_stock','menu_delete'=>'menu_delete','checkout'=>'checkout','user_save'=>'user_save','user_toggle'=>'user_toggle','category_save'=>'category_save','category_delete'=>'category_delete','cancel_transaction'=>'cancel_transaction','password_change'=>'password_change'];
 if(!isset($map[$action])){http_response_code(400);exit('Aksi tidak dikenal.');} require __DIR__.'/actions/'.$map[$action].'.php'; exit;
}
if($page==='login'){if(current_user())redirect('dashboard');require __DIR__.'/pages/login.php';exit;}
require_login();
$roles=['dashboard'=>['owner','admin','kasir'],'cashier'=>['owner','admin','kasir'],'menus'=>['owner','admin'],'menu-form'=>['owner','admin'],'categories'=>['owner','admin'],'transactions'=>['owner','admin','kasir'],'transaction-detail'=>['owner','admin','kasir'],'reports'=>['owner','admin'],'stock-history'=>['owner','admin'],'users'=>['owner','admin'],'user-form'=>['owner','admin'],'profile'=>['owner','admin','kasir']];
if(isset($roles[$page])&&!in_array(current_user()['role'],$roles[$page],true))abort_forbidden();
$titles=['dashboard'=>'Dashboard','cashier'=>'Kasir Baru','menus'=>'Menu & Stok','menu-form'=>'Form Menu','categories'=>'Kategori Menu','transactions'=>'Riwayat Transaksi','transaction-detail'=>'Detail Transaksi','reports'=>'Laporan Penjualan','stock-history'=>'Riwayat Stok','users'=>'Manajemen Pengguna','user-form'=>'Form Pengguna','profile'=>'Profil Akun'];
$pageTitle=$titles[$page]??'SenjaPOS';$view=__DIR__.'/pages/'.basename($page).'.php';if(!is_file($view))abort_not_found();ob_start();require $view;$pageContent=(string)ob_get_clean();require __DIR__.'/includes/header.php';echo $pageContent;require __DIR__.'/includes/footer.php';
