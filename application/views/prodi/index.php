<div class="container-fluid px-4">
    <h1 class="mt-4"><?php echo $title; ?></h1>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-1"></i> Data Program Studi</span>
            <a href="<?php echo site_url('prodi/tambah'); ?>" class="btn btn-primary btn-sm">Tambah Prodi</a>
        </div>
        <div class="card-body">
            <table id="datatable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Program Studi</th>
                        <th>Strata</th>
                        <th>Fakultas</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($prodi as $p): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $p['prodi_name']; ?></td>
                        <td><span class="badge bg-secondary"><?php echo $p['prodi_strata']; ?></span></td>
                        <td><?php echo $p['fakultas_name']; ?></td> <td>
                            <a href="<?php echo site_url('prodi/ubah/' . $p['prodi_id']); ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?php echo site_url('prodi/hapus/' . $p['prodi_id']); ?>" class="btn btn-danger btn-sm btn-hapus"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>