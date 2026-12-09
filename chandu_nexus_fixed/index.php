<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    $result = $conn->query('SELECT id, item_name, created_at FROM items ORDER BY id DESC');
    $items = $result->fetch_all(MYSQLI_ASSOC);
    $total = count($items);
    $latestId = $total > 0 ? (int)$items[0]['id'] : null;

    // Build a complete 7-day series, including days with zero new items.
    $daily = [];
    for ($i = 6; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-$i days"));
        $daily[$day] = 0;
    }
    $chartResult = $conn->query(
        "SELECT DATE(created_at) AS day, COUNT(*) AS total
         FROM items
         WHERE created_at >= CURDATE() - INTERVAL 6 DAY
         GROUP BY DATE(created_at)"
    );
    while ($row = $chartResult->fetch_assoc()) {
        if (isset($daily[$row['day']])) {
            $daily[$row['day']] = (int)$row['total'];
        }
    }
    $chartLabels = array_map(static fn($day) => date('M j', strtotime($day)), array_keys($daily));
    $chartValues = array_values($daily);
} catch (mysqli_sql_exception $e) {
    error_log('Chandu Nexus dashboard: ' . $e->getMessage());
    http_response_code(500);
    exit('Could not load inventory. Check that database.sql has been imported and the items table exists.');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chandu Nexus | Smart Inventory</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <div class="brand-mark">CN</div>
    <div class="brand-name">CHANDU <span>NEXUS</span></div>
    <p class="side-caption">SMART INVENTORY SYSTEM</p>
    <div class="nav-label">WORKSPACE</div>
    <a class="nav-link active" href="index.php">▦ &nbsp; Dashboard</a>
    <a class="nav-link" href="#collection">＋ &nbsp; Add items</a>
    <a class="nav-link" href="#inventory">▤ &nbsp; Inventory</a>
    <div class="sidebar-bottom"><span class="live-dot"></span> SYSTEM ONLINE</div>
  </aside>

  <main class="main-content">
    <header class="topbar">
      <div><div class="eyebrow">CONTROL CENTER / OVERVIEW</div><h1>Dashboard <span class="accent">.</span></h1></div>
      <div class="profile-chip"><span class="avatar">C</span><span>Chandu Admin</span></div>
    </header>

    <section class="welcome-panel">
      <div>
        <div class="eyebrow">YOUR INVENTORY, UPGRADED</div>
        <h2>Build your collection.<br><span class="gradient-text">Stay in control.</span></h2>
        <p>Add items manually or use the Python collector to send a batch through the PHP API.</p>
        <a class="btn btn-glow" href="#collection">＋ Add new items</a>
      </div>
      <div class="orb-wrap"><div class="orb">CN</div><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div></div>
    </section>

    <section class="stats-grid">
      <article class="stat-card"><div class="stat-top">TOTAL ITEMS <span>▦</span></div><div class="stat-number"><?= $total ?></div><div class="stat-foot">Saved in your database</div></article>
      <article class="stat-card"><div class="stat-top">LATEST ENTRY <span>✦</span></div><div class="stat-number"><?= $latestId !== null ? '#' . $latestId : '—' ?></div><div class="stat-foot">Most recently added item</div></article>
      <article class="stat-card"><div class="stat-top">DATA ENGINE <span>⌘</span></div><div class="stat-number">LIVE</div><div class="stat-foot"><span class="live-dot"></span> PHP + MySQL connected</div></article>
    </section>

    <section class="content-grid">
      <article class="panel" id="collection">
        <div class="panel-heading"><div><div class="eyebrow">QUICK ACTION</div><h3>Add to collection</h3></div><span class="panel-icon">＋</span></div>
        <form id="itemForm">
          <label class="form-label" for="itemInput">ITEM NAME</label>
          <div class="input-row"><input class="form-control nexus-input" id="itemInput" name="item_name" maxlength="120" placeholder="e.g. Mechanical Keyboard" autocomplete="off" required><button class="btn btn-glow" id="addButton" type="submit">Add</button></div>
          <div class="form-hint">Enter an item name (maximum 120 characters).</div>
          <div id="formMessage" class="message" role="status" aria-live="polite"></div>
        </form>
        <div class="divider-line"></div>
        <div class="mini-title">PYTHON → API → PHP → MYSQL</div>
        <p class="form-hint mb-0">Run <code>python/collect_items.py</code> to send a batch of items.</p>
      </article>

      <article class="panel chart-panel">
        <div class="panel-heading"><div><div class="eyebrow">ACTIVITY</div><h3>Collection pulse</h3></div><span class="chart-tag">LAST 7 DAYS</span></div>
        <canvas id="itemsChart" height="155"></canvas>
        <div class="form-hint">Daily items added, based on saved timestamps.</div>
      </article>
    </section>

    <section class="panel inventory-panel" id="inventory">
      <div class="panel-heading inventory-heading"><div><div class="eyebrow">DATABASE RECORDS</div><h3>Your inventory</h3></div><span class="count-pill"><?= $total ?> RECORDS</span></div>
      <div class="table-responsive">
        <table class="table nexus-table align-middle mb-0">
          <thead><tr><th>ID</th><th>ITEM NAME</th><th>DATE ADDED</th><th class="text-end">ACTION</th></tr></thead>
          <tbody id="inventoryBody">
          <?php if (!$items): ?>
            <tr id="emptyRow"><td colspan="4" class="empty-state">No items yet. Add your first item above.</td></tr>
          <?php else: foreach ($items as $item): ?>
            <tr data-id="<?= (int)$item['id'] ?>">
              <td class="id-cell">#<?= (int)$item['id'] ?></td>
              <td class="item-cell"><?= e($item['item_name']) ?></td>
              <td class="date-cell"><?= e(date('M j, Y · H:i', strtotime($item['created_at']))) ?></td>
              <td class="text-end"><button class="delete-btn" data-delete="<?= (int)$item['id'] ?>" type="button">Delete</button></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </section>
    <footer>CHANDU NEXUS <span>·</span> BUILT WITH PYTHON, PHP & JAVASCRIPT</footer>
  </main>
</div>
<script>
window.NEXUS_CHART = {
  labels: <?= json_encode($chartLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
  values: <?= json_encode($chartValues, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>
};
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
