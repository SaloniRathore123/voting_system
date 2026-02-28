<?php 
include 'db.php'; 

if (isset($_POST['reset_votes'])) {
    $conn->query("UPDATE colors SET votes = 0");
    setcookie("has_voted", "", time() - 3600, "/");
    header("Location: admin.php?msg=Reset Successful");
    exit();
}

if (isset($_POST['add_color'])) {
    $name = $_POST['new_name'];
    $hex = $_POST['new_hex'];
    $stmt = $conn->prepare("INSERT INTO colors (name, color_hex) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $hex);
    $stmt->execute();
    header("Location: admin.php?msg=Added Successfully");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Poll Admin</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 50px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .btn { padding: 10px; cursor: pointer; border: none; border-radius: 4px; color: white; }
        .btn-reset { background: #e74c3c; }
        .btn-add { background: #3498db; }
    </style>
</head>
<body>
    <h2>Admin Management</h2>
    <p><a href="index.php">← Back to Poll</a></p>

    <?php if(isset($_GET['msg'])) echo "<p style='color:green;'>".$_GET['msg']."</p>"; ?>

    <table>
        <tr>
            <th>Name</th>
            <th>Hex Color</th>
            <th>Votes</th>
        </tr>
        <?php
        $res = $conn->query("SELECT * FROM colors");
        while($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><span style="color:<?php echo $row['color_hex']; ?>">■</span> <?php echo $row['color_hex']; ?></td>
                <td><?php echo $row['votes']; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <br>
    
    <h3>Add New Option</h3>
    <form method="POST">
        <input type="text" name="new_name" placeholder="Color Name (e.g. Purple)" required>
        <input type="color" name="new_hex" value="#9b59b6">
        <button type="submit" name="add_color" class="btn btn-add">Add Option</button>
    </form>

    <br><hr><br>

    <h3>Danger Zone</h3>
    <form method="POST" onsubmit="return confirm('Are you sure you want to reset all votes?');">
        <button type="submit" name="reset_votes" class="btn btn-reset">Reset All Votes to Zero</button>
    </form>

</body>
</html>