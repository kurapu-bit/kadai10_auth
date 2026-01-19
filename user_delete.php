<?php
require_once('funcs.php');
loginCheck();
adminCheck();

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id === 0) { exit("Invalid id"); }

$pdo = db_conn();

$sql = "DELETE FROM gs_user_table WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

$status = $stmt->execute();
if ($status === false) {
  sql_error($stmt);
}

redirect('user_index.php');
