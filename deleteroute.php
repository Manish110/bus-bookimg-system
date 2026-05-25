<?php
include "config.php";
$id= $_GET["id"];
mysqli_query($conn, "delete from bus_routes where id=$id");

?>

<script type="text/javascript">
    window.location="adminsmanageroute.php";
</script>