Udemy
**PHP from scratch course - Brad Traversy**

---

Run the terminal: php -S localhost:3000
then save and refresh the browser

---

## to write in php: <?php         ?> (Execute in the server and sent to the browser what interprets)

**shortcuts to create html:**

h2.text-xl.font-semibold then press enter and it will format itself

<!-- input:submit (press enter) --> <input type="submit" value="">

// .grid-item (press TAB) --> will complete as a CSS class => <div class="grid-item"></div>
// span.text-xs.text-white.bg-blue-500.rounded-full.px-2.py-1.ml-2 (press TAB) --><span class="text-xs text-white bg-blue-500 rounded-full px-2 py-1 ml-2"></span> (Settings --> settings --> Emmet include languages -php-html)
echo is used as print <?php   echo 'hello'; ?> the ; marks the end of the instruction ==> shortcut <?= '   '?> means ==> php echo >

---

echo '<pre>'; --> will format the output nice and neat
inside a function needs to be closed afterwrads and before the end of the function
echo '</pre>'

---

## die(); will kill anyhting that comes afterwards. It will finish here

PHP documentation: (https://www.php.net/manual/en/ref. .php)

---

**Permissions when creating a file through the code:**
0755 is a set of Linux/Unix file permissions
mkdir($uploadDir, 0755, true);
--> the 0755 tells the operating system who can read, write, and execute the directory.
Owner Group Others
7 5 5

Each number is a combination of:
4 = Read (r)
2 = Write (w)
1 = Execute (x)

So:
7 = 4 + 2 + 1 = rwx
5 = 4 + 0 + 1 = r-x
5 = 4 + 0 + 1 = r-x

Which means:
Owner = rwx (read, write, execute)
Group = r-x (read, execute)
Others = r-x (read, execute)

In directory form:
drwxr-xr-x
Why use 0755?

For an uploads folder:
uploads/
Your application can create files there.
Other users/processes can read the directory.
Nobody except the owner can modify it.
Common permissions
0755 -> drwxr-xr-x (most common for directories)
0644 -> -rw-r--r-- (most common for files)
0777 -> drwxrwxrwx (everyone can do everything - usually bad)
0700 -> drwx------ (only owner has access)

mkdir($uploadDir, 0755, true);
means:
"Create the directory with normal, reasonably secure permissions."

---

# PHP From Scratch - Brad Traversy (UDEMY)

My personal notes, concepts, and quick-reference guide.

---

# Development Environment

## Start PHP Local Server

Run from the project folder:

```bash
php -S localhost:8000
```

After making changes:

1. Save the file.
2. Refresh the browser.

---

# PHP Basics

## PHP Tags

PHP code is executed on the server and the result is sent to the browser.

```php
<?php

?>
```

### Echo Output

```php
echo 'Hello World';
```

Shortcut:

```php
<?= 'Hello World' ?>
```

Equivalent to:

```php
<?php echo 'Hello World'; ?>
```

Purpose:

- Display content in the browser.
- Commonly used inside HTML.

---

## Statement Terminator

```php
echo 'Hello';
```

The semicolon (`;`) marks the end of a PHP statement.

---

## die()

```php
die();
```

Purpose:

- Stops script execution immediately.
- Nothing after it will run.
  Useful for debugging.

---

# Debugging

## Format Output

```php
echo '<pre>';
var_dump($variable);
echo '</pre>';
```

Purpose:

- Makes arrays and objects easier to read.
- Commonly used when debugging.

Example:

```php
echo '<pre>';
var_dump($_POST);
echo '</pre>';
```

---

# Forms

## GET Requests

Data appears in the URL.
Example:

```text
http://localhost:8000/?location=Chicago
```

Access with:

```php
$_GET['location']
```

Purpose:

- Filters
- Search terms
- Pagination
- URL parameters

---

## POST Requests

Data is sent in the request body.
Example:

```html
<form method="post"></form>
```

Access with:

```php
$_POST['title']
```

Purpose:

- Forms
- Logins
- Registrations
- Contact forms

---

## Check Request Method

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form
}
```

Purpose:

- Detect when a form has been submitted.

---

## Sanitize User Input

```php
$title = htmlspecialchars($_POST['title'] ?? '');
```

Purpose:

- Prevent malicious HTML or JavaScript from being rendered.
- Helps protect against XSS attacks.

---

# File Uploads

## File Input

```html
<input type="file" name="logo" />
```

Files are accessed through:

```php
$_FILES['logo']
```

Purpose:

- Image uploads
- PDFs
- Documents
- User files

---

# Useful PHP Superglobals

## $\_GET

Data from URL parameters.

```php
$_GET['location']
```

---

## $\_POST

Data submitted from forms.

```php
$_POST['title']
```

---

## $\_FILES

Uploaded files.

```php
$_FILES['logo']
```

---

## $\_SERVER

Information about the current request.

```php
$_SERVER['REQUEST_METHOD']
```

---

## $\_REQUEST

Combination of:

```php
$_GET
$_POST
$_COOKIE
```

Usually prefer using `$_GET` or `$_POST` directly.

---

# Emmet Shortcuts (VS Code)

## Create Elements Quickly

Type:

```text
h2.text-xl.font-semibold
```

Press:

```text
TAB
```

Result:

```html
<h2 class="text-xl font-semibold"></h2>
```

---

Type:

```text
.grid-item
```

Press:

```text
TAB
```

Result:

```html
<div class="grid-item"></div>
```

---

Type:

```text
span.text-xs.text-white.bg-blue-500.rounded-full.px-2.py-1.ml-2
```

Press:

```text
TAB
```

Result:

```html
<span class="text-xs text-white bg-blue-500 rounded-full px-2 py-1 ml-2"></span>
```

---

## Enable Emmet in PHP Files

VS Code:
Settings → Emmet Include Languages
Add:

```json
{
  "php": "html"
}
```

Purpose:

- Allows HTML Emmet shortcuts inside PHP files.

---

# Linux File Permissions

## Creating Directories

```php
mkdir($uploadDir, 0755, true);
```

Purpose:

- Creates a directory with secure default permissions.

---

## Understanding 0755

```text
Owner  Group  Others
  7      5      5
