<?php
require_once('funcs.php');
loginCheck();
adminCheck();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id === 0) exit("Invalid id");

$pdo = db_conn();

$sql = "SELECT id, name, lid, kanri_flg, life_flg FROM gs_user_table WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute();
if ($status === false) sql_error($stmt);

$u = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$u) exit("User not found");

$error = isset($_GET['error']) ? (int)$_GET['error'] : 0;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ユーザー編集</title>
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
    <h3>ユーザー編集</h3>

    <?php if ($error === 1): ?>
      <div class="alert alert-danger">更新に失敗しました（入力不備またはログインID重複など）。</div>
    <?php endif; ?>

    <form method="post" action="user_update.php">
      <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">

      <label>名前：
        <input type="text" name="name" class="form-control" value="<?= h($u['name']) ?>" required>
      </label><br>

      <label>ログインID（lid）：
        <input type="text" name="lid" class="form-control" value="<?= h($u['lid']) ?>" required>
      </label><br>

      <label>パスワード（変更する場合のみ入力）：
        <input type="password" name="lpw" class="form-control">
      </label><br>

      <label>管理者フラグ：
        <select name="kanri_flg" class="form-control">
          <option value="0" <?= ((int)$u['kanri_flg']===0)?'selected':''; ?>>一般</option>
          <option value="1" <?= ((int)$u['kanri_flg']===1)?'selected':''; ?>>管理者</option>
        </select>
      </label><br>

      <label>利用状態：
        <select name="life_flg" class="form-control">
          <option value="0" <?= ((int)$u['life_flg']===0)?'selected':''; ?>>使用中</option>
          <option value="1" <?= ((int)$u['life_flg']===1)?'selected':''; ?>>停止</option>
        </select>
      </label><br>

      <input type="submit" value="更新" class="btn btn-primary">
      <a href="user_index.php" class="btn btn-default">戻る</a>
    </form>
  </div>
</div>

</body>
</html>
