<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>File Upload Form</title>
</head>
<body>
    <form action="view.php" method="post" enctype="multipart/form-data">
        Select file to upload:
        <input type="file" name="my_file" id="fileToUpload">
        <input type="submit" value="Upload File" name="submit">
    </form>
</body>
</html>