<?php
session_start();
$admin_password = "flood2025";

if (isset($_GET['logout'])) {
  session_destroy();
  header('Location: admin.php');
  exit;
}

if ($_POST['password'] ?? null) {
  if ($_POST['password'] === $admin_password) {
    $_SESSION['admin'] = true;
  } else {
    $error = "Wrong password";
  }
}

if (!($_SESSION['admin'] ?? false)) {
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Nunito', sans-serif; }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-cyan-50 to-teal-50 h-screen flex items-center justify-center">
  <div class="bg-white rounded-2xl p-8 shadow-xl max-w-md w-full">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Admin Dashboard</h1>
    <p class="text-gray-500 text-sm mb-6">Enter password to access</p>
    
    <?php if ($error ?? false): ?>
      <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>
    
    <form method="POST">
      <input type="password" name="password" placeholder="Password" class="w-full px-4 py-3 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500" required autofocus>
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">Login</button>
    </form>
  </div>
</body>
</html>
<?php exit; } ?>
<!doctype html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Nunito', sans-serif; }
    .tab-active { background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%); color: white; }
    .card-shadow { box-shadow: 0 4px 20px rgba(34, 197, 94, 0.1); }
    @keyframes pulse-soft { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }
    .pulse-indicator { animation: pulse-soft 2s ease-in-out infinite; }
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .fade-in { animation: fade-in 0.4s ease-out; }
    body { box-sizing: border-box; }
  </style>
