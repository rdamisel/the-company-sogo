<?php 
    include "../classes/User.php";

    // Create an Object
    $user = new User;

    // Call the method
    $user->update($_POST, $_FILES);
    // $_POST holds all the data from the form in views/edit-user.php
    // $_FILES holds an array of items uploaded in views/edit-user.php
?>