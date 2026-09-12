<?php

include "../config/database.php";

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM foods
WHERE id='$id'"
);

header(
"Location: ManageFoodMenu.php"
);

exit();

?>