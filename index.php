<?php
require_once('funcs.php');
loginCheck();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>データ登録</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <style>div{padding: 10px;font-size:16px;}</style>
</head>
<body>

<header>
  <nav class="navbar navbar-default">
    <div class="container-fluid">
      <div class="navbar-header"><a class="navbar-brand" href="select.php">登録一覧</a></div>

      <p class="navbar-text navbar-right" style="margin-right:10px;">
        <?= h($_SESSION['name'] ?? '') ?> /
        <a href="logout.php" class="navbar-link">ログアウト</a>
      </p>
    </div>
  </nav>

  <?php if (isAdmin()): ?>
    <div class="container-fluid" style="padding:0 15px 10px;">
      <a class="btn btn-default btn-sm" href="user_index.php">ユーザー表示</a>
      <a class="btn btn-default btn-sm" href="user_insert.php">ユーザー登録</a>
    </div>
  <?php endif; ?>
</header>

<form method="post" action="insert.php">
  <div class="jumbotron">
    <fieldset>
      <legend>読んだ本/読みたい本を記録に残そう！</legend><br>
      <label>書籍名：<input type="text" name="name"></label><br><br>
      <label>書籍URL：<input type="text" name="url"></label><br><br>
      <label>評価：<input type="text" name="rank"></label><br><br>
      <label>タグ：<input type="text" name="tag"></label><br><br>
      <label><p>コメント：</p><textArea name="naiyou" rows="5" cols="40"></textArea></label><br><br>
      <input type="submit" value="送信" class="btn btn-primary">
      <a href="select.php" class="btn btn-default">一覧へ</a>
    </fieldset>
  </div>
</form>

</body>
</html>


