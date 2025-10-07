<?php
// video_store_lab/index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Video Game Store - Upload CSV</title>
</head>
<body>
  <h1>Video Game Store — Upload CSV</h1>

  <form action="upload.php" method="post" enctype="multipart/form-data">
    <label for="datafile">Choose a CSV file:</label>
    <input type="file" name="datafile" id="datafile" accept="text/csv,application/vnd.ms-excel,.csv">
    <button type="submit">Upload</button>
  </form>

  <p>
    <a href="view.php">View uploaded games</a>
  </p>
</body>
</html>
