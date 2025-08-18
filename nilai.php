<?php
include_once 'header.php';
include_once 'includes/nilai.inc.php';
$pro = new Nilai($db);
$stmt = $pro->readAll();
?>

	<div class="col-sm-9">
          <div class="panel panel-primary">
            <div class="panel-heading">
              <h3 class="panel-title"> Nilai Preferensi</h3>
            </div>
            <div class="panel-body">
            <button onclick="location.href='nilai-baru.php'" class="btn btn-success">Tambah Data</button>
            <br>
            <br>

            <table width="100%" class="table table-striped table-bordered" id="tabeldata">
        <thead>
            <tr>
                <th width="30">No</th>
              <th width="535">Keterangan Nilai</th>
              <th width="350">Jumlah Nilai</th>
                <th width="145">Aksi</th>
          </tr>
        </thead>

        <tfoot>
            
        </tfoot>

        <tbody>
<?php
$no=1;
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $row['ket_nilai'] ?></td>
                <td><?php echo $row['jum_nilai'] ?></td>
                <td class="text-center">
                    <a href="nilai-ubah.php?id=<?php echo $row['id_nilai'] ?>" class="btn btn-warning"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                    <a href="nilai-hapus.php?id=<?php echo $row['id_nilai'] ?>" onclick="return confirm('Yakin ingin menghapus data')" class="btn btn-danger"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></a>
                </td>
            </tr>
<?php
}
?>
        </tbody>

    </table>        
        </div>
        <div class="col-xs-12 col-sm-12 col-md-4">
    </div>
    
		</div>
		
	<br/>

	
<?php
include_once 'footer.php';
?>