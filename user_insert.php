<?php
require_once('funcs.php');
loginCheck();
adminCheck();

$error = isset($_GET['error']) ? (int)$_GET['error'] : 0;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ユーザー登録</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<header>
  <nav class="navbar navbar-default">
    <div class="container-fluid">
      <div class="navbar-header"><a class="navbar-brand" href="user_index.php">ユーザー一覧</a></div>
      <p class="navbar-text navbar-right" style="margin-right:10px;">
        <?= h($_SESSION['name'] ?? '') ?> /
        <a href="logout.php" class="navbar-link">ログアウト</a>
      </p>
    </div>
  </nav>
</header>

<div class="container">
  <div class="jumbotron">
    <h3>ユーザー登録</h3>

    <?php if ($error === 1): ?>
      <div class="alert alert-danger">入力内容に不備があるか、ログインIDが既に使われています。</div>
    <?php endif; ?>

    <form method="post" action="user_insert_act.php">
      <label>名前：
        <input type="text" name="name" class="form-control" required>
      </label><br>

      <label>ログインID（lid）：
        <input type="text" name="lid" class="form-control" required>
      </label><br>

      <label>パスワード：
        <input type="password" name="lpw" class="form-control" required>
      </label><br>

      <label>管理者フラグ：
        <select name="kanri_flg" class="form-control">
          <option value="0">一般</option>
          <option value="1">管理者</option>
        </select>
      </label><br>

      <label>利用状態：
        <select name="life_flg" class="form-control">
          <option value="0">使用中</option>
          <option value="1">停止</option>
        </select>
      </label><br>

      <input type="submit" value="登録" class="btn btn-primary">
      <a href="user_index.php" class="btn btn-default">戻る</a>
    </form>
  </div>
</div>

</body>
</html>
