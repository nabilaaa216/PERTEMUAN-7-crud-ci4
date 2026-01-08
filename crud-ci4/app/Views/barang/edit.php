<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <?= view('/navbar'); ?>
    <div class="container mt-3"> 
    <h2 class="mb-3">Edit Barang</h2>
    <hr>
    <form action="/barang/update/<?= $barang['id']?>" method="post">
    <?= csrf_field(); ?>

        <div class="mb-3">
          <label for="">Nama Barang</label>
          <input type="text" name="nama_barang" class="form-control" value="<?= $barang['nama_barang'] ?>" required>
        </div>

         <div class="mb-3">
          <label for="">Harga</label>
          <input type="number" name="harga" class="form-control" value="<?= $barang['harga'] ?>" required>
        </div>

         <div class="mb-3">
          <label for="">Stok</label>
          <input type="number" name="stok" class="form-control" value="<?= $barang['stok'] ?>" required>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="/barang" class="btn btn-secondary">kembali</a>
    </form>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>