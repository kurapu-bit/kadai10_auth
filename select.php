<?php
require_once('funcs.php');
loginCheck();

// 1. DB接続
$pdo = db_conn();

// 2. データ取得
$sql = "SELECT * FROM gs_bm_table ORDER BY `ユニーク値` DESC";
$stmt = $pdo->prepare($sql);
$status = $stmt->execute();
if ($status === false) {
  sql_error($stmt);
}

$values = $stmt->fetchAll(PDO::FETCH_ASSOC);
$json = json_encode($values, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>登録一覧</title>
<link rel="stylesheet" href="css/range.css">
<link href="css/bootstrap.min.css" rel="stylesheet">

<style>
  body { background: #f7f7f7; }
  .container { margin-top: 15px; }
  .table th, .table td { vertical-align: middle; }
  .break { word-break: break-all; }
</style>
</head>

<body id="main">
<header>
  <nav class="navbar navbar-default">
    <div class="container-fluid">
      <div class="navbar-header">
        <a class="navbar-brand" href="index.php">データ登録</a>
      </div>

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

<div>
  <div class="container jumbotron">
    <div class="table-responsive">
      <div class="form-group">
        <label for="tableSearch">検索（書籍名/タグ/コメントなど）</label>
        <input type="text" id="tableSearch" class="form-control" placeholder="例：PHP / 技術書 など">
      </div>
      <p style="color:#777; font-size:12px; margin-top:-6px;"><br>
        入力すると自動で絞り込みができます（空にすると全件表示）。
      </p>

      <table id="bookTable" class="table table-striped table-bordered table-hover">
        <thead>
          <tr class="info">
            <th>ユニーク値</th>
            <th>書籍名</th>
            <th>書籍URL</th>
            <th>評価</th>
            <th>タグ</th>
            <th>コメント</th>
            <th>操作</th>
          </tr>
        </thead>

        <tbody>
        <?php foreach($values as $v){
          $id = (int)$v["ユニーク値"];
        ?>
          <tr>
            <td><?= h($v["ユニーク値"]) ?></td>
            <td><?= h($v["書籍名"]) ?></td>

            <td class="break">
              <?php if (!empty($v["書籍URL"])): ?>
                <a href="<?= h($v["書籍URL"]) ?>" target="_blank" rel="noopener noreferrer">
                  <?= h($v["書籍URL"]) ?>
                </a>
              <?php endif; ?>
            </td>

            <td><?= h($v["評価"]) ?></td>
            <td><?= h($v["タグ"]) ?></td>
            <td class="break"><?= h($v["コメント"]) ?></td>

            <td>
              <a class="btn btn-xs btn-primary" href="detail.php?id=<?= $id ?>">編集</a>
              <a class="btn btn-xs btn-danger"
                 href="delete.php?id=<?= $id ?>"
                 onclick="return confirm('本当に削除しますか？');">削除</a>
            </td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<script>
  const a = '<?php echo $json; ?>';
  console.log(JSON.parse(a));

  (function () {
    const input = document.getElementById('tableSearch');
    const table = document.getElementById('bookTable');
    if (!input || !table) return;

    function filterRows() {
      const keyword = input.value.trim().toLowerCase();
      const rows = table.querySelectorAll('tbody tr');

      rows.forEach(function (row) {
        const text = row.textContent.toLowerCase();
        row.style.display = (keyword === '' || text.indexOf(keyword) !== -1) ? '' : 'none';
      });
    }

    input.addEventListener('input', filterRows);
  })();
</script>

</body>
</html>

