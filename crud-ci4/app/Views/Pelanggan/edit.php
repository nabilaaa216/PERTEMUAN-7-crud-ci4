<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <?= view('/navbar'); ?>
    
    <div class="container mt-3"> 
    <h2 class="mb-3">Edit Pelanggan</h2>
    <hr>
    <form action="/pelanggan/update/<?= $pelanggan['id']?>" method="post">
    <?= csrf_field(); ?>

        <div class="mb-3">
          <label for="">Nama Pelanggan</label>
          <input type="text" name="nama" class="form-control" value="<?= $pelanggan['nama'] ?>" required>
        </div>

         <div class="mb-3">
          <label for="">Alamat</label>
          <input type="text" name="alamat" class="form-control" value="<?= $pelanggan['alamat'] ?>" required>
        </div>

         <div class="mb-3">
          <label for="">Telepon</label>
          <input type="number" name="telepon" class="form-control" value="<?= $pelanggan['telepon'] ?>" required>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="/pelanggan" class="btn btn-secondary">kembali</a>
    </form>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>