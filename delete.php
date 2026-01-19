<?php
require_once('funcs.php');
loginCheck();

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id === 0) { exit("Invalid id"); }

$pdo = db_conn();

$sql = "DELETE FROM gs_bm_table WHERE `ユニーク値` = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

$status = $stmt->execute();
if ($status === false) {
  sql_error($stmt);
}

redirect('select.php');
