<?php
$con = mysqli_connect("localhost","root","root@123","project","3306");

if($con===false){
  die("could not connect" . mysqli_connect_error());
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    if ($id > 0) {
         $deleteproduct = mysqli_query($con, "DELETE FROM `customer` WHERE id=$id");

         if ($deleteproduct) {
            echo "<script>
                   alert('Customer details deleted Successfully');
                   window.location.href='view_customer.php';
                   </script>";
             } else {
                echo "Oops! Something went wrong:" . mysqli_error($con);
             }
    } else {
        echo "<h1>Error: Invalid ID provided for deletion.</h1>";
    }
} else {
    echo "<h1> Error: No ID provided for deletion.</h1>";
}
mysqli_close($con);
?>
