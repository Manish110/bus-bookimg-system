<?php

@include 'config.php';

session_start();



if(!isset($_SESSION['user_name'])){
   header('location:index.php');
}

?>



<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1"> 
        <title>Dashboard</title>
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
                        <a href="userdash.php" ><span class="las la-tachometer-alt"></span><span>Dashboard</span></a>
                    </li>

                    <li>
                        <a href="userticket.php" class="active"><span class="las la-ticket-alt"></span><span>Your Ticket</span></a>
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

                    Your Ticket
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

            
            <hr>
            <div class="card-body">
                 <div class="table-responsive">
                    <table width="100%">
                         <thead>
                             <tr>
                                <td>ID</td>
                                <td>Name</td>
                                <td>Email</td>
                                <td>Address</td>
                                <td>Price</td>
                                <td>Seat Number</td>                            
                                <td>Actions</td>
                            </tr>
                        </thead>
                        <tbody>

                        <?php
                                $email=$_SESSION['user_name'];
                            $res=mysqli_query($conn, "select *from bookticket ");

                                // $res=mysqli_query($conn,"select bookticket.id, bookticket.name, bookticket.email, bookticket.address, bookticket.seatnum ,schedule.price
                                // from bookticket join schedule on bookticket.id = schedule.id WHERE bookticket.email = '$email'");
                                while($row=mysqli_fetch_array($res)){
                                    echo "<tr>";

                                    echo "<td>"; echo $row["id"]; echo"</td>";
                                    echo "<td>"; echo $row["name"]; echo"</td>";
                                    echo "<td>"; echo $row["email"]; echo"</td>";
                                    echo "<td>"; echo $row["address"]; echo"</td>";  
                                    echo "<td>"; echo $row["price"]; echo"</td>";

                                    echo "<td>"; echo $row["seatnum"]; echo"</td>";

                                    echo "<td>"; ?><a href="usercancelticket.php?id=<?php  echo $row["id"]; ?>"><button type="button" class=""><span class="lar la-times-circle"></span><span>Cancel</span></button></a> <?php echo"</td>";
                                    echo "<td>"; ?><a href="userproceedticket.php?id=<?php  echo $row["id"]; ?>"> <button type="button" class=""><span class="las la-arrow-alt-circle-right"></span><span>Proceed</span></button></a> <?php echo"</td>";
                                    echo "</tr>"; 


                                }

                            ?>
                        </tbody>
                    </table>
                    <h3>Total</h3>
            </main>

           
        </div>

    </body>

</html>