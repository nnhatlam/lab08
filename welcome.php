<?php
session_start();
if (isset($_SESSION['username'])) {
    include 'header.inc';
?>
    <h1>Welcome <?php echo $_SESSION['username']; ?>!</h1>
<?php
    include 'footer.inc';
} else {
    header('Location: login.html');
}
?>