<?php

require 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

$sql = 'SELECT * FROM titles WHERE id = :id';
$stmt = $pdo->prepare($sql);
$params = ['id' => $id];
$stmt->execute($params);

$title = $stmt->fetch();

//Check for form submit:
$isPutRequest = $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_method'] ?? '') === 'put';

if ($isPutRequest) {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);

    $sql = 'UPDATE titles SET title = :title, description = :description WHERE id = :id';

    $stmt = $pdo->prepare($sql);
    $params = [
        'title' => $title,
        'description' => $description,
        'id' => $id
    ];

    $stmt->execute($params);

    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Update a Films</title>
</head>

<body class="bg-gray-100">
    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">
                My Films
            </h1>
        </div>
    </header>

    <div class="flex justify-center items-center h-screen">
        <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
            <h1 class="text-2xl font-semibold mb-6">Update a Film</h1>
            <form method="POST" action="create.php">
                <!--to create the update:  -->
                <input type="hidden" name="_method" value="put">
                <input type="hidden" name="id" value="<?= $title['id'] ?>">

                <div class="mb-4">
                    <label for="title" class="block text-gray-700">Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-300 focus:outline-none"
                        placeholder="Enter film title" value="<?= $title['title'] ?>">
                </div>
                <div class="mb-4">
                    <label for="description" class="block text-gray-700">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-300 focus:outline-none"
                        placeholder="Enter film description"><?= $title['description'] ?></textarea>
                </div>
                <div class="flex justify-between items-center">
                    <button
                        type="submit"
                        name="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Submit</button>
                    <a href="index.php" class="text-blue-500 hover:underline">Back to Films</a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>