<?php
require_once '../Controller/UserController.php';

// Check if the user ID is provided in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Instantiate the Controller
    $userController = new UserController();

    // Call the delete function
    $userController->deleteUser($id);

    // Redirect back to the user list after deletion
    header('Location: ListUsers.php');
    exit;
} else {
    // If no ID is provided, redirect or show an error
    header('Location: ListUsers.php');
    exit;
}
?>