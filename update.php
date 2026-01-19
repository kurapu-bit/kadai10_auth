<?php
require_once('funcs.php');
loginCheck();

$id     = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
$name   = $_POST["name"]   ?? "";
$url    = $_POST["url"]    ?? "";
$rank   = $_POST["rank"]   ?? "";
$tag    = $_POST["tag"]    ?? "";
$naiyou = $_POST["naiyou"] ?? "";

if ($id === 0) { exit("Invalid id"); }

$pdo = db_conn();

$sql = "UPDATE gs_bm_table
        SET `書籍名`=:name,
            `書籍URL`=:url,
            `評価`=:rank,
            `タグ`=:tag,
            `コメント`=:naiyou
        WHERE `ユニーク値`=:id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':name',   $name,   PDO::PARAM_STR);
$stmt->bindValue(':url',    $url,    PDO::PARAM_STR);
$stmt->bindValue(':rank',   $rank,   PDO::PARAM_STR);
$stmt->bindValue(':tag',    $tag,    PDO::PARAM_STR);
$stmt->bindValue(':naiyou', $naiyou, PDO::PARAM_STR);
$stmt->bindValue(':id',     $id,     PDO::PARAM_INT);

$status = $stmt->execute();
if ($status === false) {
  sql_error($stmt);
}

redirect('select.php');
