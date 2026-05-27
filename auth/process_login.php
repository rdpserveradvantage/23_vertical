<?php 
include('../config.php');
session_start();
error_reporting(1);

$uname = $_REQUEST['username'];
$password = $_REQUEST['password'];

if ($uname && $password) {

    // Sanitize inputs
    $uname = pg_escape_string($con, $uname);
    $password = pg_escape_string($con, $password);

    // SQL query
    $query = "SELECT * FROM loginusers WHERE uname = '$uname' AND pwd = '$password' AND user_status = true";
    $sql = pg_query($con, $query);
    $result = pg_num_rows($sql);

    if ($result > 0) {
        $sql_result = pg_fetch_assoc($sql);

        if ($sql_result['user_status'] == 1 || $sql_result['user_status'] == true) {
            $_SESSION['auth'] = 1;
            $_SESSION['username'] = $sql_result['name'];
            $_SESSION['designation'] = $sql_result['designation'];
            $_SESSION['userid'] = $sql_result['id'];
            $_SESSION['level'] = $sql_result['level'];
            $_SESSION['uname'] = $sql_result['uname'];
            $_SESSION['branch'] = $sql_result['branch'];
            $_SESSION['zone'] = $sql_result['zone'];
            $_SESSION['cust_id'] = $sql_result['cust_id'];

            if ($uname == 'admin@gmail.com') {
                $_SESSION['access'] = 1;
            }

            // ✅ Generate custom token
            $custom_token = bin2hex(openssl_random_pseudo_bytes(32));
            $datetime = date('Y-m-d H:i:s');
            $userid = $sql_result['id'];

            // ✅ Store token in DB
            $update_token_sql = "UPDATE loginusers SET token = '$custom_token', updated_at = '$datetime' WHERE id = '$userid'";
            pg_query($con, $update_token_sql);

            // ✅ Save in session
            $_SESSION['cftoken'] = $custom_token;

            $response['success'] = true;
            $response['redirect'] = 'index.php';

            header('Content-Type: application/json');
            echo json_encode($response);
        } else {
            $response['success'] = false;
            $response['message'] = 'Account is inactive';
            $response['redirect'] = 'login.php';
            header('Content-Type: application/json');
            echo json_encode($response);
        }

    } else {
        $response['success'] = false;
        $response['message'] = 'Invalid username or password';
        $response['redirect'] = 'login.php';
        header('Content-Type: application/json');
        echo json_encode($response);
    }

} else {
    $response['success'] = false;
    $response['message'] = 'Please provide both username and password';
    $response['redirect'] = 'login.php';
    header('Content-Type: application/json');
    echo json_encode($response);
}
