<?php
require_once 'db.php';
$stmt = $pdo->query('SELECT * FROM jobs ORDER BY created_at DESC');
$jobs = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>ATS - Job Listings</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head><body>
<h1>Job Listings</h1>
<?php foreach($jobs as $job): ?>
  <div class="job-card">
    <h2><?=htmlspecialchars($job['title'])?></h2>
    <p><?=htmlspecialchars($job['description'])?></p>
    <a href="apply.php?job_id=<?=$job['id']?>">Apply</a>
  </div>
<?php endforeach; ?>
</body></html>
