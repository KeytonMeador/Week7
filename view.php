<?php
// video_store_lab/view.php
require_once __DIR__ . '/includes/functions.php';

$dataFile = __DIR__ . '/data/games.csv';
$rows = read_csv_rows($dataFile);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>View Games</title>
</head>
<body>
  <h1>Uploaded Games</h1>
  <p><a href="index.php">Upload another CSV</a></p>

  <table border="1" cellpadding="6">
    <tr>
      <th>Game ID</th>
      <th>Title</th>
      <th>Console</th>
      <th>Price</th>
      <th>Image</th>
    </tr>
    <?php foreach ($rows as $row): ?>
      <tr>
        <td><?= esc_html($row[0] ?? '') ?></td>
        <td><?= esc_html($row[1] ?? '') ?></td>
        <td><?= esc_html($row[2] ?? '') ?></td>
        <td><?= esc_html($row[3] ?? '') ?></td>
        <td>
          <?php if (!empty($row[4])): ?>
            <img src="img/<?= esc_html($row[4]) ?>" alt="<?= esc_html($row[1] ?? '') ?>" style="max-width:120px; height:auto;">
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

</body>
</html>
