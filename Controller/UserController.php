<?php
require '../Connection.php';
class UserController{

    //get all users
public function getAllUsers(){
    $db=config::getConnexion();
    $sql="SELECT * FROM user";
    try{
        $query=$db->prepare($sql);
        $query->execute();
        return $query->fetchAll();
    }
    catch(Exception $e){
        die('Erreur: '.$e->getMessage());
    }
}

//add user
public function addUser($user1){
    $db=config::getConnexion();
    $sql="INSERT INTO user (email,pwd) VALUES (:e,:p)";
    try{
        $query=$db->prepare($sql);
        $query->execute([
            'e'=>$user1->getEmail(),
            'p'=>$user1->getPwd()
        ]);
    }
    catch(Exception $e){
        die('Erreur: '.$e->getMessage());
    }
}

//delete user
public function deleteUser($id){
    $db=config::getConnexion();
    $sql="DELETE FROM user WHERE id=:i";
    try{
        $query=$db->prepare($sql);
        $query->execute([
            'i'=>$id // Corrected parameter key from 'id' to 'i' based on the SQL
        ]);
    } 
    catch(Exception $e){
        die('Erreur: '.$e->getMessage());
}
}

//update user
public function updateUser($upUser, $id){
        $db = config::getConnexion();
        // Corrected SQL to update email and pwd, as User model has no 'name' property
        $sql = "UPDATE user SET email = :e, pwd = :p WHERE id = :i"; 
        try {
             $query = $db->prepare($sql);
                $query->execute([
                    'e' => $upUser->getEmail(),
                    'p' => $upUser->getPwd(), // Changed to getPwd()
                    'i' => $id
                ]);

         
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }
//get user by id
public function getUserById($id){
    $db = config::getConnexion();
    $sql = "SELECT * FROM user WHERE id = :i";
    try {
        $query = $db->prepare($sql);
        $query->execute(['i' => $id]);
        return $query->fetch();
    } catch (Exception $e) {
        die('Erreur : ' . $e->getMessage());
    }
}
}
?>