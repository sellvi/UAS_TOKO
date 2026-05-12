
<?php
session_start();

require_once 'Auth.php';

$auth = new Auth();

if(
    $auth->login(
        $_POST['username'],
        $_POST['password']
    ) > 0
){

    $_SESSION['login'] = true;

    header("Location: index.php");

}else{

    echo "
    <script>

        alert('Login gagal');

        window.location='login.php';

    </script>
    ";
}
?>