<?php
require_once('funcs.php');

// すでにログイン済みなら一覧へ
if (isset($_SESSION["chk_ssid"]) && $_SESSION["chk_ssid"] === session_id()) {
  redirect('select.php');
}

$error = isset($_GET['error']) ? (int)$_GET['error'] : 0;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ログイン</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <style>div{padding: 10px;font-size:16px;}</style>
</head>
<body>

<header>
  <nav class="navbar navbar-default">
    <div class="container-fluid">
      <div class="navbar-header"><span class="navbar-brand">ログイン</span></div>
    </div>
  </nav>
</header>

<div class="container">
  <div class="jumbotron">
    <fieldset>
      <legend>ログイン</legend>

      <?php if ($error === 1): ?>
        <div class="alert alert-danger">IDまたはパスワードが正しくありません。</div>
      <?php endif; ?>

      <form method="post" action="login_act.php">
        <label>ログインID：
          <input type="text" name="lid" class="form-control" required>
        </label><br>
        <label>パスワード：
          <input type="password" name="lpw" class="form-control" required>
        </label><br>
        <input type="submit" value="ログイン" class="btn btn-primary">
      </form>
    </fieldset>
  </div>
</div>

</body>
</html>
