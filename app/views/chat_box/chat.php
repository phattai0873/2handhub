<?php while ($row = $messages->fetch_assoc()): ?>
    <p><b>User <?= $row['sender_id'] ?>:</b> <?= htmlspecialchars($row['content']) ?></p>
<?php endwhile; ?>