<?php
declare(strict_types=1);
require_login();require_role(['owner','admin']);$id=(int)($_POST['id']??0);try{$q=db()->prepare('DELETE FROM menus WHERE id=?');$q->execute([$id]);flash('success','Menu berhasil dihapus.');}catch(Throwable $e){flash('error','Menu tidak dapat dihapus karena sudah memiliki riwayat. Nonaktifkan menu sebagai gantinya.');}redirect('menus');