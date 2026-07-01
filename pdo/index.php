<!-- PDO (PHP Data Objects) extension of PHP  that provides a way tp connect and work with diferent DB-->

<?php
/*
For getting access to the database, we need the info is on the db.php file:
Therefore, we just add the file directly because is on the same folder:
(If it could be one folder above '../', or two levels '../../')
*/
require 'db.php';

// Prepare a select statement:
//(convention is to write ir stmt or stmh)
$stmt = $pdo->prepare('SELECT * FROM titles');

// Execute the statment:
$stmt->execute();

//Fetch results
//$results = $stmt->fetchAll(PDO::FETCH_ASSOC); --> we add it on the db.file instead of here then we dont need to pass it every time
//we can called as we want to match with the db I called it films
$titles = $stmt->fetchAll();

/* to show just one record here in this code, instead of title.php:
if (isset($_GET['id'])) {
    Show one title
} else {
    Show all titles
}
*/

/*
echo '<pre>';
var_dump($titles);
echo '</pre>';
*/


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>My DB Films</title>
</head>

<body class="bg-gray-100">
    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">
                My Films
            </h1>
        </div>
    </header>
    <div class="container mx-auto p-4 mt-4">
        <?php foreach ($titles as $title):  ?>
            <div class="md my-1">
                <div class="rounded-lg shadow-md">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold"><a href="title.php?id=<?= $title['id'] ?>"><?= $title['title'] ?></a></h2>
                        <p class="text-gray-700 text-lg mt-2"><?= $title['description'] ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="mt-6">
            <a href="create.php" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 focus:outline-none">Create film</a>

        </div>
    </div>

</body>

</html>