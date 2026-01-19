<?php
require_once('funcs.php');
loginCheck();

// 1. POSTデータ取得
$name   = $_POST["name"]   ?? "";
$url    = $_POST["url"]    ?? "";
$rank   = $_POST["rank"]   ?? "";
$tag    = $_POST["tag"]    ?? "";
$naiyou = $_POST["naiyou"] ?? "";

// 2. DB接続
$pdo = db_conn();

// 3. データ登録SQL作成
$sql = "INSERT INTO gs_bm_table(`書籍名`,`書籍URL`,`評価`,`タグ`,`コメント`,`登録日時`)
        VALUES(:name,:url,:rank,:tag,:naiyou,sysdate())";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':name',   $name,   PDO::PARAM_STR);
$stmt->bindValue(':url',    $url,    PDO::PARAM_STR);
$stmt->bindValue(':rank',   $rank,   PDO::PARAM_STR);
$stmt->bindValue(':tag',    $tag,    PDO::PARAM_STR);
$stmt->bindValue(':naiyou', $naiyou, PDO::PARAM_STR);

$status = $stmt->execute();
if ($status === false) {
  sql_error($stmt);
}

redirect('index.php');
