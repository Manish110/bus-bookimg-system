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
        <title>Profile</title>
        <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
        <link rel= "stylesheet" href="dash.css">
    </head>
    <body>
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
                        <a href="adminmanagebus.php" ><span class="las la-bus-alt"></span><span>Manage Bus</span></a>
                    </li>
                    <li>
                        <a href="adminmanageroute.php" ><span class="las la-road" ></span><span>Manage Routes</span></a>
                    </li>
                    <li>
                        <a href="adminschedule.php"><span class="las la-calendar"></span><span>Manage Schedule</span></a>
                    </li>

                    <li>
                        <a href="adminbank.php" ><span class="las la-piggy-bank"></span><span>Bank List</span></a>
                    </li>


                    <li>
                        <a href="adminprofile.php" class="active"><span class="las la-user-alt"></span><span>Admin Profile</span></a>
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

                    Profile
                </h2>



                <div class="user-wrapper">
                <a href="adminprofile.php"> <img src="user.jpg" width="30px" height="30ox" alt=""></a>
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
            
   
    
    <main>
               
                
                
               <?php
                               $email=$_SESSION['admin_name'];
                               $res=mysqli_query($conn,"select * from admin where id= $email");
                               while($row=mysqli_fetch_array($res)){
                                   
                                   echo"<table>";

                                   echo"<tr>";
                                   echo "<td>"; echo "<b>First Name</b>"; echo"</td>"; 
                                   echo "<td>"; echo $row["fname"]; echo"</td>" ;
                                   echo"</tr>"; 

                                   echo"<tr>";
                                   echo "<td>"; echo "<b>Last Name</b>"; echo"</td>"; 
                                   echo "<td>"; echo $row["lname"]; echo"</td>"; 
                                   echo"</tr>";

                                   echo"<tr>";
                                   echo "<td>"; echo "<b>Email</b>"; echo"</td>"; 
                                   echo "<td>"; echo $row["email"]; echo"</td>"; 
                                   echo"</tr>";

                                   echo"<tr>";
                                   echo "<td>"; echo "<b>Address</b>"; echo"</td>"; 
                                   echo "<td>"; echo $row["address"]; echo"</td>"; 
                                   echo"</tr>";

                                   echo"<tr>";
                                   echo "<td>"; echo "<b>Date of Birth</b>"; echo"</td>"; 
                                   echo "<td>"; echo $row["dob"]; echo"</td>"; 
                                   echo"</tr>";

                                   echo"<tr>";
                                   echo "<td>"; echo "<b>Gender</b>"; echo"</td>"; 
                                   echo "<td>"; echo $row["gender"]; echo"</td>"; 
                                   echo"</tr>";
                                   
                                   echo"</table>";


                               }

                           ?>


    </body>
</html>