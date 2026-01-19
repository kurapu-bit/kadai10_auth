<?php
require_once('funcs.php');
loginCheck();

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id === 0) { exit("Invalid id"); }

$pdo = db_conn();

$sql = "SELECT * FROM gs_bm_table WHERE `ユニーク値` = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute();
if ($status === false) {
  sql_error($stmt);
}

$v = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$v) { exit("Record not found"); }
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>編集</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <style>div{padding: 10px;font-size:16px;}</style>
</head>
<body>

<header>
  <nav class="navbar navbar-default">
    <div class="container-fluid">
      <div class="navbar-header">
        <a class="navbar-brand" href="select.php">登録一覧</a>
      </div>
      <p class="navbar-text navbar-right" style="margin-right:10px;">
        <?= h($_SESSION['name'] ?? '') ?> /
        <a href="logout.php" class="navbar-link">ログアウト</a>
      </p>
    </div>
  </nav>
</header>

<form method="post" action="update.php">
  <div class="jumbotron">
    <fieldset>
      <legend>編集</legend><br>

      <input type="hidden" name="id" value="<?= (int)$v["ユニーク値"] ?>">

      <label>書籍名：
        <input type="text" name="name" value="<?= h($v["書籍名"]) ?>">
      </label><br><br>

      <label>書籍URL：
        <input type="text" name="url" value="<?= h($v["書籍URL"]) ?>">
      </label><br><br>

      <label>評価：
        <input type="text" name="rank" value="<?= h($v["評価"]) ?>">
      </label><br><br>

      <label>タグ：
        <input type="text" name="tag" value="<?= h($v["タグ"]) ?>">
      </label><br><br>

      <label><p>コメント：</p>
        <textArea name="naiyou" rows="5" cols="40"><?= h($v["コメント"]) ?></textArea>
      </label><br><br>

      <input type="submit" value="更新" class="btn btn-primary">
      <a href="select.php" class="btn btn-default">戻る</a>
    </fieldset>
  </div>
</form>

</body>
</html>
