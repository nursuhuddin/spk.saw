<?php
include_once 'includes/config.php';

$config = new Config();
$db = $config->getConnection();
	
if($_POST){
	
	include_once 'includes/login.inc.php';
	$login = new Login($db);

	$login->userid = $_POST['username'];
	$login->passid = md5($_POST['password']);
	
	if($login->login()){
		echo "<script>location.href='index.php'</script>";
	}
	
	else{
		echo "<script>alert('Login Gagal, Karena Terjadi Kesalahan, Coba lagi')</script>";
	}
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Metode SAW (Simple Additive Weighting) </title>

    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

     <link href="https://fonts.googleapis.com/css?family=Josefin+Sans" rel="stylesheet"> 

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
        body{
            
            font-family: 'Josefin Sans', sans-serif;
        }
        .navbar-default {
            background-color: #337ab7;
          }
         .a {
            color:white;
            font-size: 20px;
         }
         .a:hover{
            color: black;
         }
  .style1 {
	font-family: "Times New Roman", Times, serif;
	font-size: 14px;
}
    </style>
  </head>
  <body>
  
	
  
    <div class="container">

    	<div class="contiainer">
    		<div class="row" style="margin-top: 60px">
    				<div class="col-sm-2">
    				</div>

    				<div class="col-sm-8" style="text-align: center;font-size: 30px">
    					<p align="center" class="col-xs-offset-1 style1"><strong>SISTEM  PENDUKUNG KEPUTUSAN UNTUK MENENTUKAN KELAYAKAN USAHA BUDIDAYA </strong></p>
    					<p align="center" class="col-xs-offset-1 style1"><strong>PERTANIAN  HORTIKULTURA </strong><strong>DENGAN </strong><strong>METODE <em>SAW</em></strong></p>
			  </div>

<div class="col-sm-2">
    				</div>
    		</div>
    			<div class="row">
    					<div class="col-sm-4">
    					</div>

    					<div class="col-sm-4">
    							<div class="panel panel-primary">
    								<div class="panel-heading">
    									<h3 class="panel-title">Simple Additive Weighting [SAW]</h3>
    								</div>
    								<div class="panel-body">
							    		<form method="post">
											  <div class="form-group">
											    <label for="InputUsername1">Username</label>
											    <input type="text" class="form-control" name="username"  id="InputUsername1" placeholder="Username">
											  </div>
											  <div class="form-group">
											    <label for="InputPassword1">Password</label>
											    <input type="password" class="form-control" name="password" id="InputPassword1" placeholder="Password">
											  </div>
											
											  <input type="submit" class="btn btn-primary" value="SIG IN">
											  <input type="reset" class="btn btn-danger" value="CANCEL">
											</form>
    								</div>
    							</div>
    					</div>

    					<div class="col-sm-4">
    					</div>
    			</div>
    	</div>
	
	</div>

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery-1.11.3.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/bootstrap.min.js"></script>
  </body>
</html>