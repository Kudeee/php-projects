<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/style.css">
    <title>Document</title>
</head>
<body class="delete-page">

<div class="container">
    <h2>Delete Book?</h2>
    <p>Are you sure you want to delete this book?</p>

    <div class="actions">
        <a href="index.php" class="cancel">Cancel</a>

        <form class="form" action="../../actions/borrower_actions.php" method="POST">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $_GET['borrowerId'] ?>">


            <button type="submit" name="submit" value="Delete" class="delete">Delete</button>
        </form>
    </div>
</div>

</body>
</html>