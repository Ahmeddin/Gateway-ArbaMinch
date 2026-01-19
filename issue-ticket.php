<?php
session_start();
include('includes/config.php');
if(!isset($_SESSION['login'])) { header('location:index.php'); }
?>
<!DOCTYPE HTML>
<html>
<head><title>Support Tickets</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include('includes/header.php');?>
<div class="container">
    <div class="privacy">
        <h3>Support Tickets</h3>
        <button onclick="document.getElementById('write-us-modal').style.display='block'" class="btn" style="margin-bottom:20px;">Open New Ticket</button>
        <table>
            <thead><tr><th>ID</th><th>Issue</th><th>Description</th><th>Admin Remark</th><th>Date</th></tr></thead>
            <tbody>
                <?php 
                $uemail=$_SESSION['login'];
                $query=mysqli_query($conn, "SELECT * FROM tblissues WHERE UserEmail='$uemail'");
                while($row=mysqli_fetch_array($query)) { ?>
                <tr>
                    <td>#ISS-<?php echo $row['id'];?></td>
                    <td><?php echo $row['Issue'];?></td>
                    <td><?php echo $row['Description'];?></td>
                    <td><?php echo $row['AdminRemark'] ? $row['AdminRemark'] : 'Pending';?></td>
                    <td><?php echo $row['PostingDate'];?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php include('includes/footer.php');?>
</body>
</html>