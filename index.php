<?php 
include 'db.php'; 

$total_res = $conn->query("SELECT SUM(votes) as total FROM colors");
$total_data = $total_res->fetch_assoc();
$total_votes = $total_data['total'] > 0 ? $total_data['total'] : 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple PHP Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 50px auto; line-height: 1.6; }
        .poll-item { margin-bottom: 20px; }
        .bar-bg { background: #eee; border-radius: 13px; height: 25px; width: 100%; position: relative; }
        .bar-fill { height: 100%; border-radius: 13px; transition: width 0.5s; display: flex; align-items: center; justify-content: flex-end; color: white; font-size: 12px; padding-right: 10px; }
        .status { padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

    <h2>Poll: What's your favorite color?</h2>

    <?php if(isset($_GET['status'])): ?>
        <div class="status <?php echo ($_GET['status'] == 'success') ? 'success' : 'error'; ?>">
            <?php 
                if($_GET['status'] == 'success') echo "✔ Vote recorded!";
                if($_GET['status'] == 'already_voted') echo "✘ You've already voted.";
            ?>
        </div>
    <?php endif; ?>

    <?php
    $result = $conn->query("SELECT * FROM colors");
    while($row = $result->fetch_assoc()):
        $percent = round(($row['votes'] / $total_votes) * 100);
    ?>
        <div class="poll-item">
            <strong><?php echo $row['name']; ?></strong> (<?php echo $row['votes']; ?> votes)
            <div class="bar-bg">
                <div class="bar-fill" style="width: <?php echo $percent; ?>%; background: <?php echo $row['color_hex']; ?>;">
                    <?php echo $percent; ?>%
                </div>
            </div>
        </div>
    <?php endwhile; ?>

    <hr>

    <?php if(!isset($_COOKIE['has_voted'])): ?>
        <form action="vote.php" method="POST">
            <?php 
            $result->data_seek(0); // Reset result pointer to reuse the loop
            while($row = $result->fetch_assoc()): ?>
                <label>
                    <input type="radio" name="color_id" value="<?php echo $row['id']; ?>" required>
                    <?php echo $row['name']; ?>
                </label><br>
            <?php endwhile; ?>
            <br>
            <button type="submit" name="submit_vote" class="btn btn-info">Cast Vote</button>
        </form>
    <?php else: ?>
        <p><strong>Thanks for voting! Your choice has been saved.</strong></p>
    <?php endif; ?>

</body>
</html>