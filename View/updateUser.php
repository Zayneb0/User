<?php
require_once '../Controller/UserController.php';  
require_once '../Model/User.php';

$error = '';
$user = null;
$id = null;
$userController = new UserController();

// 1. Check for ID and fetch user data
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    $userData = $userController->getUserById($id);
    
    if ($userData) {
        // Create a User object from database data (set ID separately)
        $user = new User($userData['email'], $userData['pwd']);
        $user->setId($userData['id']);
    } else {
        // User not found
        header('Location: ListUsers.php');
        exit;
    }
} else {
    // No ID provided
    header('Location: ListUsers.php');
    exit;
}

// 2. Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $id) {
    if (isset($_POST['email']) && isset($_POST['pwd'])) {
        $newEmail = $_POST['email'];
        $newPwd = $_POST['pwd'];

        if (!empty($newEmail) && !empty($newPwd)) {
            // Create a new User object for the updated data
            $updatedUser = new User($newEmail, $newPwd);
            
            // Call the update function
            $userController->updateUser($updatedUser, $id);

            // Redirect to the list after successful update
            header('Location: ListUsers.php');
            exit;
        } else {
            $error = "Veuillez remplir tous les champs.";
        }
    } else {
        $error = "Champs email ou mot de passe manquants.";
    }
}

// Fallback for form display, use $user properties if POST failed or before POST
$displayEmail = $user ? htmlspecialchars($user->getEmail()) : '';
$displayPwd = $user ? htmlspecialchars($user->getPwd()) : '';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'utilisateur</title>
    <style>
        /* Reusing styles from addUser.php */
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            color: #363eddff;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            margin-top: 20px;
            width: 100%;
            background-color: #4660d4ff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #4560a0ff;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #555;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Modifier l'utilisateur #<?php echo $id; ?></h2>

        <?php if (!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <label for="email">Email :</label>
        <input type="text" id="email" name="email" value="<?php echo $displayEmail; ?>" required>

        <label for="pwd">Mot de passe :</label>
        <input type="password" id="pwd" name="pwd" value="<?php echo $displayPwd; ?>" required>

        <input type="submit" value="Modifier">


        <a href="ListUsers.php" class="back-link">← Retour à la liste</a>
    </form>
</body>
</html>