```

Permission values:

```text
4 = Read
2 = Write
1 = Execute
```

Calculations:

```text
7 = 4 + 2 + 1 = rwx
5 = 4 + 0 + 1 = r-x
5 = 4 + 0 + 1 = r-x
```

Result:

```text
drwxr-xr-x
```

Meaning:
Owner:

- Read
- Write
- Execute

Group:

- Read
- Execute

Others:

- Read
- Execute

---

## Common Permissions

```text
0755 -> drwxr-xr-x
0644 -> -rw-r--r--
0777 -> drwxrwxrwx
0700 -> drwx------
```

### Recommended

Directories:

```text
0755
```

Files:

```text
0644
```

---

---

# File Uploads

## Form Encoding (enctype)

When a form contains file uploads, the browser must send the data using a special encoding format.

```html
<form method="post" enctype="multipart/form-data"></form>
```

Purpose:

- Allows files to be uploaded.
- Sends both form fields and file data to the server.
- Required whenever the form contains:

```html
<input type="file" name="logo" />
```

Without:

```html
enctype="multipart/form-data"
```

PHP will receive:

```php
$_POST
```

but:

```php
$_FILES
```

will be empty.

Example:

```php
array(0) {
}
```

---

## Why is it Needed?

Normal forms use:

```text
application/x-www-form-urlencoded
```

This works for text data such as:

```text
title = Archer
description = Archer with an arrow
```

However, a file contains binary data (images, PDFs, documents, etc.) and cannot be sent as normal text.

Using:

```html
enctype="multipart/form-data"
```

tells the browser:

> "Send each form field as a separate part of the request, including the file contents."

---

## Access Uploaded Files

HTML:

```html
<input type="file" name="logo" />
```

PHP:

```php
$_FILES['logo']
```

Example:

```php
echo '<pre>';
var_dump($_FILES);
echo '</pre>';
```

Output:

```php
array(1) {
  ["logo"]=>
  array(6) {
    ["name"]=> string(10) "logo.jpg"
    ["type"]=> string(10) "image/jpeg"
    ["tmp_name"]=> string(14) "/tmp/php123"
    ["error"]=> int(0)
    ["size"]=> int(45231)
  }
}
```

---

## Useful File Properties

```php
$file = $_FILES['logo'];
```

Filename:

```php
$file['name']
```

Temporary location:

```php
$file['tmp_name']
```

File size (bytes):

```php
$file['size']
```

Error code:

```php
$file['error']
```

MIME type:

```php
$file['type']
```

---

## Easy Rule

Text only form → method="post"
File upload form → method="post" + enctype="multipart/form-data"

If your form contains:

```html
<input type="file" />
```

your form almost always needs:

```html
<form method="post" enctype="multipart/form-data"></form>
```

Otherwise:

```php
$_FILES
```

will be empty.

---

## Including Files in PHP

PHP provides four ways to include files in your project:

### `include`

Includes a file in the current script.

- If the file cannot be found, PHP **throws a warning** and **continues executing** the rest of the script.
- Use this when the file is optional.

```php
include 'header.php';
```

---

### `require`

Includes a file in the current script.

- If the file cannot be found, PHP **throws a fatal error** and **stops execution**.
- Use this when the file is essential for your application.

```php
require 'config.php';
```

---

### `include_once`

Works the same as `include`, but only includes the file **once**.

- Prevents the same file from being included multiple times.
- If the file is missing, PHP throws a warning and continues executing.

```php
include_once 'functions.php';
```

---

### `require_once`

Works the same as `require`, but only includes the file **once**.

- Prevents duplicate inclusions.
- If the file is missing, PHP throws a fatal error and stops execution.
- This is the most commonly used option for configuration files, helper functions, and autoloaders.

```php
require_once 'config.php';
```

---

## Summary

| Statement      | Missing File              | Duplicate Includes  |
| -------------- | ------------------------- | ------------------- |
| `include`      | Warning, script continues | Included every time |
| `require`      | Fatal error, script stops | Included every time |
| `include_once` | Warning, script continues | Included only once  |
| `require_once` | Fatal error, script stops | Included only once  |

---

# PHP Sessions

Sessions allow developers to store user-specific data on the server that persists between HTTP requests.

Common uses:

- Login systems
- Shopping carts
- User preferences
- Flash messages
- Multi-step forms

---

## Why Sessions Exist

HTTP is stateless.

This means that every time a page loads:

```text
Page 1 Request
↓
Server responds
↓
Connection ends

