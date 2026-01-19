<?php
require_once('funcs.php');
loginCheck();
adminCheck();

$name = $_POST['name'] ?? '';
$lid  = $_POST['lid'] ?? '';
$lpw  = $_POST['lpw'] ?? '';
$kanri_flg = isset($_POST['kanri_flg']) ? (int)$_POST['kanri_flg'] : 0;
$life_flg  = isset($_POST['life_flg']) ? (int)$_POST['life_flg'] : 0;

if ($name === '' || $lid === '' || $lpw === '') {
  redirect('user_insert.php?error=1');
}

$pdo = db_conn();

// パスワードはハッシュ化して保存
$hashed = password_hash($lpw, PASSWORD_DEFAULT);

$sql = "INSERT INTO gs_user_table(name, lid, lpw, kanri_flg, life_flg, indate)
        VALUES(:name, :lid, :lpw, :kanri_flg, :life_flg, sysdate())";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':lid', $lid, PDO::PARAM_STR);
$stmt->bindValue(':lpw', $hashed, PDO::PARAM_STR);
$stmt->bindValue(':kanri_flg', $kanri_flg, PDO::PARAM_INT);
$stmt->bindValue(':life_flg', $life_flg, PDO::PARAM_INT);

try {
  $stmt->execute();
} catch (PDOException $e) {
  // lid UNIQUE など
  redirect('user_insert.php?error=1');
}

redirect('user_index.php');
