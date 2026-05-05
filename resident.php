<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Flood Monitoring - Resident Dashboard</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Nunito', sans-serif; }
    .card-shadow { box-shadow: 0 4px 20px rgba(34, 197, 94, 0.1); }
    @keyframes pulse-soft { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }
    .pulse-indicator { animation: pulse-soft 2s ease-in-out infinite; }
  </style>
</head>
<body class="h-full bg-gradient-to-br from-blue-50 via-cyan-50 to-teal-50">
<div class="h-full w-full flex flex-col">
  <!-- Header -->
  <header class="bg-white/80 backdrop-blur-sm border-b border-blue-100 sticky top-0 z-10">
    <div class="max-w-7xl mx-auto px-4 py-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-xl flex items-center justify-center">
            <span class="text-white text-xl">R</span>
          </div>
          <div>
            <h1 class="text-xl font-bold text-gray-800">Flood Monitoring</h1>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <span id="live-dot" class="pulse-indicator w-2 h-2 bg-green-500 rounded-full"></span>
        </div>
      </div>
    </div>
  </header>

  <!-- Alert Banner -->
  <div id="alert-banner" class="hidden bg-red-100 border-b-2 border-red-400">
    <div class="max-w-7xl mx-auto px-4 py-3">
      <p id="alert-message" class="text-red-700 font-semibold text-center"></p>
    </div>
  </div>

  <!-- Main Content -->
  <div class="flex-1 overflow-y-auto">
    <div class="max-w-7xl mx-auto p-6">
      <!-- Main Layout: Left Content + Right Sidebar -->
      <div class="grid md:grid-cols-3 gap-6">

        <!-- Left Side: Main Metrics -->
        <div class="md:col-span-2">
          <!-- Top 4 Metrics -->
          <div class="grid md:grid-cols-2 gap-6 mb-6">
            <!-- Flood Height -->
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Water Level</p>
              <p class="text-4xl font-bold text-gray-800" id="flood-height">0.0</p>
              <p class="text-gray-500">centimeters</p>
            </div>

            <!-- Flood Status -->
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Status</p>
              <p class="text-3xl font-bold text-blue-600" id="flood-level">NORMAL</p>
            </div>

            <!-- Rain Intensity -->
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Rain Intensity</p>
              <p class="text-3xl font-bold text-cyan-600" id="rain-intensity">NONE</p>
            </div>

            <!-- Rise Rate -->
            <div class="bg-white rounded-2xl p-6 card-shadow">
              <p class="text-gray-500 text-sm mb-2">Rise Rate</p>
              <p class="text-3xl font-bold text-purple-600" id="rise-rate">0.0</p>
              <p class="text-xs text-gray-500">cm/min</p>
            </div>
          </div>

          <!-- Instructions -->
          <div class="bg-blue-50 rounded-2xl p-6 card-shadow border border-blue-100">
            <p class="font-semibold text-gray-800 mb-4">FLOOD ALERT LEVELS</p>
            <div class="grid md:grid-cols-2 gap-3 text-sm">
              <div class="p-3 bg-white rounded-lg border border-blue-100">
                <p class="font-bold text-blue-700">NORMAL</p>
                <p class="text-gray-600 text-xs">0-1 cm — Safe</p>
              </div>
              <div class="p-3 bg-white rounded-lg border border-blue-100">
                <p class="font-bold text-amber-700">LOW</p>
                <p class="text-gray-600 text-xs">1-33 cm — Monitor closely</p>
              </div>
              <div class="p-3 bg-white rounded-lg border border-blue-100">
                <p class="font-bold text-orange-700">MEDIUM</p>
                <p class="text-gray-600 text-xs">33-66 cm — Prepare evacuation</p>
              </div>
              <div class="p-3 bg-white rounded-lg border border-blue-100">
                <p class="font-bold text-red-700">HIGH</p>
                <p class="text-gray-600 text-xs">66+ cm — Evacuate now</p>
              </div>
              <div class="p-3 bg-white rounded-lg border border-red-200 md:col-span-2">
                <p class="font-bold text-red-700">FLASH FLOOD</p>
                <p class="text-gray-600 text-xs">Sudden rise with no rain — EVACUATE IMMEDIATELY</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Sidebar: Status Info -->
        <div class="md:col-span-1">
          <!-- Rainfall -->
          <div class="bg-white rounded-2xl p-6 card-shadow mb-4">
            <p class="text-gray-500 text-xs uppercase font-semibold mb-2">Rainfall Total</p>
            <p class="text-3xl font-bold text-gray-800" id="rainfall">0.0</p>
            <p class="text-gray-500 text-sm">mm</p>
          </div>

          <!-- System State -->
          <div class="bg-white rounded-2xl p-6 card-shadow mb-4">
            <p class="text-gray-500 text-xs uppercase font-semibold mb-2">System State</p>
            <p class="text-3xl font-bold text-gray-800" id="system-state">IDLE</p>
          </div>

          <!-- Last Update -->
          <div class="bg-white rounded-2xl p-6 card-shadow mb-4">
            <p class="text-gray-500 text-xs uppercase font-semibold mb-2">Last Update</p>
            <p class="text-lg font-mono text-gray-800" id="last-update">--:--:--</p>
          </div>

          <!-- Battery & Additional Info -->
          <div class="bg-white rounded-2xl p-6 card-shadow">
            <p class="text-gray-500 text-xs uppercase font-semibold mb-4">System Info</p>
            <div class="space-y-3 text-sm">
              <div class="flex justify-between p-2 bg-green-50 rounded">
                <span class="text-gray-700">WiFi Status</span>
                <span class="font-bold text-green-600">Active</span>
              </div>
              <div class="flex justify-between p-2 bg-purple-50 rounded">
                <span class="text-gray-700">Data Logging</span>
                <span class="font-bold text-purple-600">Running</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const POLL_MS = 2000;

function setEl(id, val) {
  const el = document.getElementById(id);
  if (el) el.textContent = val;
}

async function fetchLatest() {
  try {
    const res = await fetch('./get_latest.php?_=' + Date.now());
    const json = await res.json();
    
    if (json.error) {
      setEl('status', 'OFFLINE');
      return;
    }

    const d = json.data;
    setEl('status', 'LIVE');

    const fh = parseFloat(d.flood_height || 0);
    const level = d.flood_level || 'NORMAL';
    const bat = parseInt(d.battery_pct || 100);
    
    // Update all readings
    setEl('flood-height', fh.toFixed(1));
    setEl('flood-level', level);
    setEl('rain-intensity', d.rain_intensity || 'NONE');
    setEl('rise-rate', parseFloat(d.rise_rate || 0).toFixed(2));
    setEl('rainfall', parseFloat(d.rainfall_mm || 0).toFixed(1));
    setEl('system-state', d.system_state || 'IDLE');
    setEl('last-update', d.recorded_at || '--');
    setEl('battery-status', bat + '%');

    // Alert banner for HIGH/FLASH alerts
    const banner = document.getElementById('alert-banner');
    const alertMsg = document.getElementById('alert-message');
    if (level === 'HIGH' || level === 'FLASH') {
      banner.classList.remove('hidden');
      alertMsg.textContent = level === 'FLASH' 
        ? 'FLASH FLOOD ALERT - EVACUATE IMMEDIATELY!' 
        : 'HIGH FLOOD ALERT - EVACUATE NOW!';
    } else {
      banner.classList.add('hidden');
    }
  } catch (e) {
    setEl('status', 'OFFLINE');
  }
}

// Start polling
fetchLatest();
setInterval(fetchLatest, POLL_MS);
</script>
</body>
</html>
