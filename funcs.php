<?php
// funcs.php
ini_set("display_errors", 1);

// ★セッション開始（必ず最初）
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/*DB接続（PDO）を返す*/
function db_conn(): PDO {
  $db_name = 'xxxxx';
  $db_host = 'xxxxx';
  $db_id   = 'xxxxx';
  $db_pw   = 'xxxxx';

  try {
    $server_info = 'mysql:dbname=' . $db_name . ';charset=utf8;host=' . $db_host;
    $pdo = new PDO($server_info, $db_id, $db_pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
  } catch (PDOException $e) {
    exit('DBConnectError!!:' . $e->getMessage());
  }
}

/*SQL実行エラー表示*/
function sql_error($stmt): void {
  $error = $stmt->errorInfo();
  exit("SQLError!!:" . $error[2]);
}

/*リダイレクト*/
function redirect(string $file): void {
  header("Location: " . $file);
  exit();
}

/*XSS対策（出力用）*/
function h($str): string {
  return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/*ログインチェック*/
function loginCheck(): void {
  if (!isset($_SESSION["chk_ssid"]) || $_SESSION["chk_ssid"] !== session_id()) {
    redirect('login.php');
  } else {
    session_regenerate_id(true);
    $_SESSION["chk_ssid"] = session_id();
  }
}

/*管理者判定*/
function isAdmin(): bool {
  return isset($_SESSION["kanri_flg"]) && (int)$_SESSION["kanri_flg"] === 1;
}

/*管理者チェック（非管理者は一覧へ）*/
function adminCheck(): void {
  if (!isAdmin()) {
    exit("ADMIN ONLY");
  }
}