</head>
<body class="h-full bg-gradient-to-br from-blue-50 via-cyan-50 to-teal-50">
<div id="app" class="h-full w-full flex flex-col">

  <!-- Header -->
  <header class="bg-white/80 backdrop-blur-sm border-b border-blue-100 sticky top-0 z-10">
    <div class="max-w-7xl mx-auto px-4 py-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-xl flex items-center justify-center">
          </div>
          <div>
            <h1 class="text-xl font-bold text-gray-800">Flood Monitoring</h1>
            <p class="text-xs text-gray-500">Full System Access</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <span id="live-dot" class="pulse-indicator w-2 h-2 bg-green-500 rounded-full"></span>
          <span id="live-label" class="text-sm text-gray-600 font-medium">LIVE</span>
          <a href="admin.php?logout=1" class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">Logout</a>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content: Sidebar + Content -->
  <div class="flex flex-1 overflow-hidden">
    
    <!-- LEFT SIDEBAR: Navigation -->
    <aside class="w-48 bg-white border-r border-blue-100 overflow-y-auto">
      <nav class="p-4 space-y-2">
        <button onclick="switchTab('dashboard')" id="tab-dashboard" class="tab-btn w-full py-3 px-4 rounded-xl font-semibold text-sm transition-all duration-300 tab-active text-left">Dashboard</button>
        <button onclick="switchTab('history')"   id="tab-history"   class="tab-btn w-full py-3 px-4 rounded-xl font-semibold text-sm transition-all duration-300 text-gray-600 hover:bg-blue-100 text-left">History</button>
        <button onclick="switchTab('alerts')"    id="tab-alerts"    class="tab-btn w-full py-3 px-4 rounded-xl font-semibold text-sm transition-all duration-300 text-gray-600 hover:bg-blue-100 text-left">Alerts</button>
        <button onclick="switchTab('sensors')"   id="tab-sensors"   class="tab-btn w-full py-3 px-4 rounded-xl font-semibold text-sm transition-all duration-300 text-gray-600 hover:bg-blue-100 text-left">Sensors</button>
      </nav>
    </aside>

    <!-- RIGHT CONTENT: Main Area -->
    <main class="flex-1 overflow-y-auto">
      <div class="max-w-6xl mx-auto p-6">

        <!-- DASHBOARD TAB -->
        <section id="content-dashboard" class="tab-content fade-in">

          <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Flood Height</p>
              <p class="text-3xl font-bold text-gray-800" id="admin-flood-height">0.0</p>
              <p class="text-xs text-gray-500">cm</p>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Flood Status</p>
              <p class="text-3xl font-bold text-blue-600" id="admin-flood-level">NORMAL</p>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Rain Intensity</p>
              <p class="text-3xl font-bold text-cyan-600" id="admin-rain-intensity">NONE</p>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">System State</p>
              <p class="text-3xl font-bold text-purple-600" id="admin-system-state">IDLE</p>
            </div>
          </div>

          <div class="grid md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Rise Rate</p>
              <p class="text-2xl font-bold text-gray-800" id="admin-rise-rate">0.0</p>
              <p class="text-xs text-gray-500">cm/min</p>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Rainfall Total</p>
              <p class="text-2xl font-bold text-gray-800" id="admin-rainfall">0.0</p>
              <p class="text-xs text-gray-500">mm</p>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Last Update</p>
              <p class="text-lg font-mono text-gray-800" id="admin-last-update">--</p>
            </div>
          </div>

          <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-600 font-semibold mb-4">Live Sensors</p>
              <div class="space-y-4">
                <div>
                  <p class="text-xs text-gray-500 mb-1">Ground Level</p>
                  <p class="text-2xl font-bold text-gray-800" id="admin-ground">-- cm</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500 mb-1">Soil Erosion</p>
                  <p class="text-2xl font-bold text-blue-600" id="admin-soil">0.000 in</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500 mb-1">Distance (Raw)</p>
                  <p class="text-2xl font-bold text-cyan-600" id="admin-distance">-- cm</p>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-600 font-semibold mb-4">Connectivity</p>
              <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                  <span class="text-sm font-medium text-gray-700">WiFi</span>
                  <span class="text-xs text-blue-600 font-bold">Active</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                  <span class="text-sm font-medium text-gray-700">LoRa 433MHz</span>
                  <span class="text-xs text-purple-600 font-bold">Ready</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                  <span class="text-sm font-medium text-gray-700">SMS Alerts</span>
                  <span class="text-xs text-green-600 font-bold">5 contacts</span>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-600 font-semibold mb-4">System Status</p>
              <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-amber-50 rounded-lg">
                  <span class="text-sm font-medium text-gray-700">Poll Rate</span>
                  <span class="text-xs text-amber-600 font-bold">2 sec</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                  <span class="text-sm font-medium text-gray-700">Siren Control</span>
                  <span class="text-xs text-orange-600 font-bold">Armed</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-indigo-50 rounded-lg">
                  <span class="text-sm font-medium text-gray-700">Data Logging</span>
                  <span class="text-xs text-indigo-600 font-bold">Running</span>
                </div>
              </div>
            </div>
          </div>

        </section>

        <!-- HISTORY TAB -->
        <section id="content-history" class="tab-content hidden fade-in">
          <div class="bg-white rounded-2xl p-6 card-shadow mb-6">
            <p class="font-semibold text-gray-800 mb-4">Recent Readings</p>
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="border-b border-gray-100">
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Time</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Height (cm)</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Rate (cm/min)</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Level</th>
                  </tr>
                </thead>
                <tbody id="history-table-body">
                  <tr><td colspan="4" class="py-6 text-center text-gray-400">Loading...</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- ALERTS TAB -->
        <section id="content-alerts" class="tab-content hidden fade-in">
          <div class="bg-red-50 rounded-2xl p-6 card-shadow">
            <p class="font-semibold text-red-700 mb-4">Alert System Status</p>
            <div class="grid md:grid-cols-2 gap-4">
              <div class="p-4 border border-red-200 rounded-lg">
                <p class="text-sm font-medium text-gray-700 mb-2">SMS Alerts</p>
                <p class="text-xs text-gray-600">5 Residents</p>
              </div>
              <div class="p-4 border border-red-200 rounded-lg">
                <p class="text-sm font-medium text-gray-700 mb-2">Siren Control</p>
                <p class="text-xs text-gray-600">LoRa active=</p>
              </div>
            </div>
          </div>
        </section>

        <!-- SENSORS TAB -->
        <section id="content-sensors" class="tab-content hidden fade-in">
          <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="font-semibold text-gray-800 mb-4">Sensor Readings</p>
              <div class="space-y-3 text-sm">
                <div><span class="text-gray-600">Ultrasonic:</span> <span class="font-bold" id="sensor-distance">-- cm</span></div>
                <div><span class="text-gray-600">Tipping Bucket:</span> <span class="font-bold" id="sensor-rainfall">0.0 mm</span></div>
              </div>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="font-semibold text-gray-800 mb-4">Soil Erosion Calc</p>
              <div class="text-center p-4 bg-amber-50 rounded-lg">
                <p class="text-3xl font-bold text-amber-700" id="sensor-erosion">0.000</p>
                <p class="text-xs text-amber-600 mt-1">inches (post-flood)</p>
              </div>
            </div>
          </div>
        </section>

      </div>
    </main>

  </div>

