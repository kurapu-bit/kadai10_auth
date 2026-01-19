<?php
require_once('funcs.php');
loginCheck();
adminCheck();

$pdo = db_conn();

$sql = "SELECT id, name, lid, kanri_flg, life_flg, indate FROM gs_user_table ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$status = $stmt->execute();
if ($status === false) { sql_error($stmt); }

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ユーザー一覧</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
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
</header>

<div class="container">
  <div class="jumbotron">
    <h3>ユーザー一覧</h3>
    <p>
      <a class="btn btn-primary" href="user_insert.php">ユーザー登録</a>
      <a class="btn btn-default" href="index.php">データ登録</a>
    </p>

    <table class="table table-bordered table-hover">
      <thead>
        <tr class="info">
          <th>ID</th>
          <th>名前</th>
          <th>ログインID</th>
          <th>管理者</th>
          <th>状態</th>
          <th>登録日時</th>
          <th>操作</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= (int)$u['id'] ?></td>
            <td><?= h($u['name']) ?></td>
            <td><?= h($u['lid']) ?></td>
            <td><?= ((int)$u['kanri_flg'] === 1) ? '管理者' : '一般' ?></td>
            <td><?= ((int)$u['life_flg'] === 0) ? '使用中' : '停止' ?></td>
            <td><?= h($u['indate']) ?></td>
            <td>
              <a class="btn btn-xs btn-primary" href="user_detail.php?id=<?= (int)$u['id'] ?>">編集</a>
              <a class="btn btn-xs btn-danger"
                 href="user_delete.php?id=<?= (int)$u['id'] ?>"
                 onclick="return confirm('本当に削除しますか？');">削除</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</div>

</body>
</html>
