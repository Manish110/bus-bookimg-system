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
        <title>Manage Bus Route</title>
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
                        <a href="admindash.php" ><span class="las la-tachometer-alt"></span><span>Dashboard</span></a>
                    </li>
                    <li>
                        <a href="adminmanagebus.php" ><span class="las la-bus-alt" ></span><span>Manage Bus</span></a>
                    </li>
                    <li>
                        <a href="adminmanageroute.php" class="active"><span class="las la-road" ></span><span>Manage Routes</span></a>
                    </li>
                    <li>
                        <a href="adminschedule.php"><span class="las la-calendar"></span><span>Manage Schedule</span></a>
                    </li>

                    <li>
                        <a href="adminbank.php" ><span class="las la-piggy-bank"></span><span>Bank List</span></a>
                    </li>


                    <li>
                        <a href="adminprofile.php" ><span class="las la-user-alt"></span><span>Admin Profile</span></a>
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

                    Manage Route
                </h2>

               

                <div class="user-wrapper">
                <a href="adminprofile.php"><img src="user.jpg" width="30px" height="30px" alt=""></a>
                    <div>
                    <?php
                        $email=$_SESSION['admin_name'];
                        $res=mysqli_query($conn,"select * from admin where id= $email");
                        while($row=mysqli_fetch_array($res)){
                        
                        echo $row["fname"];  
                        }
                        ?><br>
                        <small>Admin</small>
                    </div>
                </div>
            </header>
    <body>
        <main>

<h1>To Add Route</h1>
<button name="submit" type="submit" class="pro"> <a href="addroute.php"><span class="las la-plus"></span><span>Add route</span></a></button>
<hr>

            <div class="card-body">
                 <div class="table-responsive">
                    <table width="100%">
                         <thead>
                             <tr>
                                <td>ID</td>
                                <td>Source</td>
                                <td>Destination</td>
                                <td>Weight(Distance)</td>
                                <!-- <td>Status</td> -->
                                <!-- <td>Address</td>
                                <td>Phone Number</td> -->
                                <td>Actions</td>
                            </tr>
                        </thead>
                        <tbody>

                            <?php

                                $res=mysqli_query($conn,"select * from bus_routes");
                                while($row=mysqli_fetch_array($res)){
                                    echo "<tr>";

                                    echo "<td>"; echo $row["id"]; echo"</td>";
                                    echo "<td>"; echo $row["source"]; echo"</td>";
                                    echo "<td>"; echo $row["destination"]; echo"</td>";
                                    echo "<td>"; echo $row["weight"]; echo"</td>";
                                    // echo "<td>";  if($row['status']==1){
                                    //     echo'<p><a href="adminstatus.php?id='.$row['id'].'&status=0" class=""><span class="las la-toggle-on"></span><span>Active</span</a></p>';
                                    // }else{

                                    //     echo'<p><a href="adminstatus.php?id='.$row['id'].'&status=1" class=""><span class="las la-toggle-off"></span><span>Inactive</span</a></p>';
                                    // }; echo"</td>";
                                    
                                    // echo "<td>"; echo $row["address"]; echo"</td>";
                                    // echo "<td>"; echo $row["phone"]; echo"</td>";
                                    echo "<td>"; ?><a href="editroute.php?id=<?php  echo $row["id"]; ?>"><button type="button" class=""><span class="las la-edit"></span><span>Edit</span></button></a> <?php echo"</td>";
                                    echo "<td>"; ?><a href="deleteroute.php?id=<?php  echo $row["id"]; ?>"> <button type="button" class=""><span class="las la-trash-alt"></span><span>Delete</span></button></a> <?php echo"</td>";
                                    echo "</tr>"; 


                                }
                                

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

    mysqli_query($conn, "insert into bus_routes values(NULL, '$_POST[source]', '$_POST[destination]', '$_POST[weight]'");
    // '$_POST[address]', '$_POST[phone]', ");

}





?>

</html>