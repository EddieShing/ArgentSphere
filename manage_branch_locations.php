<?php
/* =====================================================================
   FILE: manage_branch_locations.php
   [ADMIN ONLY / HEAD OFFICE ONLY]
   PURPOSE: Manages branch map pins and designates dedicated Branch Hubs
            used as drop-off and pickup points for Branch-to-Branch tickets.
===================================================================== */

require_once "includes/auth.php";
require_once "db.php";
require_once "includes/csrf.php";
require_once "includes/ticket_workflow.php";
require_admin();

$error = "";
$success = "";
$hubColumnsReady = ticket_table_column_exists($conn, 'hub_branch')
    && (function () use ($conn) {
        $result = $conn->query("SHOW COLUMNS FROM branch_locations LIKE 'is_delivery_hub'");
        return $result && $result->num_rows > 0;
    })();

$branchResult = $conn->query("SELECT DISTINCT branch FROM users WHERE branch <> 'Head Office'");
$branches = ["Head Office" => true];
while ($row = $branchResult->fetch_assoc()) {
    $branches[normalize_branch($row["branch"])] = true;
}
$branchNames = array_keys($branches);
sort($branchNames);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_is_valid($_POST["csrf_token"] ?? null)) {
        $error = "Your session token expired. Refresh the page and try again.";
    } else {
        $branch = normalize_branch($_POST["branch"] ?? "");
        $lat = $_POST["lat"] ?? "";
        $lng = $_POST["lng"] ?? "";
        $isHub = !empty($_POST['is_delivery_hub']) && strcasecmp($branch, 'Head Office') !== 0 ? 1 : 0;
        $hubNotes = trim((string)($_POST['hub_notes'] ?? ''));
        if (strlen($hubNotes) > 255) {
            $hubNotes = substr($hubNotes, 0, 255);
        }

        if ($branch === "" || $lat === "" || $lng === "" || !is_numeric($lat) || !is_numeric($lng)) {
            $error = "Pick a branch and click a location on the map first.";
        } elseif (!$hubColumnsReady && $isHub) {
            $error = "The branch-hub database fields are unavailable. Open System Debugger and repair the database schema before designating a Branch Hub.";
        } else {
            if ($hubColumnsReady) {
                $stmt = $conn->prepare(
                    "INSERT INTO branch_locations (branch, lat, lng, is_delivery_hub, hub_notes)
                     VALUES (?, ?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE lat = VALUES(lat), lng = VALUES(lng),
                         is_delivery_hub = VALUES(is_delivery_hub), hub_notes = VALUES(hub_notes)"
                );
                $stmt->bind_param("sddis", $branch, $lat, $lng, $isHub, $hubNotes);
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO branch_locations (branch, lat, lng)
                     VALUES (?, ?, ?)
                     ON DUPLICATE KEY UPDATE lat = VALUES(lat), lng = VALUES(lng)"
                );
                $stmt->bind_param("sdd", $branch, $lat, $lng);
            }

            if ($stmt->execute()) {
                $success = "Saved location for $branch." . ($isHub ? " It is now a dedicated Branch Hub." : "");
            } else {
                $error = "Error saving location: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

$pinsSql = $hubColumnsReady
    ? "SELECT branch, lat, lng, is_delivery_hub, hub_notes FROM branch_locations ORDER BY is_delivery_hub DESC, branch ASC"
    : "SELECT branch, lat, lng, 0 AS is_delivery_hub, '' AS hub_notes FROM branch_locations ORDER BY branch ASC";
$pinsResult = $conn->query($pinsSql);
$pins = [];
$hubCount = 0;
while ($row = $pinsResult->fetch_assoc()) {
    $row['is_delivery_hub'] = (int)($row['is_delivery_hub'] ?? 0);
    if ($row['is_delivery_hub'] === 1) $hubCount++;
    $pins[] = $row;
}

$pageTitle = "Manage Branch Locations";
require_once "includes/header.php";
?>

<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-geo-alt-fill"></i></div><div><h1 class="page-title">Branch Locations &amp; Hubs</h1><div class="page-subtitle">Pin branch coordinates and select the dedicated drop-off and pickup hubs used by Branch-to-Branch deliveries.</div></div></div>
  <div class="page-hero-actions d-flex flex-wrap gap-2"><span class="page-stat-chip"><i class="bi bi-pin-map"></i> <?= count($pins) ?> pinned</span><span class="page-stat-chip"><i class="bi bi-building"></i> <?= $hubCount ?> delivery hub<?= $hubCount === 1 ? '' : 's' ?></span></div>
</div>

<?php if (!$hubColumnsReady): ?>
  <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Dedicated Branch Hub fields are unavailable. Open <strong>System Debugger</strong> and repair the database schema.</div>
<?php endif; ?>
<?php if ($error !== ""): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success !== ""): ?><div class="alert alert-success py-2"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<div class="card p-3 location-map-card mb-3">
  <div class="results-card-header p-0 pb-3 mb-2"><div><h5>Location Map</h5><p>Click the map to set the selected branch position. Hub markers are highlighted.</p></div><span class="pill-soft"><i class="bi bi-arrows-fullscreen"></i> Wide interactive map</span></div>
  <div id="pinMap" style="height:620px; border-radius:1rem; width:100%;"></div>
</div>

<div class="row g-3">
  <div class="col-lg-5 col-xl-4">
    <div class="card p-4 form-aside-card h-100">
      <div class="d-flex align-items-center gap-3 mb-2"><div class="account-card-icon" style="--account-accent:#2563eb;--account-soft:#eff6ff"><i class="bi bi-geo-alt"></i></div><div><h5 class="mb-0">Configure a Branch</h5><div class="small text-muted">Set its map pin and Branch Hub role</div></div></div>
      <p class="text-muted small">A dedicated Branch Hub receives dropped items from sending branches and releases each item only to the assigned receiving branch staff.</p>

      <form method="POST" id="pinForm">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
        <div class="mb-3">
          <label class="form-label">Branch</label>
          <select name="branch" id="branchSelect" class="form-select" required>
            <option value="">-- Select branch --</option>
            <?php foreach ($branchNames as $b): ?><option value="<?= htmlspecialchars($b) ?>"><?= htmlspecialchars($b) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="row g-3">
          <div class="col-md-6 col-lg-12"><label class="form-label small">Latitude</label><input type="text" name="lat" id="latInput" class="form-control form-control-sm" readonly required></div>
          <div class="col-md-6 col-lg-12"><label class="form-label small">Longitude</label><input type="text" name="lng" id="lngInput" class="form-control form-control-sm" readonly required></div>
        </div>
        <div class="form-text my-3"><i class="bi bi-cursor"></i> Click anywhere on the map above to set the pin.</div>

        <div class="border rounded p-3 mb-3 bg-light-subtle">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" role="switch" id="hubSwitch" name="is_delivery_hub" value="1" <?= $hubColumnsReady ? '' : 'disabled' ?>>
            <label class="form-check-label fw-semibold" for="hubSwitch">Dedicated Branch Hub</label>
          </div>
          <div class="small text-muted mb-2">Enable this only for a branch authorized to accept drop-offs and release deliveries to other branches.</div>
          <label class="form-label small" for="hubNotes">Hub Instructions / Landmark</label>
          <textarea class="form-control form-control-sm" name="hub_notes" id="hubNotes" rows="2" maxlength="255" placeholder="Example: Claim items at the stock room; present branch ID."></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-circle"></i> Save Branch Configuration</button>
      </form>
    </div>
  </div>

  <div class="col-lg-7 col-xl-8">
    <div class="card p-3 location-list h-100">
      <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2"><h6 class="mb-0">Pinned Branches</h6><span class="pill-soft"><i class="bi bi-building"></i> <?= $hubCount ?> active hub<?= $hubCount === 1 ? '' : 's' ?></span></div>
      <?php if (empty($pins)): ?>
        <p class="text-muted small mb-0">No branches pinned yet.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Branch</th><th>Role</th><th>Coordinates</th><th>Hub Instructions</th></tr></thead>
            <tbody>
              <?php foreach ($pins as $p): ?>
                <tr>
                  <td class="fw-semibold"><?= htmlspecialchars($p['branch']) ?></td>
                  <td><?php if ((int)$p['is_delivery_hub'] === 1): ?><span class="badge bg-primary-subtle text-primary-emphasis border"><i class="bi bi-building"></i> Delivery Hub</span><?php else: ?><span class="text-muted small">Standard branch</span><?php endif; ?></td>
                  <td class="text-muted small"><?= round((float)$p['lat'], 6) ?>, <?= round((float)$p['lng'], 6) ?></td>
                  <td class="small"><?= trim((string)$p['hub_notes']) !== '' ? htmlspecialchars($p['hub_notes']) : '<span class="text-muted">—</span>' ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
(function() {
  var existingPins = <?= json_encode($pins, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  var mapElement = document.getElementById('pinMap');
  if (!mapElement) return;
  if (!window.L || typeof window.L.map !== 'function') {
    mapElement.innerHTML = '<div class="alert alert-warning m-3 mb-0"><i class="bi bi-wifi-off"></i> Map controls could not be loaded. Existing branch coordinates remain unchanged; retry after checking the connection.</div>';
    mapElement.setAttribute('role', 'status');
    console.error('ArgentSphere: Leaflet map library could not be loaded.');
    return;
  }
  var map = window.L.map('pinMap').setView([14.5995, 120.9842], 11);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);

  function escapePopup(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
  }

  function markerIcon(isHub) {
    var color = isHub ? '#7c3aed' : '#0d6efd';
    var size = isHub ? 18 : 14;
    return L.divIcon({ className: '', html: '<div style="background:' + color + ';width:' + size + 'px;height:' + size + 'px;border-radius:50%;border:3px solid #fff;box-shadow:0 0 8px rgba(0,0,0,.35)"></div>', iconSize: [size,size] });
  }

  existingPins.forEach(function(p) {
    var hub = Number(p.is_delivery_hub) === 1;
    var popup = '<strong>' + escapePopup(p.branch) + '</strong>' + (hub ? '<br>Dedicated Branch Hub' : '') + (p.hub_notes ? '<br><small>' + escapePopup(p.hub_notes) + '</small>' : '');
    L.marker([parseFloat(p.lat), parseFloat(p.lng)], { icon: markerIcon(hub) }).addTo(map).bindPopup(popup);
  });

  var branchSelect = document.getElementById('branchSelect');
  var hubSwitch = document.getElementById('hubSwitch');
  var hubNotes = document.getElementById('hubNotes');
  var activeMarker = null;

  branchSelect.addEventListener('change', function () {
    var selected = existingPins.find(function (pin) { return String(pin.branch).toLowerCase() === branchSelect.value.toLowerCase(); });
    if (selected) {
      document.getElementById('latInput').value = Number(selected.lat).toFixed(7);
      document.getElementById('lngInput').value = Number(selected.lng).toFixed(7);
      if (hubSwitch) hubSwitch.checked = Number(selected.is_delivery_hub) === 1;
      if (hubNotes) hubNotes.value = selected.hub_notes || '';
      map.setView([parseFloat(selected.lat), parseFloat(selected.lng)], 15);
    } else {
      document.getElementById('latInput').value = '';
      document.getElementById('lngInput').value = '';
      if (hubSwitch) hubSwitch.checked = false;
      if (hubNotes) hubNotes.value = '';
    }
    if (hubSwitch) {
      var isHeadOffice = branchSelect.value.toLowerCase() === 'head office';
      hubSwitch.disabled = <?= $hubColumnsReady ? 'false' : 'true' ?> || isHeadOffice;
      if (isHeadOffice) hubSwitch.checked = false;
    }
  });

  map.on('click', function(e) {
    var branch = branchSelect.value;
    if (!branch) { alert('Choose a branch first, then click the map.'); return; }
    document.getElementById('latInput').value = e.latlng.lat.toFixed(7);
    document.getElementById('lngInput').value = e.latlng.lng.toFixed(7);
    if (activeMarker) map.removeLayer(activeMarker);
    activeMarker = L.marker(e.latlng, { icon: markerIcon(hubSwitch && hubSwitch.checked) }).addTo(map).bindPopup(escapePopup(branch) + ' (unsaved)').openPopup();
  });
})();
</script>

<?php require_once "includes/footer.php"; ?>
