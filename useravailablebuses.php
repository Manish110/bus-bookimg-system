<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['admin_name'])){
   header('location:index.php');
}

?>



<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1"> 
        <title>Available Bus</title>
        <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
        <link rel= "stylesheet" href="dash.css">
    <style type="text/css">
        .pro{
            position: relative;
				left: 300px;
				top: -27px;
        }
        .but{
            position: relative;
				left: -60px;
				top: 1px;
        }
    </style>
    </head>
    <input type="checkbox" id="nav-toggle">
        <div class="sidebar">
            <div class="sidebar-brand">
                <h1><span class="las la-2x la-bus"></span> <span>Bus Booking</span></h1>
            </div>

            <div class="sidebar-menu">
                <ul>
                <li>
                        <a href="userdash.php" class="active" ><span class="las la-tachometer-alt"></span><span>Dashboard</span></a>
                    </li>
                    <li>
                        <a href="userticket.php"><span class="las la-ticket-alt"></span><span>Your Ticket</span></a>
                    </li>
                    <li>
                        <a href="usershortestpath.php"><span class="lab la-mendeley"></span><span>Predict Path</span></a>
                    </li>
                    <li>
                        <a href="userprofile.php" ><span class="las la-user-alt"></span><span>User Profile</span></a>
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

                    <!-- Manage Bus -->
                </h2>

               

                <div class="user-wrapper">
                <a href="adminprofile.php"><img src="user.jpg" width="30px" height="30px" alt=""></a>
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
    <body>
        <main>

<h1>Available Buses</h1>
<!-- <button name="submit" type="submit" class="pro"> <a href="addbus.php"><span class="las la-plus"></span><span>Add Bus</span></a></button> -->
<hr>
<!-- 
            <div class="card-body">
                 <div class="table-responsive">
                    <table width="100%">
                         <thead>
                             <tr> -->
                                <!-- <td>ID</td>
                                <td>Bus Name</td>
                                <td>Bus Plate</td>
                                <td>Seat Capacity</td>
                                <td>Status</td> -->
                                <!-- <td>Address</td>
                                <td>Phone Number</td> -->
                                <!-- <td>Actions</td> -->
                            <!-- </tr>
                        </thead> -->
                        <tbody>

                            <?php
                            $sql = "SELECT * FROM schedule WHERE origin='$origin' AND destination='$destination' AND date='$dob'";
                            $result = mysqli_query($conn, $sql);
                        
                        
                            if (mysqli_num_rows($result) > 0) {
                            
                                echo '<table>';
                                echo '<tr><th>Origin</th><th>Destination</th><th>Date</th></tr>';
                                while ($row = mysqli_fetch_assoc($result)) {
                                  echo '<tr>';
                                  echo '<td>' . $row['origin'] . '</td>';
                                  echo '<td>' . $row['destination'] . '</td>';
                                  echo '<td>' . $row['date'] . '</td>';
                                //   echo '<td>' . $row['time'] . '</td>';
                                //   echo '<td>' . $row['price'] . '</td>';
                                  echo '</tr>';
                                }
                                echo '</table>';
                              } else {
                                
                                echo 'No tickets available.';
                              }

                                // $res=mysqli_query($conn,"select * from user");
                                // while($row=mysqli_fetch_array($res)){
                                //     echo "<tr>";

                                //     echo "<td>"; echo $row["id"]; echo"</td>";
                                //     echo "<td>"; echo $row["bname"]; echo"</td>";
                                //     echo "<td>"; echo $row["bplate"]; echo"</td>";
                                //     echo "<td>"; echo $row["seatcap"]; echo"</td>";
                                    // echo "<td>";  if($row['status']==1){
                                    //     echo'<p><a href="status.php?id='.$row['id'].'&status=0" class=""><span class="las la-toggle-on"></span><span>Active</span</a></p>';
                                    // }else{

                                    //     echo'<p><a href="status.php?id='.$row['id'].'&status=1" class=""><span class="las la-toggle-off"></span><span>Deactive</span</a></p>';
                                    // }; echo"</td>";
                                    
                                    // echo "<td>"; echo $row["address"]; echo"</td>";
                                    // echo "<td>"; echo $row["phone"]; echo"</td>";
                                    // echo "<td>"; ?><a href="edit.php?id=<?php  echo $row["id"]; ?>"><button type="button" class=""><span class="las la-edit"></span><span>Edit</span></button></a> <?php echo"</td>";
                                    // echo "<td>"; ?><a href="delete.php?id=<?php  echo $row["id"]; ?>"> <button type="button" class=""><span class="las la-trash-alt"></span><span>Delete</span></button></a> <?php echo"</td>";
                                    // echo "</tr>"; 


                                
                                

                            // ?>
                            <!-- //  <td> -->
                               <?php
                            //     if($row['status']==1){
                            //         echo'active';
                            //     }else{
                            //         echo'deactive';
                            //     }
                            //     ?>
                            <!-- //  </td> -->
                    </tbody>

                </div>
                </div>
        </main>
    </body>

    <?php

if(isset($_POST["submit"])){

    mysqli_query($conn, "insert into user values(NULL, '$_POST[bname]', '$_POST[bplate]', '$_POST[seatcap]', '$_POST[status]', ");
    // '$_POST[address]', '$_POST[phone]', ");

}





?>

</html>