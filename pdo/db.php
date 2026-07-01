<?php

/*check if .env file is loading properly:
echo '<pre>';
print_r($_ENV);
echo '</pre>';
exit;
should give an array with all the DB credentials on it */

//to connect with .env file in the terminal(composer require vlucas/phpdotenv):
require dirname(__DIR__) . '/vendor/autoload.php';

//to tell Dotenv where .env file it is:
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();



//DB creds:
$password = $_ENV['DB_PASSWORD'];
$dbName = $_ENV['DB_NAME'];
$username = $_ENV['DB_USER'];
$host = $_ENV['DB_HOST'];
$port = 3306;

// Data Source Name (dsn) = a string that tells PDO how to connect to the DB:
// mysql (DB type); host (Where the DB server is); port (Which port MySQL is listening on); dbname (Which DB to use); character encoding;
$dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8;";

try {

    /* Check if the file is reading the .env file:
    var_dump($_ENV['DB_HOST'] ?? null);
    var_dump($_ENV['DB_NAME'] ?? null);
    var_dump($_ENV['DB_USER'] ?? null);
    var_dump($_ENV['DB_PASSWORD'] ?? null);
    */

    // Create a PDO instance:
    $pdo = new PDO($dsn, $username, $password);

    /* 
    If DB connects:
    echo 'Database Connected...';
    */

    //set PDO to throw exceptions on error (setAttribute() is just a method in the PDO class)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //Fetch as Associat array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If there is an error catch it here:
    echo 'Connection failed: ' . $e->getMessage();
}
