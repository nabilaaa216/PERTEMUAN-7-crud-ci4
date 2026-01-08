<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <?= view('/navbar'); ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <div class="container"> 

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <h2 class="my-3">Data Transaksi</h2>
    <hr>
    <a href="/transaksi/new" class="btn btn-primary">tambah transaksi</a>
    <br><br>
    <table class="table table-bordered table-stripped">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">ID Pelanggan</th>
      <th scope="col">Tanggal</th>
      <th scope="col">Total</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
        <?php if (!empty($transaksi)):?>
        <?php $no=1;?>
        <?php foreach($transaksi as $t) :?>
        <tr>
        <td> <?= $no++ ?> </td>
        <td><?= $t['pelanggan_id']?></td>
        <td><?= $t['tanggal']?></td>
        <td><?= $t['total']?></td>
        <td>
            <a href="/detail-transaksi/<?= $t['id']?>" class="btn btn-success">detail</a>
            <a href="/transaksi/edit/<?= $t['id']?>" class="btn btn-warning">Edit</a>
            <a href="/transaksi/hapus/<?= $t['id']?>" class="btn btn-danger" onclick="return confirm('Yakin menghapus <?= esc($t['pelanggan_id']) ?>?')">hapus</a>
        </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">belum ada data</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
    </table>
  </div>
</body>
</html>