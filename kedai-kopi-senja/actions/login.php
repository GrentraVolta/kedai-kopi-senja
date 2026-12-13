<?php
declare(strict_types=1);
$u=trim((string)($_POST['username']??''));$pw=(string)($_POST['password']??'');if(attempt_login($u,$pw)){flash('success','Berhasil masuk ke SenjaPOS.');redirect('dashboard');}flash('error','Username atau password tidak sesuai.');redirect('login');