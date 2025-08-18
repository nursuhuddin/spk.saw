<?php  
include "header.php";
include_once 'includes/user.inc.php';
$pro = new User($db);
$stmt = $pro->readAll();
?>
   <div class="col-sm-9">
          <div class="panel panel-primary">
            <div class="panel-heading">
              <h3 class="panel-title">Data User</h3>
            </div>
            <div class="panel-body">
      
            <button onclick="location.href='user-baru.php'" class="btn btn-success">Tambah Data</button>
      <br>
   
    <br/>
    <table width="100%" class="table table-striped table-bordered" id="tabeldata">
        <thead>
            <tr>
                <th width="30px">ID</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th width="100px">Action</th>
            </tr>
        </thead>
        <tbody>
    <?php
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    ?>
            <tr>
                <td><?php echo $row['id_pengguna'] ?></td>
    	    <td><?php echo $row['nama_lengkap'] ?></td>
    	    <td><?php echo $row['username'] ?></td>
            <td class="text-center">
    		  <a href="user-ubah.php?id=<?php echo $row['id_pengguna'] ?>" class="btn btn-warning"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
    		  <a href="user-hapus.php?id=<?php echo $row['id_pengguna'] ?>" onclick="return confirm('Yakin ingin menghapus data')" class="btn btn-danger"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></a>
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
<?php include "footer.php"; ?>
