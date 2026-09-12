<?php

session_start();

include "config/database.php";

if(isset($_POST['suggestion']))
{
    $suggestion =
    mysqli_real_escape_string(
    $conn,
    $_POST['suggestion']
    );

    if(isset($_SESSION['user_id']))
    {
        $userId =
        $_SESSION['user_id'];

        $userName =
        mysqli_real_escape_string(
        $conn,
        $_SESSION['name']
        );
    }
    else
    {
        echo "Please login first";
        exit();
    }

    $sql =
    "INSERT INTO food_suggestions
    (
    user_id,
    user_name,
    suggestion
    )
    VALUES
    (
    '$userId',
    '$userName',
    '$suggestion'
    )";

    if(mysqli_query($conn,$sql))
    {
        echo "success";
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>