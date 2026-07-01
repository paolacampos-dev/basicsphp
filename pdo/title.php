<!-- display just one record from the list file (index.php) and back -->

<?php

require 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

//echo $id

/* DANGER to do like this:
$sql = 'SELECT * FROM titles where id = ' .$id;
Needs to be a prepare statement first if not DB can be manipulate it from the browser
*/

// :is a placeholder
$sql = 'SELECT * FROM titles WHERE id = :id';
$stmt = $pdo->prepare($sql);
$params = ['id' => $id];
$stmt->execute($params);

$title = $stmt->fetch();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>My Films</title>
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
        <div class="md my-1">
            <div class="rounded-lg shadow-md mb-8">
                <div class="p-4">
                    <h2 class="text-xl font-semibold">
                        <?= $title['title'] ?></h2>
                    <p class="text-gray-700 text-lg mt-2 mb-5"><?= $title['description'] ?></p>
                    <a href="index.php">Go Back</a>
                </div>
            </div>

            <!-- Edit button: -->
            <a href="edit.php?id=<?= $title['id'] ?>" class="bg-green-500 text-white px-4 py-2 rounded block w-full text-center mb-4 hover:bg-green-600 focus:outline-none">Edit</a>

            <!-- Delete Form: -->
            <form action="delete.php" method="POST" class="mt-2">
                <input type="hidden" name="_method" value="DELETE">
                <input type="hidden" name="id" value="<?= $title['id'] ?>">
                <button type="submit" name="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 focus:outline-none w-full">Delete</button>
            </form>

        </div>
    </div>

</body>

</html>