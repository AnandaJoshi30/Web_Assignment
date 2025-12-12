<!DOCTYPE html>
<html>
<head>
    <title>Form Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Registration Successful!</h1>

<div class="card">
    <p><b>Name:</b> <?php echo $_POST["name"]; ?></p>
    <p><b>Course:</b> <?php echo $_POST["course"]; ?></p>
    <p><b>Year/Sem:</b> <?php echo $_POST["year"]; ?></p>
    <p><b>Email:</b> <?php echo $_POST["email"]; ?></p>
    <p><b>Phone:</b> <?php echo $_POST["phone"]; ?></p>
</div>

</body>
</html>
