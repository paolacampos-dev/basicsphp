<!--$_FILES - uploading files -->

<?php
$title = '';
$description = '';
$submitted = false;
$messages = [];



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $title = htmlspecialchars($_POST['title'] ?? '');
    $description = htmlspecialchars($_POST['description'] ?? '');

    if (empty($title)) {
        $messages[] = ['text' => 'Title is required', 'color' => 'text-red-500'];
        $submited = false;
    }

    if (empty($description)) {
        $messages[] = ['text' => 'Description is required', 'color' => 'text-red-500'];
        $submited = false;
    }

    /* choosing a file from the form: gives all files as an  array
    echo '<pre>';
    var_dump($_FILES);
    echo '</pre>';

    if i just want one file from the array:
    echo '<pre>';
    echo $_FILES['nameOfTheFile(in this case 'logo')']['field that I want from the array'];
    echo '<pre>'; */

    // set a variable for this file called logo
    $file = $_FILES['logo'];
    // then now we will be able to access whatever file whe want from this file as => $file['name of the field we want'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        //echo 'success';
        //Specify where to upload(location) =>will be inside of the folder we are working now (supergloblas/files/'uploads/'):
        $uploadDir = 'uploads/';

        // Check and create a dir folder if does not exist:
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Create file name:
        $fileName = uniqid() . '-' . $file['name'];

        // If we want to run more checks as file type:
        $allowedExtensions = ['jpg', 'jepg', 'png'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Make sure extension is on array:
        if (in_array($fileExtension, $allowedExtensions)) {

            // upload file will move the file wherever we want(tempName, location . nameOfTheFile)
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
                // instead of: echo 'File Uploaded!';
                $messages[] = ['text' => 'File uploaded successfully', 'color' => 'text-green-500'];
                $submitted = true;
            } else {
                // instead of: echo 'File Upload Error: ' . $file['error '];
                $messages[] = ['text' => 'File Upload Error', 'color' => 'text-red-500'];
            }
        } else {
            // instead of: echo 'Invalid File Type';
            $messages[] = ['text' => 'File must be an image', 'color' => 'text-red-500'];
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Job Listing</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="flex justify-center items-center h-screen">
        <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
            <h1 class="text-2xl font-semibold mb-6">
                Create Job Listing
            </h1>
            <?php foreach ($messages as $message) : ?>
                <p class="<?= $message['color'] ?> mb-1">
                    <?= $message['text'] ?>
                </p>
            <?php endforeach; ?>

            <!-- by default: method = "get" -->
            <!-- enctype ued for files -->
            <form method="post" enctype="multipart/form-data"> <!-- if action="to whatever file even external one as .php". if action is not added then it will be submitted to the page page is on -->
                <div class="mb-4">
                    <label for="title"
                        class="block text-gray-700 font-medium">
                        Title
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="Enter job title"
                        class="w-full px-4 py-2 border rounded focus:ring">
                </div>

                <div class="mb-4">
                    <label for="description"
                        class="block text-gray-700 font-medium">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Enter job description"
                        class="w-full px-4 py-2 border rounded focus:ring"></textarea>
                </div>

                <!-- File input: -->
                <div class="mb-4">
                    <label
                        for="resume"
                        class="block text-gray-700 font-medium">
                        Logo
                    </label>
                    <input
                        type="file"
                        id="logo"
                        name="logo"
                        class="w-full px-4 py-2 border rounded focus:ring focus:ring-blue-300 focus:outline-none">
                </div>

                <div class="flex justify-between">
                    <button
                        type="submit"
                        name="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded">
                        Create Listing
                    </button>
                    <a href="#"
                        class="text-blue-500 hover:underline">
                        Back to Listings
                    </a>
                </div>
            </form>

            <?php if ($submitted) : ?>
                <!--  Display submitted data -->
                <div class="mt-6 p-4 border rounded bg-gray-200">
                    <h2 class="text-lg font-semibold">Submitted Job Listing:</h2>
                    <p><strong>Title:</strong><?= $title ?></p>
                    <p><strong>Description:</strong><?= $description ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>