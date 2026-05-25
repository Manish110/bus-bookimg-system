<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['user_name'])){
   header('location:index.php');
}

if(isset($_POST['submit'])){

    // $seatcap=mysqli_real_escape_string($conn, $_POST['seatcap']);
	

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get the selected seats
        $selectedSeats = isset($_POST['seat']) ? $_POST['seat'] : array();

       
        
    
        // Process the selected seats
        foreach ($selectedSeats as $seat) {
            // Book the seat
            $sql = "UPDATE seats SET is_booked = 1 WHERE seat_number ='$seat'";

            $sql = "INSERT INTO seats (seat_number, is_booked) VALUES ('$seat', 'is_booked')";
            // $result = mysqli_query($conn, $insertQuery);
        
    
            if (mysqli_query($conn, $sql)){
                echo "<p>Seat $seat has been booked.</p>";
                header('location:userbook2.php');
            } else {
                echo "Error updating record: " . $conn->error;
            }
           
    }

  
    foreach ($selectedSeats as $seat) {
        if (in_array($seat, $selectedSeats)) {
            // Seat is booked, do not display it
            continue;
        }
    }


    }
    
    // Retrieve available seats from database
    $select = "SELECT seat_number FROM seats WHERE is_booked = 0";

    $result = mysqli_query($conn, $select);


    if (mysqli_query($conn, $result)) {
        // Insertion successful
        echo "Data inserted successfully!";
        // header('location:userbook2.php');
    
    } else {
        // Insertion failed
        echo "Error: " . mysqli_error($conn);
        
    }

}
// if ($result->num_rows > 0) {
?>


    
 <!DOCTYPE html>
 <html>
     <head>
         <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1"> 
         <title>Book Ticket</title>
         <script>
    function toggleCheckbox(checkboxId) {
      var checkboxes = document.querySelectorAll('input[type="checkbox"]');
      checkboxes.forEach(function(checkbox) {
        if (checkbox.id !== checkboxId) {
          checkbox.checked = false;
        }
      });
    }
  </script>
        <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.7.0.min.js"></script>
         <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
         <link rel= "stylesheet" href="dash.css">
         <script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script>
         <style type="text/css">
            .chkbx{
                padding: 4px 8px;
                
            }
            .chkbx2{
                /* padding: 0px 20px; */
                margin-right: 30px;
            }
            /* .chkbx2 input[type="checkbox"] {
    margin-right: 30px;
    
} */
            .button{
				background-color: transparent;
				display: block;
				margin: 0px 100px 10px 0px;
				text-align: center;
				border-radius: 12px;
				padding: 4px 10px;
				outline: none;
				color: black;
				cursor: pointer;
				transition: 0.25px;
				width: 12%;
				font-size: larger;
				font-weight: bold;
			}
            .button:hover{
				background-color: #5390F5;
            }
         </style>
        
   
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

                     Dashboard
                 </h2>

               


                 <div class="user-wrapper">
                 <a href="userprofile.php"><img src="user.jpg" width="30px" height="30px" alt=""></a>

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
             <div class="main">
             <main>

             <form method="POST">
                <center class="">
                    <table class="">

                    <tr>
										<td class='btn-group' width='139'>
											
											<label class="">
                                            <input type="checkbox" class="chkbx" name='seat[]' id='1' value='1'  autocomplete='off'  <?php $seat = array(); if (in_array(array('seat_number' => '1'), $seat)) { echo "disabled checked";}  ?>>&nbsp;1
											</label>
                                            <label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='2' value='2' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '2'), $seat)) { echo "disabled checked";}  ?>>&nbsp;2
											</label>
                                            <label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='3' value='3' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '3'), $seat)) { echo "disabled checked";} ?>>&nbsp;3
											</label>
                                            <td class='btn-group' width='139'>
											<label class='btn btn-primary'>
												<a value='' ><button type="button" class="">Driver's seat</button></a>
											</label>
										</td>
									</tr>
                                    <tr>
										<td class='btn-group' width='139'>
											
											<label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='4' value='4' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '4'), $seat)) { echo "disabled checked";} ?>>&nbsp;4
											</label>
                                            <label class='chkbx'>
                                            <input type="checkbox" name='seat[]' id='5' value='5' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '5'), $seat)) { echo "disabled checked";} ?>>&nbsp;5
											</label>
                                            <label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='6' value='6' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '6'), $seat)) { echo "disabled checked";} ?>>&nbsp;6
											</label>
                                        </td>
									</tr>
                                    <tr>
										<td class='btn-group' width='139'>
											
											<label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='7' value='7' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '7'), $seat)) { echo "disabled checked";} ?>>&nbsp;7
											</label>
                                            <label class='chkbx'>
                                            <input type="checkbox" name='seat[]' id='8' value='8' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '8'), $seat)) { echo "disabled checked";} ?>>&nbsp;8
											</label>
                                            <label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='9' value='9' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '9'), $seat)) { echo "disabled checked";} ?>>&nbsp;9
											</label>
                                        </td>
									</tr>
                                    <tr>
										<td class='btn-group' width='139'>
											
											<label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='10' value='10' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '10'), $seat)) { echo "disabled checked";} ?>>&nbsp;10
											</label>
                                            <label class='chkbx2'>
                                            <input type="checkbox" name='seat[]' id='11' value='11' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '11'), $seat)) { echo "disabled checked";} ?>>&nbsp;11
											</label>
                                            <label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='12' value='12' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '12'), $seat)) { echo "disabled checked";} ?>>&nbsp;12
											</label>
                                            <label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='13' value='13' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '13'), $seat)) { echo "disabled checked";} ?>>&nbsp;13
											</label>
                                        </td>
									</tr>
                                    </tr>
                                    <tr>
										<td class='btn-group' width='139'>
											
											
                                            <label class=''>
                                            <input type="checkbox" name='seat[]' id='14' value='14' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '14'), $seat)) { echo "disabled checked";} ?>>&nbsp;14
											</label>
                                            <label class='chkbx2'>
                                            <input type="checkbox" name='seat[]' id='15' value='15' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '15'), $seat)) { echo "disabled checked";} ?>>&nbsp;15
											</label>
                                            <label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='16' value='16' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '16'), $seat)) { echo "disabled checked";} ?>>&nbsp;16
											</label>
                                            <label class=''>
                                            <input type="checkbox" name='seat[]' id='17' value='17' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '17'), $seat)) { echo "disabled checked";} ?>>&nbsp;17
											</label>
                                        </td>
									</tr>
                                    <tr>
										<td class='btn-group' width='139'>
											
											
                                            <label class='btn btn-default'>
                                            <input type="checkbox" name='seat[]' id='18' value='18' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '18'), $seat)) { echo "disabled checked";} ?>>&nbsp;18
											</label>
											<label class='chkbx2'>
                                            <input type="checkbox" name='seat[]' id='19' value='19' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '19'), $seat)) { echo "disabled checked";} ?>>&nbsp;19
											</label>
                                            <b></b>
                                            <label class=''>
                                            <input type="checkbox" name='seat[]' id='20' value='20' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '20'), $seat)) { echo "disabled checked";} ?>>&nbsp;20
											</label>
                                            <label class=''>
                                            <input type="checkbox" name='seat[]' id='21' value='21' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '21'), $seat)) { echo "disabled checked";} ?>>&nbsp;21
											</label>
                                        </td>
									</tr>
                                    <tr>
										<td class='btn-group' width='139'>
											
									</tr>
                                    <tr>
										<td class='btn-group' width='139'>
											
											<label class=''>
                                            <input type="checkbox" name='seat[]' id='22' value='22' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '22'), $seat)) { echo "disabled checked";} ?>>&nbsp;22
											</label>
                                            <label class=''>
                                            <input type="checkbox" name='seat[]' id='23' value='23' autocomplete='off'  <?php $seat = []; if (in_array(array('seat_number' => '23'), $seat)) { echo "disabled checked";} ?>>&nbsp;23
                                            </label>
                                            
                                        </td>
									</tr>
                    </tr>
                    </table>
                    <br>
            <input type="submit" name="submit" class="button" name="update" value="Book Seats">
        
                </center>




      
 
                
                
 
             
             </form>
                           
                           </main>
        </div>

        <!-- <script type="text/javascript">
										     jQuery(document).ready(function(){
									     
									          var checkboxes = $("input[type='checkbox']"),
									              submitButt = $("input[type='submit']");

									          checkboxes.click(function() {
									              submitButt.attr("disabled", !checkboxes.is(":checked"));
												  
									          });

									         })
									                                                  
																					                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     
										    </script>
											<script type="text/javascript">
											var count=0
											function display(elem){
											if (elem.checked) {
											count = count + 1;
											if (count>4) {
											count = 4;
											swal("Error", "Sorry you can only choose 4 seats!", "error");
											elem.checked = false;
											}
											}else{
											count = count-1;
											}
											}
											</script> -->



                                            <!-- <script type="text/javascript">
			function validateCheckBox()
			{
				var c = document.getElementsByTagName('input');
				for (var i = 0; i < c.length; i++)
				{
					if (c[i].type == 'checkbox')
					{
						if (c[i].checked) 
						{
							return true;
						}
					}
				}
				alert('Please select at least 1 ticket.');
				return false;
			}
		</script> -->

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
       
    </body>

    <!-- <?php



// if(isset($_POST["update"])){
//     $sql = "UPDATE seats SET is_booked = 1  WHERE id='$id'";
// }
?> -->
</html>