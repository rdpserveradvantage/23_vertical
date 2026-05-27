<?php include ('./header.php');


$qComp = pg_query($conn, "SELECT DISTINCT customer FROM sites");
$qPanel = pg_query($conn, "SELECT DISTINCT panel_make FROM sites");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf‑8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Alert</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

  <style>
    body {
      background-color: #f4f6f9;
      padding-top: 40px;
    }
    .form-section {
      background-color: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .loader {
      display: none;
      border: 8px solid #f3f3f3;
      border-top: 8px solid #3498db;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      animation: spin 1s linear infinite;
      margin: 0 auto;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    .results-section {
      margin-top: 30px;
    }
  </style>
</head>

<body>
<div class="container">
  <h2 class="text-center mb-4 text-primary">🔍 View Alert</h2>

  <div class="form-section">
    <form id="formf" class="row g-3">
      <div class="col-md-3">
        <label for="viewalert" class="form-label">View Alert</label>
        <select id="viewalert" class="form-select">
          <option value="1">All Alerts</option>
        </select>
      </div>

      <div class="col-md-3">
        <label for="panelid" class="form-label">Panel ID</label>
        <input type="text" id="panelid" class="form-control">
      </div>

      <div class="col-md-3">
        <label for="ATMID" class="form-label">ATM ID</label>
        <input type="text" id="ATMID" class="form-control">
      </div>

      <div class="col-md-3">
        <label for="DVRIP" class="form-label">DVR IP</label>
        <input type="text" id="DVRIP" class="form-control">
      </div>

      <div class="col-md-3">
        <label for="compy" class="form-label">Company</label>
        <select id="compy" class="form-select">
          <option value="">-- Select Company --</option>
          <?php while ($c = pg_fetch_assoc($qComp)): ?>
            <option><?php echo htmlspecialchars($c['customer'] ? $c['customer'] : ''); ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col-md-3">
        <label for="panelmak" class="form-label">Panel Make</label>
        <select id="panelmak" class="form-select">
          <option value="">-- Select Panel --</option>
          <?php while ($p = pg_fetch_assoc($qPanel)): ?>
            <option><?php echo htmlspecialchars($p['panel_make'] ? $p['panel_make'] : ''); ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col-md-3">
        <label for="fromdate" class="form-label">From Date</label>
        <input type="date" id="fromdate" class="form-control">
      </div>

      <div class="col-md-3">
        <label for="todate" class="form-label">To Date</label>
        <input type="date" id="todate" class="form-control">
      </div>

      <div class="col-md-2">
        <label for="offset" class="form-label">Offset</label>
        <input type="text" id="offset" class="form-control" value="0">
      </div>

      <div class="col-md-2">
        <label for="limit" class="form-label">Limit</label>
        <input type="text" id="limit" class="form-control" value="50">
      </div>

      <div class="col-md-4 d-flex align-items-end">
        <button type="button" class="btn btn-primary w-100" onclick="fetchData()">Search</button>
      </div>

      <div class="col-md-2 d-flex align-items-end">
        <button type="button" class="btn btn-success w-100" onclick="tableToExcel('show', 'Alerts')">Export to Excel</button>
      </div>

      <div class="col-md-2 d-flex align-items-end">
        <button type="button" class="btn btn-secondary w-100" onclick="window.print()">🖨️ Print</button>
      </div>
    </form>
  </div>

  <div class="text-center mt-4">
    <div id="loadingmessage" class="loader"></div>
  </div>

  <div class="results-section">
    <div id="show"></div>
  </div>
</div>

<script>
function fetchData() {
  const data = {
    panelid: $('#panelid').val(),
    ATMID: $('#ATMID').val(),
    DVRIP: $('#DVRIP').val(),
    from: $('#fromdate').val(),
    to: $('#todate').val(),
    Page: '',
    perpg: 30,
    compy: $('#compy').val(),
    viewalert: $('#viewalert').val(),
    panelmak: $('#panelmak').val(),
    offset: $('#offset').val(),
    limit: $('#limit').val()
  };

  $('#loadingmessage').show();
  $('#show').html('');

  $.post('vmalert_process.php', data, function (response) {
    $('#loadingmessage').hide();
    $('#show').html(response);
  });
}

var tableToExcel = (function () {
  var uri = 'data:application/vnd.ms-excel;base64,',
      template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" ... ><table>{table}</table></body></html>',
      base64 = s => window.btoa(unescape(encodeURIComponent(s))),
      format = (s, c) => s.replace(/{(\w+)}/g, (m, p) => c[p]);

  return function (table, name) {
    if (!table.nodeType) table = document.getElementById(table);
    var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML };
    window.location.href = uri + base64(format(template, ctx));
  }
})();
</script>
</body>
</html>
