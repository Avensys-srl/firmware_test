<?php
require __DIR__ . '/lib/report_storage.php';

$forms = load_forms_config();
if (!$forms) {
    http_response_code(500);
    echo 'Nessun modulo configurato.';
    exit;
}

$selectedForm = isset($_GET['form']) ? (string)$_GET['form'] : first_array_key($forms);
if (!isset($forms[$selectedForm])) {
    $selectedForm = first_array_key($forms);
}
$form = $forms[$selectedForm];
$reports = list_reports($form['storage_dir']);
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Firmware Test Reports</title>
  <style>
    :root {
      --text: #111;
      --muted: #555;
      --line: #cfcfcf;
      --bg-soft: #f7f7f7;
      --accent: #0f4d8a;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Arial, sans-serif;
      color: var(--text);
      background: #fff;
      line-height: 1.4;
    }
    .page { width: min(1000px, 95%); margin: 24px auto 40px; }
    h1 { margin: 0 0 14px; font-size: 28px; }
    .subtitle { margin-bottom: 20px; color: var(--muted); }
    .toolbar {
      display: flex;
      gap: 10px;
      align-items: center;
      flex-wrap: wrap;
      padding: 12px;
      border: 1px solid var(--line);
      margin-bottom: 18px;
      background: var(--bg-soft);
    }
    select, button, a.button {
      border: 1px solid #666;
      background: #fff;
      color: #111;
      padding: 8px 12px;
      border-radius: 4px;
      font-size: 14px;
      text-decoration: none;
      display: inline-block;
    }
    button:hover, a.button:hover { background: #eef3f8; }
    .button.primary {
      background: var(--accent);
      color: #fff;
      border-color: var(--accent);
    }
    .button.primary:hover { background: #0c3d6d; }
    table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
      font-size: 14px;
    }
    th, td {
      border: 1px solid var(--line);
      padding: 8px;
      text-align: left;
      vertical-align: top;
      word-break: break-word;
    }
    th { background: var(--bg-soft); }
    .empty {
      border: 1px dashed var(--line);
      padding: 16px;
      color: var(--muted);
      background: #fafafa;
    }
  </style>
</head>
<body>
  <div class="page">
    <h1>Firmware Test Reports</h1>
    <div class="subtitle">Seleziona modulo, apri un report esistente o avvia una nuova compilazione.</div>

    <div class="toolbar">
      <form method="get" action="index.php" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <label for="form">Modulo:</label>
        <select name="form" id="form" onchange="this.form.submit()">
          <?php foreach ($forms as $key => $entry): ?>
            <option value="<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $key === $selectedForm ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($entry['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
      <a class="button primary" href="report.php?form=<?php echo urlencode($selectedForm); ?>">Nuovo report</a>
    </div>

    <h2>Report salvati: <?php echo htmlspecialchars($form['name'], ENT_QUOTES, 'UTF-8'); ?></h2>

    <?php if (!$reports): ?>
      <div class="empty">Nessun report salvato in cartella per questo modulo.</div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th style="width:34%;">ID report</th>
            <th style="width:33%;">Ultimo aggiornamento</th>
            <th style="width:33%;">Azione</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($reports as $report): ?>
            <tr>
              <td><?php echo htmlspecialchars($report['id'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($report['updated_at'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td>
                <a class="button" href="report.php?form=<?php echo urlencode($selectedForm); ?>&id=<?php echo urlencode($report['id']); ?>">Apri</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</body>
</html>