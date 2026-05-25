<?php
include "config.php";
$id= $_GET["id"];
mysqli_query($conn, "delete from bookticket where id=$id");

?>

<script type="text/javascript">
    window.location="userticket.php";
</script>