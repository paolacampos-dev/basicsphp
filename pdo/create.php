<?php

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    //echo $title, $description;

    //another convention instead of calling it sql called query
    $sql = 'INSERT INTO titles (title, description) VALUES (:title, :description)';
    $stmt = $pdo->prepare($sql);
    $params = [
        'title' => $title,
        'description' => $description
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
    <title>Create a Films Title</title>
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
            <h1 class="text-2xl font-semibold mb-6">Create a Film</h1>
            <form method="POST" action="create.php">
                <div class="mb-4">
                    <label for="title" class="block text-gray-700">Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-300 focus:outline-none"
                        placeholder="Enter film title">
                </div>
                <div class="mb-4">
                    <label for="description" class="block text-gray-700">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-300 focus:outline-none"
                        placeholder="Enter film description"></textarea>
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