</div>

<script>
const POLL_MS = 2000;

function switchTab(tab) {
  document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
  document.getElementById('content-' + tab).classList.remove('hidden');
  document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('tab-active', 'text-white'));
  document.getElementById('tab-' + tab).classList.add('tab-active', 'text-white');
}

function setEl(id, val) {
  const el = document.getElementById(id);
  if (el) el.textContent = val;
}

async function fetchLatest() {
  try {
    const res = await fetch('./get_latest.php?_=' + Date.now());
    const json = await res.json();
    if (json.error) { setEl('live-label', 'OFFLINE'); return; }
    
    setEl('live-label', 'LIVE');
    const d = json.data;
    
    const fh = parseFloat(d.flood_height || 0);
    const rr = parseFloat(d.rise_rate || 0);
    const rain = parseFloat(d.rainfall_mm || 0);
    const soil = parseFloat(d.soil_erosion || 0);
    const dist = parseFloat(d.distance_cm || 0);
    const ground = parseFloat(d.ground_level || 0);
    const bat = parseInt(d.battery_pct || 100);
    
    setEl('admin-flood-height', fh.toFixed(1));
    setEl('admin-flood-level', d.flood_level || 'NORMAL');
    setEl('admin-rain-intensity', d.rain_intensity || 'NONE');
    setEl('admin-system-state', d.system_state || 'IDLE');
    setEl('admin-rise-rate', rr.toFixed(2));
    setEl('admin-rainfall', rain.toFixed(1));
    setEl('admin-last-update', d.recorded_at || '--');
    setEl('admin-ground', ground.toFixed(1) + ' cm');
    setEl('admin-soil', soil.toFixed(3) + ' in');
    setEl('admin-distance', dist.toFixed(1) + ' cm');
    setEl('battery-header', 'Battery: ' + bat + '%');
    setEl('sensor-battery', bat + '%');
    setEl('sensor-distance', dist.toFixed(1) + ' cm');
    setEl('sensor-rainfall', rain.toFixed(1) + ' mm');
    setEl('sensor-erosion', soil.toFixed(3));
  } catch (e) {
    setEl('live-label', 'OFFLINE');
  }
}

async function fetchHistory() {
  try {
    const res = await fetch('./get_history.php?_=' + Date.now());
    const json = await res.json();
    if (json.error) return;
    
    const tbody = document.getElementById('history-table-body');
    const rows = json.data.map(row => `
      <tr class="border-b border-gray-100">
        <td class="py-3 px-4 text-gray-700">${row.recorded_at || '--'}</td>
        <td class="py-3 px-4 font-medium">${parseFloat(row.flood_height || 0).toFixed(1)}</td>
        <td class="py-3 px-4">${parseFloat(row.rise_rate || 0).toFixed(2)}</td>
        <td class="py-3 px-4"><span class="px-2 py-1 rounded text-xs font-medium" style="background:${row.flood_level === 'NORMAL' ? '#e0f2fe' : row.flood_level === 'LOW' ? '#fef3c7' : '#fee2e2'}; color:${row.flood_level === 'NORMAL' ? '#0369a1' : row.flood_level === 'LOW' ? '#b45309' : '#991b1b'}">${row.flood_level}</span></td>
      </tr>
    `).join('');
    tbody.innerHTML = rows || '<tr><td colspan="4" class="py-6 text-center text-gray-400">No data</td></tr>';
  } catch (e) {}
}

fetchLatest();
fetchHistory();
setInterval(fetchLatest, POLL_MS);
setInterval(fetchHistory, 10000);
</script>
</body>
</html>
