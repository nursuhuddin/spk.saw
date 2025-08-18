<?php
include_once 'header.php';
include_once 'includes/alternatif.inc.php';
$pro = new Alternatif($db);
$stmt = $pro->readAll();
?>
	
		<div class="col-sm-9">
          <div class="panel panel-primary">
            <div class="panel-heading">
              <h3 class="panel-title">Data Alternatif</h3>
            </div>
            <div class="panel-body">
			<button onclick="location.href='alternatif-baru.php'" class="btn btn-success">Tambah Data</button>
	<br/>
    <br>
	<table width="100%" class="table table-striped table-bordered" id="tabeldata">
        <thead>
            <tr>
                <th width="30">No</th>
              <th width="852">Nama Alternatif</th>
            <!--  <th>Hasil Alternatif</th> -->
                <th width="182">Aksi</th>
          </tr>
        </thead>

        <tfoot>
         
            </tr>
        </tfoot>

        <tbody>
<?php
$no=1;
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $row['nama_alternatif'] ?></td>
                <!-- <td><?php// echo number_format( $row['hasil_alternatif'],2) ?></td> -->
                <td class="text-center">
					<a href="alternatif-ubah.php?id=<?php echo $row['id_alternatif'] ?>" class="btn btn-warning"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
					<a href="alternatif-hapus.php?id=<?php echo $row['id_alternatif'] ?>" onclick="return confirm('Yakin ingin menghapus data')" class="btn btn-danger"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></a>
			    </td>
            </tr>
<?php
}
?>
        </tbody>

    </table>	
</div>
</div>	
<?php
include_once 'footer.php';
?>