<?php
$db_host = "localhost";      
$db_user = "root";           
$db_pass = "";               
$db_name = "paknews_db";   

try {
    $dsn = "mysql:host=" . $db_host . ";dbname=" . $db_name . ";charset=utf8mb4";
    
    $conn = new PDO($dsn, $db_user, $db_pass);
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("<h3>Database connection error!</h3>" . 
        "<p><strong>ErrorMessage:</strong> " . $e->getMessage() . "</p>" . 
        "<p><em>Note for Viva: Make sure your XAMPP Control Panel has Apache and MySQL running! </em></p>");
}
?>
