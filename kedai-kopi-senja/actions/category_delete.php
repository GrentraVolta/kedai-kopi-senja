<?php
declare(strict_types=1);
require_login();require_role(['owner','admin']);$id=(int)($_POST['id']??0);try{$q=db()->prepare('DELETE FROM kategori_menu WHERE id=?');$q->execute([$id]);flash('success','Kategori dihapus.');}catch(Throwable $e){flash('error','Kategori masih digunakan oleh menu dan tidak dapat dihapus.');}redirect('categories');