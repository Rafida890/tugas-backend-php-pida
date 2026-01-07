<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas Backend PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Form Pesan</h2>

<form action="process.php" method="POST">
    <label>Nama:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Pesan:</label><br>
    <textarea name="message" required></textarea><br><br>

    <button type="submit">Kirim</button>
</form>

<script src="script.js"></script>
</body>
</html>
