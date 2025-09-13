<?php 
    require_once './database/config.php';


    $is_validate = false;
    $database = new Database();
    $connection = $database->GetConnection();


    if($_SERVER["REQUEST_METHOD"] === "POST")
    {
        $checkifExist = sprintF("SELECT * FROM useraccount WHERE email = '%s'",
                                 $connection->real_escape_string($_POST['email']));
        $result = $connection->query($checkifExist);
        $useraccount = $result->fetch_assoc();

        if($useraccount)
        {
            if(password_verify( $_POST['password'], $useraccount['password']));
            {
                session_start();
                session_regenerate_id();
                $_SESSION['user_email'] = $useraccount['email'];
                header("Location: ./dashboard/");
                exit;
            }
        }
                $is_validate= true;

    }
?>