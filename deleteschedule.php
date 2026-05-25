<?php
include "config.php";
$id= $_GET["id"];
mysqli_query($conn, "delete from schedule where id=$id");

?>

<script type="text/javascript">
    window.location="adminschedule.php";
</script>