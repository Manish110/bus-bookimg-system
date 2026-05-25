<?php
include "config.php";
$id= $_GET["id"];
mysqli_query($conn, "delete from user where id=$id");

?>

<script type="text/javascript">
    window.location="adminmanagebus.php";
</script>