<?php
require_once('funcs.php');
loginCheck();
adminCheck();

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = $_POST['name'] ?? '';
$lid  = $_POST['lid'] ?? '';
$lpw  = $_POST['lpw'] ?? ''; // 空なら更新しない
$kanri_flg = isset($_POST['kanri_flg']) ? (int)$_POST['kanri_flg'] : 0;
$life_flg  = isset($_POST['life_flg']) ? (int)$_POST['life_flg'] : 0;

if ($id === 0 || $name === '' || $lid === '') {
  redirect('user_detail.php?id=' . $id . '&error=1');
}

$pdo = db_conn();

try {
  if ($lpw !== '') {
    $hashed = password_hash($lpw, PASSWORD_DEFAULT);
    $sql = "UPDATE gs_user_table
            SET name=:name, lid=:lid, lpw=:lpw, kanri_flg=:kanri_flg, life_flg=:life_flg
            WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':lpw', $hashed, PDO::PARAM_STR);
  } else {
    $sql = "UPDATE gs_user_table
            SET name=:name, lid=:lid, kanri_flg=:kanri_flg, life_flg=:life_flg
            WHERE id=:id";
    $stmt = $pdo->prepare($sql);
  }

  $stmt->bindValue(':name', $name, PDO::PARAM_STR);
  $stmt->bindValue(':lid',  $lid,  PDO::PARAM_STR);
  $stmt->bindValue(':kanri_flg', $kanri_flg, PDO::PARAM_INT);
  $stmt->bindValue(':life_flg',  $life_flg,  PDO::PARAM_INT);
  $stmt->bindValue(':id', $id, PDO::PARAM_INT);

  $stmt->execute();
} catch (PDOException $e) {
  redirect('user_detail.php?id=' . $id . '&error=1');
}

redirect('user_index.php');