Page 2 Request
↓
Server responds
↓
Connection ends
```

The server does not automatically remember who you are.

Sessions allow PHP to remember data between requests.

---

## Start a Session

Before using sessions, you must call:

```php
session_start();
```

Usually at the top of the file:

```php
<?php

session_start();
```

Important:

- Must be called before any HTML output.
- Usually the first line in the file.

---

## Store Data in a Session

```php
$_SESSION['username'] = 'Paola';
```

Store multiple values:

```php
$_SESSION['username'] = 'Paola';
$_SESSION['role'] = 'admin';
$_SESSION['logged_in'] = true;
```

---

## Retrieve Session Data

```php
echo $_SESSION['username'];
```

Example:

```php
if (isset($_SESSION['username'])) {
    echo 'Welcome ' . $_SESSION['username'];
}
```

---

## Remove a Session Variable

```php
unset($_SESSION['username']);
```

Removes only that variable.

---

## Destroy the Entire Session

```php
session_destroy();
```

Commonly used when logging out.

Example:

```php
session_start();

session_destroy();
```

---

## Check if a Session Exists

```php
if (isset($_SESSION['username'])) {
    echo 'User logged in';
}
```

---

## Session Superglobal

Sessions use the:

```php
$_SESSION
```

superglobal.

Similar to:

```php
$_GET
$_POST
$_FILES
$_SERVER
```

but specifically for storing data between page requests.

---

## Example Login

Login page:

```php
session_start();

$_SESSION['username'] = 'Paola';
```

Dashboard page:

```php
session_start();

echo $_SESSION['username'];
```

Output:

```text
Paola
```

The value is remembered even after navigating to another page.

---

## Easy Rule

Always remember:

```php
session_start();
```

before:

```php
$_SESSION
```

## Otherwise PHP cannot access the session data.

---

---

# Environment Variables (.env)

## Why use a `.env` file?

A `.env` file stores sensitive information outside your PHP code.

Instead of writing:

```php
$username = 'Ana';
$password = 'mypassword';
```

write:

```php
$username = $_ENV['DB_USER'];
$password = $_ENV['DB_PASS'];
```

This keeps passwords secure and allows different settings for development and production.

---

## 1. Install Dotenv (only once per project)

Run in the project root:

```bash
composer require vlucas/phpdotenv
```

Composer creates:

```text
vendor/
composer.json
composer.lock
```

---

## 2. Create the `.env` file

Example:

```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=blog
DB_USER=Ana
DB_PASS=your_password
```

Place the `.env` file in the project root.

Example:

```text
basicsphp/
│
├── .env
├── vendor/
├── composer.json
├── composer.lock
│
└── pdo/
    └── index.php
```

---

## 3. Load Composer

```php
require dirname(__DIR__) . '/vendor/autoload.php';
```

This loads all Composer packages.

---

## 4. Load the `.env` file

```php
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();
```

`dirname(__DIR__)` means:

**Go up one folder from the current PHP file.**

Example:

```text
Current file:

basicsphp/pdo/index.php

dirname(__DIR__)

↓

basicsphp/
```

---

## 5. Read the variables

```php
$host = $_ENV['DB_HOST'];
$port = $_ENV['DB_PORT'];
$dbname = $_ENV['DB_NAME'];
$username = $_ENV['DB_USER'];
$password = $_ENV['DB_PASS'];
```

---

## 6. Create the PDO connection

```php
$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";

$pdo = new PDO($dsn, $username, $password);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

---

## Flow

```text
.env
    │
    ▼
Composer (phpdotenv)
    │
    ▼
vendor/autoload.php
    │
    ▼
Dotenv loads .env
    │
    ▼
$_ENV[]
    │
    ▼
PDO connects to MySQL
```

---

## Things to remember

- PHP **cannot read `.env` files by itself**.
- Composer installs **phpdotenv**.
- Composer creates the **vendor** folder.
- **autoload.php** loads all Composer packages.
- **Dotenv** reads the `.env` file.
- `$_ENV[]` contains the environment variables.
- PDO uses those variables to connect to the database.

---

# Documentation

PHP Official Documentation:

https://www.php.net/manual/en/

---

project:
https://github.com/bradtraversy/workopia-php

---
