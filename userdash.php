<?php

@include 'config.php';

session_start();






if(!isset($_SESSION['user_name'])){
   header('location:index.php');
}

if(isset($_POST['submit'])){


	
	$origin=$_POST['origin'];
	$destination=$_POST['destination'];
	$dob=$_POST['date'];
	


	$sql = "SELECT * FROM schedule WHERE origin='$origin' AND destination='$destination' AND date='$dob' ";
	$result = mysqli_query($conn, $sql);

	


	// $sql = "SELECT * FROM schedule WHERE origin='$origin' AND destination='$destination' AND date='$te'";
	// $result = mysqli_query($conn, $sql);

	// if($dob !=""|| $origin !=""|| $destination !="" ){

	// 	$query="SELECT * FROM schedule WHERE origin='$origin' OR destination='$destination' AND date<='$dob";
	// 	exit();
	// 	$data=mysqli_query($conn, $query) or die('error');
	
	// }


}


?>




<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1"> 
        <title>Dashboard</title>
		<style type="text/css">
			*{
				margin: 0;
				padding: 0;
			}
			body{
				/* background-image:url("doctor.jpg"); */
				background-position: bottom;
				background-size: cover;
				/* font-family: Ubuntu Mono; */
				margin-top: 60px;
			}
			.regform{
				width: 800px;
				background-color: rgb(0,0,6);
				margin: auto;
				color: #FFFFFF;
				padding: 10px 0px 10px 0px;
				text-align: center;
				border-radius: 15px 15px 0px 0px;
			}

			.main{
				/* background-color: rgb(0,0,0,0.5); */
				width: 800px;
				margin: auto;
			}

			form{
				padding: 10px;
			}
			#name{
				width: 100%;
				height: 100px;
			}

			.name{
				margin-left: 25px;
				margin-top: 30px;
				width: 125px;
				color: black;
				font-size: 18px;
				font-weight: 700;
			}
			.firstname{
				position: relative;
				left: 200px;
				top: -7px;
				line-height: 40px;
				width: 300px;
				border-radius: 6px;
				padding: 0 22px;
				font-size: 16px;
				color: #555;
			}
			.lastname{
				position: relative;
				left: 200px;
				top: -37px;
				line-height: 40px;
				border-radius: 6px;
				padding: 0 22px;
				font-size: 16px;
				color: #555;
			}
			.firstlabel{
				position: relative;
				color:  black;
				text-transform: capitalize;
				font-size: 14px;
				left: -46px;
				top: -5px;
			}
			.lastlabel{
				position: relative;
				color:  black;
				text-transform: capitalize;
				font-size: 14px;
				left: -46px;
				top: -5px;
			}
			.company{
				position: relative;
				left: 200px;
				top: -37px;
				line-height: 40px;
				width: 300px;
				border-radius: 6px;
				padding: 0 22px;
				font-size: 16px;
				color: #555;
			}
		
			.email{
				position: relative;
				left: 200px;
				top: -37px;
				line-height: 40px;
				width: 300px;
				border-radius: 6px;
				padding: 0 22px;
				font-size: 16px;
				color: #555;
				
			}
			.code{
				position: relative;
				left: 200px;
				top: -37px;
				line-height: 40px;
				width: 300px;
				border-radius: 6px;
				padding: 0 22px;
				font-size: 16px;
				color: #555;
			}
			.number{
				position: relative;
				left: 200px;
				top: -37px;
				line-height: 40px;
				width: 285px;
				border-radius: 6px;
				padding: 0 22px;
				font-size: 16px;
				color: #555;
			}
			.area-code{
				position: relative;
				color: whitesmoke;
				text-transform: capitalize;
				font-size: 16px;
				left: 52px;
				top: -4px;
			}
			.phone-number{
				position: relative;
				color: whitesmoke;
				text-transform: capitalize;
				font-size: 16px;
				left: -140px;
				top: -4px;
			}
			.option{
				position: relative;
				left: 200px;
				top: -37px;
				line-height: 40px;
				width: 300px;
				height: 40px;
				border-radius: 6px;
				padding: 0 22px;
				font-size: 16px;
				color: #555;
				outline: none;
				overflow: hidden;
			}
			.option option{
				font-size: 20px;
			}
			#patient{
				margin-left: 25px;
				color: black;
				font-size: 18px;
			}
			.radio{
				display: inline-block;
				padding-right: 70px;
				font-size: 25px;
				margin-left: 25px;
				margin-top: 15px;
				color: black;
			}
			.radio input{
				width: 20px;
				height: 20px;
				border-radius: 50%;
				cursor: pointer;
				outline: none;
			}
			.user-type{
				position: relative;
				left: 200px;
				top: -37px;
				line-height: 40px;
				width: 550px;
				height: 40px;
				border-radius: 6px;
				padding: 0 22px;
				font-size: 16px;
				color: #555;
				outline: none;
				overflow: hidden;
			}
			.button{
				background-color: transparent;
				display: block;
				margin: 20px 0px 0px 20px;
				text-align: center;
				border-radius: 12px;
				padding: 14px 110px;
				outline: none;
				color: black;
				cursor: pointer;
				transition: 0.25px;
				width: 95%;
				font-size: larger;
				font-weight: bold;
			}
		
			.button:hover{
				background-color: #5390F5;
			}
			.log{
				color: black;
				font-size: large;
			}
			.logi{
				color: rgb(243, 60, 60);
			}
			.logi:hover{
				color: purple;
			}
		</style>
        <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
        <link rel= "stylesheet" href="dash.css">
    </head>
    <body>
		<form method="POST">
	
        <input type="checkbox" id="nav-toggle">
        <div class="sidebar">
            <div class="sidebar-brand">
            <h1><span class="las la-2x la-bus"></span> <span>Bus Booking</span></h1>
            </div>

            <div class="sidebar-menu">
                <ul>
                    <li>
                        <a href="userdash.php" class="active"><span class="las la-tachometer-alt"></span><span>Dashboard</span></a>
                    </li>
					<li>
                        <a href="userticket.php"><span class="las la-ticket-alt"></span><span>Your Ticket</span></a>
                    </li>
					<li>
                        <a href="usershortestpath.php"><span class="lab la-mendeley"></span><span>Predict Path</span></a>
                    </li>
                    <li>
                        <a href="userprofile.php"><span class="las la-user-alt"></span><span>User Profile</span></a>
                    </li>
                    <li>
                        <a href="logout.php"><span class="las la-sign-out-alt"></span><span>Logout</span></a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="main-content">
            <header>
               <h2>
                    <label for="nav-toggle">
                        <span class="las la-bars"></span>
                    </label>

                    Dashboard
                </h2>

               


                <div class="user-wrapper">
                <a href="userprofile.php"><img src="user.jpg" width="30px" height="30ox" alt=""></a>
                    <div>
                        <?php
                        $email=$_SESSION['user_name'];
                        $res=mysqli_query($conn,"select * from login where id= $email");
                        while($row=mysqli_fetch_array($res)){
                        
                        echo $row["fname"];  
                        }
                        ?><br>
                        <small>User</small>
                    </div>
                </div>
            </header>

            <main>

            <h1>Search Bus Tickets</h1>
            <hr>


            <!-- <h2 class="name">Date</h2>
			<input class="email" type="date" id="birthday" name="birthday"> -->

			<h2 class="name">Date</h2>
			<input class="email" type="date" name="date" >

			<h2 class="name">From</h2>
			<input class="email" type="text" name="origin"> 
			<!-- <span> <?php echo $emailErr;?></span> -->

			<h2 class="name">To</h2>
			<input class="company" type="text" name="destination" >
			<!-- pattern=".{8,}" title="Must contain at least 8 or more characters" required="required"> -->

			<br>
			<input type="submit" name="submit" value="Search" class="button">
			<!-- <h2 class="name">Status</h2>
			<input class="email" type="text" name="status"> -->



            <!-- <div class="card-body">
                 <div class="table-responsive">
                    <table width="100%">
                         <thead>
                             <tr>
                                <td>ID</td>
                                <td>Origin</td>
                                <td>Destination</td>
                                <td>Dat</td>
                                <td>Address</td>
                                <td>Phone Number</td>
                                <td>Prescription</td>
                            </tr>
                        </thead>
                        <tbody> -->

                        <?php
						if(isset($_POST['submit'])){

if (mysqli_num_rows($result) > 0) {
	echo '<table>';
	echo '<tr><th>Id</th><th>Origin</th><th>Destination</th><th>Date</th><th>Price</th><th>Action</th></tr>';
	while ($row = mysqli_fetch_assoc($result)) {
	  echo '<tr>';
	  echo "<td>"; echo $row["id"]; echo"</td>";
      echo "<td>"; echo $row["origin"]; echo"</td>";
      echo "<td>"; echo $row["destination"]; echo"</td>";
	  echo "<td>"; echo $row["date"]; echo"</td>";
	  echo '<td>' . $row['price'] . '</td>';
	  echo "<td>"; ?><a href="userbook.php?id=<?php  echo $row["id"]; ?>"><button type="button" class=""><span class="las la-ticket-alt"></span><span>Book</span></button></a> <?php echo "</td>";
	//   echo '<td>' . $row['time'] . '</td>';
	//   echo '<td>' . $row['price'] . '</td>';
	  echo '</tr>';
	}
	echo '</table>';
  } else {
	echo 'No tickets available.';
  }
  mysqli_close($conn);
}

                                // $email=$_SESSION['user_name'];
                                // $res=mysqli_query($conn,"select * from user where id= $email");
                                // while($row=mysqli_fetch_array($res)){
                                //     echo "<tr>";

                                //     echo "<td>"; echo $row["id"]; echo"</td>";
                                //     echo "<td>"; echo $row["fname"]; echo"</td>";
                                //     echo "<td>"; echo $row["lname"]; echo"</td>";
                                //     echo "<td>"; echo $row["diagnosis"]; echo"</td>";
                                //     echo "<td>"; echo $row["address"]; echo"</td>";
                                //     echo "<td>"; echo $row["phone"]; echo"</td>";
                                //     echo "<td>"; echo $row["pres"]; echo"</td>";
                                //     echo "</tr>"; 


                                // }

                            ?>

            </main>

        </div>

    </body>

	

	<?php

// if(isset($_POST["submit"])){

//     mysqli_query($conn, "insert into schedule values(NULL, '$_POST[origin]', '$_POST[destination]', '$_POST[date]'  ");

// }
// if(isset($_POST["submit"])){
// 	mysqli_query($conn, "insert into schedule values(NULL, '$_POST[origin]', '$_POST[destination]', '$_POST[date]'  ");

?>
<!-- <script type=text/javascript>

window.location="useravailablebuses.php"; 

</script> -->
<?php



// if(isset($_POST["search"])){
// 	mysqli_query($conn,"search schedule set origin='$_POST[origin]', destination='$_POST[destination]', date='$_POST[dob]' where id=$id");
// }
// ?>

</html>