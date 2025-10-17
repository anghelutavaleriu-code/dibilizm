<?php
    $dir = "galerie";
    if(!is_dir($dir)){
        mkdir($dir);
    }

    $files = array_diff(scandir($dir), ['.','..']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h1>Galerie foto</h1>

    <form action="upload.php" method="post" enctype="multipart/form-data" class="mb-3">
        <input type="file" name="image" require >
        <button class="btn btn-primary">Incarca</button>
    </form>

    <div class="row">
        <?php foreach($files as $file): ?>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <img src="SarcinaPractica/<?= htmlspecialchars($file) ?>" class="card-img-top" style="heigh:200px;object-fit:cover" >
                    <div class="card-body text-center">
                        <a href="download.php?file=<?= urlencode($file) ?>" class="btn btn-sn btn-success">Descarca</a>
                        <a href="delete.php?file=<? urlencode($file) ?>" class="btn btn-sn btn-danger">Sterge</a>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>