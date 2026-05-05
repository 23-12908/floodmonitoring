<!doctype html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Flood Monitoring System</title>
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
    .idle-mode { background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); }
    @keyframes blink { 50% { opacity: 0; } }
    .siren-blink { animation: blink 0.8s step-start infinite; }
    body { box-sizing: border-box; }
  </style>
</head>
<body class="h-full bg-gradient-to-br from-blue-50 via-cyan-50 to-teal-50">
<div id="app" class="h-full w-full overflow-auto">

  <!-- Header -->
  <header class="bg-white/80 backdrop-blur-sm border-b border-blue-100 sticky top-0 z-10">
    <div class="max-w-6xl mx-auto px-4 py-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-xl flex items-center justify-center">
            <span class="text-white text-xl">🌊</span>
          </div>
          <div>
            <h1 class="text-xl font-bold text-gray-800">Flood Monitoring System</h1>
            <p class="text-xs text-gray-500">BatStateU — Real-time Tracking</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <!-- Battery -->
          <span id="battery-header" class="text-sm font-semibold text-gray-600">🔋 --%</span>
          <span id="live-dot" class="pulse-indicator w-2 h-2 bg-green-500 rounded-full"></span>
          <span id="live-label" class="text-sm text-gray-600 font-medium">LIVE</span>
        </div>
      </div>
    </div>
  </header>

  <!-- Navigation Tabs -->
  <nav class="max-w-6xl mx-auto px-4 py-4">
    <div class="flex gap-2 bg-white/60 p-2 rounded-2xl">
      <button onclick="switchTab('dashboard')" id="tab-dashboard" class="tab-btn flex-1 py-3 px-4 rounded-xl font-semibold text-sm transition-all duration-300 tab-active">📊 Dashboard</button>
      <button onclick="switchTab('history')"   id="tab-history"   class="tab-btn flex-1 py-3 px-4 rounded-xl font-semibold text-sm transition-all duration-300 text-gray-600 hover:bg-blue-100">📈 History</button>
      <button onclick="switchTab('alerts')"    id="tab-alerts"    class="tab-btn flex-1 py-3 px-4 rounded-xl font-semibold text-sm transition-all duration-300 text-gray-600 hover:bg-blue-100">🚨 Alerts</button>
      <button onclick="switchTab('sensors')"   id="tab-sensors"   class="tab-btn flex-1 py-3 px-4 rounded-xl font-semibold text-sm transition-all duration-300 text-gray-600 hover:bg-blue-100">🔧 Sensors</button>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="max-w-6xl mx-auto px-4 pb-8">

    <!-- ==================== DASHBOARD TAB ==================== -->
    <section id="content-dashboard" class="tab-content fade-in">

      <!-- Top 4 metric cards -->
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

        <!-- Flood Height -->
        <div class="bg-white rounded-2xl p-6 card-shadow">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center">
              <span class="text-2xl">🌊</span>
            </div>
            <span id="flood-level-badge" class="text-xs text-blue-600 bg-blue-50 px-3 py-1 rounded-full font-medium">NORMAL</span>
          </div>
          <h3 class="text-gray-500 text-sm mb-1">Flood Height</h3>
          <div class="flex items-baseline gap-2">
            <span id="flood-height-value" class="text-3xl font-bold text-gray-800">0.0</span>
            <span class="text-gray-500">cm</span>
          </div>
          <div class="mt-4 h-2 bg-gray-100 rounded-full overflow-hidden">
            <div id="flood-height-bar" class="h-full bg-gradient-to-r from-blue-400 to-blue-500 rounded-full transition-all duration-500" style="width:0%"></div>
          </div>
          <p id="flood-height-status" class="text-xs text-gray-400 mt-2">Safe threshold: 33cm</p>
        </div>

        <!-- Rise Rate -->
        <div class="bg-white rounded-2xl p-6 card-shadow">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center">
              <span class="text-2xl">📈</span>
            </div>
            <span id="rise-trend-badge" class="text-xs bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full font-medium">STABLE</span>
          </div>
          <h3 class="text-gray-500 text-sm mb-1">Rise Rate</h3>
          <div class="flex items-baseline gap-2">
            <span id="rise-rate-value" class="text-3xl font-bold text-gray-800">0.0</span>
            <span class="text-gray-500">cm/min</span>
          </div>
          <div class="mt-4 h-2 bg-gray-100 rounded-full overflow-hidden">
            <div id="rise-rate-bar" class="h-full bg-gradient-to-r from-emerald-400 to-emerald-500 rounded-full transition-all duration-500" style="width:50%"></div>
          </div>
          <p class="text-xs text-gray-400 mt-2">Alert threshold: &gt;2.0 cm/min</p>
        </div>

        <!-- Rainfall -->
        <div class="bg-white rounded-2xl p-6 card-shadow">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-cyan-600 rounded-xl flex items-center justify-center">
              <span class="text-2xl">🌧️</span>
            </div>
            <span id="rain-intensity-badge" class="text-xs bg-cyan-50 text-cyan-600 px-3 py-1 rounded-full font-medium">NONE</span>
          </div>
          <h3 class="text-gray-500 text-sm mb-1">Total Rainfall</h3>
          <div class="flex items-baseline gap-2">
            <span id="rainfall-value" class="text-3xl font-bold text-gray-800">0.0</span>
            <span class="text-gray-500">mm</span>
          </div>
          <div class="mt-4 h-2 bg-gray-100 rounded-full overflow-hidden">
            <div id="rainfall-bar" class="h-full bg-gradient-to-r from-cyan-400 to-cyan-500 rounded-full transition-all duration-500" style="width:0%"></div>
          </div>
          <p class="text-xs text-gray-400 mt-2">Rain Rate: <span id="rain-rate-display">0.0</span> mm/h</p>
        </div>

        <!-- System Mode -->
        <div id="system-mode-card" class="rounded-2xl p-6 card-shadow bg-gradient-to-br from-green-50 to-emerald-50">
          <div class="flex items-center justify-between mb-4">
            <div id="mode-icon-wrap" class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 rounded-xl flex items-center justify-center">
              <span class="text-2xl">🎯</span>
            </div>
            <span id="system-mode-badge" class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full font-medium">IDLE</span>
          </div>
          <h3 class="text-gray-500 text-sm mb-1">System Mode</h3>
          <div class="flex items-baseline gap-2">
            <span id="system-mode-value" class="text-3xl font-bold text-gray-800">IDLE</span>
          </div>
          <p id="system-mode-status" class="text-xs text-gray-600 mt-2">No rain detected</p>
        </div>

      </div><!-- /grid -->

      <!-- Alert Status + Connectivity -->
      <div class="grid md:grid-cols-2 gap-6 mb-6">

        <!-- Alert Status -->
        <div class="bg-white rounded-2xl p-6 card-shadow">
          <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">🚨 Alert Status</h3>
          <div id="alert-status"></div>
        </div>

        <!-- Connectivity -->
        <div class="bg-white rounded-2xl p-6 card-shadow">
          <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">📶 Connectivity</h3>
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-xl">
              <span class="text-xl">📶</span>
              <div>
                <p class="font-medium text-gray-700">WiFi</p>
                <p class="text-xs text-blue-600">BatStateU ICT</p>
              </div>
            </div>
            <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-xl">
              <span class="text-xl">📡</span>
              <div>
                <p class="font-medium text-gray-700">LoRa</p>
                <p class="text-xs text-purple-600">433MHz Active</p>
              </div>
            </div>
            <div class="flex items-center gap-3 p-3 bg-orange-50 rounded-xl">
              <span id="siren-status-icon" class="text-xl">🔇</span>
              <div>
                <p class="font-medium text-gray-700">Siren</p>
                <p id="siren-status-text" class="text-xs text-orange-600">Silent</p>
              </div>
            </div>
            <div class="flex items-center gap-3 p-3 bg-emerald-50 rounded-xl">
              <span class="text-xl">📱</span>
              <div>
                <p class="font-medium text-gray-700">SMS</p>
                <p class="text-xs text-emerald-600">5 contacts ready</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Live Readings row -->
      <div class="bg-white rounded-2xl p-6 card-shadow">
        <h3 class="font-semibold text-gray-800 mb-4">📋 Live Readings</h3>
        <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-4">
          <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
            <span class="w-3 h-3 bg-green-500 rounded-full"></span>
            <div>
              <p class="text-sm font-medium text-gray-700">Ground Level</p>
              <p id="ground-level-value" class="text-xs text-green-600">-- cm</p>
            </div>
          </div>
          <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-xl">
            <span class="text-xl">💧</span>
            <div>
              <p class="text-sm font-medium text-gray-700">Soil Erosion</p>
              <p id="soil-loss-value" class="text-xs text-blue-600">0.000 in</p>
            </div>
          </div>
          <div class="flex items-center gap-3 p-3 bg-cyan-50 rounded-xl">
            <span class="text-xl">📏</span>
            <div>
              <p class="text-sm font-medium text-gray-700">Distance</p>
              <p id="distance-value" class="text-xs text-cyan-600">-- cm</p>
            </div>
          </div>
          <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-xl">
            <span class="text-xl">🔋</span>
            <div>
              <p class="text-sm font-medium text-gray-700">Battery</p>
              <p id="battery-value" class="text-xs text-purple-600">--%</p>
            </div>
          </div>
          <div class="flex items-center gap-3 p-3 bg-orange-50 rounded-xl">
            <span class="text-xl">🕐</span>
            <div>
              <p class="text-sm font-medium text-gray-700">Last Update</p>
              <p id="last-update" class="text-xs text-orange-600">--</p>
            </div>
          </div>
          <div class="flex items-center gap-3 p-3 bg-red-50 rounded-xl">
            <span class="text-xl">🧠</span>
            <div>
              <p class="text-sm font-medium text-gray-700">Server Time</p>
              <p id="server-time" class="text-xs text-red-600">--</p>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /dashboard -->

    <!-- ==================== HISTORY TAB ==================== -->
    <section id="content-history" class="tab-content hidden fade-in">

      <!-- SVG Chart — built from real DB data -->
      <div class="bg-white rounded-2xl p-6 card-shadow mb-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="font-semibold text-gray-800">📊 Flood Height Trend (last 20 readings)</h3>
          <span id="chart-last-updated" class="text-xs text-gray-400">--</span>
        </div>
        <div class="relative h-64 bg-gray-50 rounded-xl p-4">
          <svg id="flood-chart" viewBox="0 0 420 200" class="w-full h-full">
            <!-- static grid -->
            <line x1="55" y1="20"  x2="410" y2="20"  stroke="#f0f0f0" stroke-width="1"/>
            <line x1="55" y1="70"  x2="410" y2="70"  stroke="#f0f0f0" stroke-width="1"/>
            <line x1="55" y1="120" x2="410" y2="120" stroke="#f0f0f0" stroke-width="1"/>
            <line x1="55" y1="170" x2="410" y2="170" stroke="#e5e5e5" stroke-width="1"/>
            <!-- danger zone fill -->
            <rect x="55" y="20" width="355" height="50" fill="#fee2e2" opacity="0.4"/>
            <!-- labels -->
            <text x="50" y="24"  text-anchor="end" font-size="10" fill="#9ca3af">110cm</text>
            <text x="50" y="74"  text-anchor="end" font-size="10" fill="#9ca3af">66cm</text>
            <text x="50" y="124" text-anchor="end" font-size="10" fill="#9ca3af">33cm</text>
            <text x="50" y="174" text-anchor="end" font-size="10" fill="#9ca3af">0cm</text>
            <!-- dynamic polyline injected by JS -->
            <polyline id="chart-line" points="" fill="none" stroke="#0284c7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            <g id="chart-dots"></g>
          </svg>
          <p id="chart-no-data" class="absolute inset-0 flex items-center justify-center text-gray-400 text-sm hidden">No data yet</p>
        </div>
      </div>

      <!-- History table -->
      <div class="bg-white rounded-2xl p-6 card-shadow">
        <h3 class="font-semibold text-gray-800 mb-4">📋 Recent Readings</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-gray-100">
                <th class="text-left py-3 px-4 font-semibold text-gray-600">Time</th>
                <th class="text-left py-3 px-4 font-semibold text-gray-600">Flood</th>
                <th class="text-left py-3 px-4 font-semibold text-gray-600">Rise Rate</th>
                <th class="text-left py-3 px-4 font-semibold text-gray-600">Rain</th>
                <th class="text-left py-3 px-4 font-semibold text-gray-600">Intensity</th>
                <th class="text-left py-3 px-4 font-semibold text-gray-600">Level</th>
                <th class="text-left py-3 px-4 font-semibold text-gray-600">State</th>
              </tr>
            </thead>
            <tbody id="history-table-body">
              <tr><td colspan="7" class="py-6 text-center text-gray-400">Loading…</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ==================== ALERTS TAB ==================== -->
    <section id="content-alerts" class="tab-content hidden fade-in">
      <div class="bg-white rounded-2xl p-6 card-shadow mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">🚨 Recent Alerts</h3>
        <div id="alert-list" class="space-y-3 max-h-[500px] overflow-y-auto">
          <p class="text-gray-400 text-sm italic">Loading…</p>
        </div>
      </div>
    </section>

    <!-- ==================== SENSORS TAB ==================== -->
    <section id="content-sensors" class="tab-content hidden fade-in">
      <div class="grid md:grid-cols-2 gap-6">

        <!-- Sensor Status -->
        <div class="bg-white rounded-2xl p-6 card-shadow">
          <h3 class="font-semibold text-gray-800 mb-4">📡 Sensor Status</h3>
          <div class="grid md:grid-cols-2 gap-4">
            <div class="p-4 border border-gray-200 rounded-xl">
              <div class="flex items-center gap-3 mb-3">
                <span class="text-2xl">📡</span>
                <div>
                  <p class="font-medium text-gray-700">Ultrasonic</p>
                  <p class="text-xs text-gray-500">JSN-SR04T</p>
                </div>
              </div>
              <div class="space-y-2 text-sm text-gray-600">
                <div class="flex justify-between"><span>Status:</span><span class="font-medium text-green-600">✓ Active</span></div>
                <div class="flex justify-between"><span>Distance:</span><span id="raw-distance" class="font-medium">-- cm</span></div>
                <div class="flex justify-between"><span>Ground:</span><span id="sensor-ground" class="font-medium">-- cm</span></div>
              </div>
            </div>
            <div class="p-4 border border-gray-200 rounded-xl">
              <div class="flex items-center gap-3 mb-3">
                <span class="text-2xl">🌧️</span>
                <div>
                  <p class="font-medium text-gray-700">Tipping Bucket</p>
                  <p class="text-xs text-gray-500">0.70mm/tip</p>
                </div>
              </div>
              <div class="space-y-2 text-sm text-gray-600">
                <div class="flex justify-between"><span>Status:</span><span class="font-medium text-green-600">✓ Active</span></div>
                <div class="flex justify-between"><span>Total:</span><span id="tip-rainfall" class="font-medium">0.0 mm</span></div>
                <div class="flex justify-between"><span>Rate:</span><span id="tip-rate" class="font-medium">0.0 mm/h</span></div>
              </div>
            </div>
          </div>

          <!-- Battery bar -->
          <div class="mt-4 p-4 border border-gray-200 rounded-xl">
            <div class="flex justify-between items-center mb-2">
              <span class="text-sm font-medium text-gray-700">🔋 Battery Level</span>
              <span id="battery-sensor-pct" class="text-sm font-bold text-gray-800">--%</span>
            </div>
            <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
              <div id="battery-bar" class="h-full bg-green-500 rounded-full transition-all duration-500" style="width:100%"></div>
            </div>
          </div>
        </div>

        <!-- Controls -->
        <div class="bg-white rounded-2xl p-6 card-shadow">
          <h3 class="font-semibold text-gray-800 mb-4">🔧 Info &amp; Controls</h3>
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-600 mb-2">Siren Status</label>
              <div id="siren-control-display" class="p-3 bg-gray-50 rounded-xl text-sm text-gray-600 font-medium text-center">
                🔇 Silent
              </div>
            </div>
            <div class="p-4 bg-blue-50 rounded-xl text-sm text-blue-700 space-y-1">
              <p class="font-semibold mb-2">📌 System Info</p>
              <div class="flex justify-between"><span>Flood Levels:</span><span class="font-medium">LOW / MEDIUM / HIGH / FLASH</span></div>
              <div class="flex justify-between"><span>SMS Contacts:</span><span class="font-medium">5 numbers</span></div>
              <div class="flex justify-between"><span>Maintenance:</span><span class="font-medium">1 number</span></div>
              <div class="flex justify-between"><span>LoRa Freq:</span><span class="font-medium">433MHz</span></div>
              <div class="flex justify-between"><span>Poll Rate:</span><span class="font-medium">2 seconds</span></div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-600 mb-2">Soil Erosion (post-flood)</label>
              <div class="p-3 bg-amber-50 rounded-xl text-amber-700 font-bold text-center text-lg">
                <span id="soil-sensor-value">0.000</span> inches
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>
</div><!-- /app -->

<script>
// ========================================================
//  REAL-TIME DASHBOARD — polls get_latest.php every 2s
//  and get_history.php every 10s. NO location.reload().
// ========================================================

const POLL_LATEST  = 2000;
const POLL_HISTORY = 10000;

// Level badge styles
const levelStyle = {
  NORMAL: 'text-xs text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full font-medium',
  LOW:    'text-xs text-amber-600 bg-amber-50 px-3 py-1 rounded-full font-medium',
  MEDIUM: 'text-xs text-orange-600 bg-orange-50 px-3 py-1 rounded-full font-medium',
  HIGH:   'text-xs text-red-600 bg-red-50 px-3 py-1 rounded-full font-medium',
  FLASH:  'text-xs text-purple-700 bg-purple-100 px-3 py-1 rounded-full font-medium',
};

const trendStyle = {
  RISING:  'text-xs bg-red-50 text-red-600 px-3 py-1 rounded-full font-medium',
  FALLING: 'text-xs bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full font-medium',
  STABLE:  'text-xs bg-gray-100 text-gray-600 px-3 py-1 rounded-full font-medium',
};

function setEl(id, text) {
  const el = document.getElementById(id);
  if (el) el.textContent = text;
}

// ---- LATEST DATA POLL ----
async function fetchLatest() {
  try {
    const res  = await fetch('get_latest.php?_=' + Date.now());
    const json = await res.json();
    if (json.error) { setOffline(json.error); return; }
    setOnline();
    applyData(json.data);
    applyAlerts(json.alerts || []);
  } catch (e) {
    setOffline('No connection');
  }
}

function applyData(d) {
  if (!d) return;

  const fh     = parseFloat(d.flood_height  || 0);
  const rr     = parseFloat(d.rise_rate     || 0);
  const rain   = parseFloat(d.rainfall_mm   || 0);
  const rrate  = parseFloat(d.rain_rate     || 0);
  const ground = parseFloat(d.ground_level  || 0);
  const dist   = parseFloat(d.distance_cm   || 0);
  const soil   = parseFloat(d.soil_erosion  || 0);
  const bat    = parseInt  (d.battery_pct   || 100);
  const level  = d.flood_level   || 'NORMAL';
  const intens = d.rain_intensity || 'NONE';
  const state  = d.system_state  || 'IDLE';
  const siren  = parseInt(d.siren_active || 0);
  const ts     = d.recorded_at   || '--';

  // -- Flood height --
  setEl('flood-height-value', fh.toFixed(1));
  document.getElementById('flood-height-bar').style.width =
    Math.min((fh / 110) * 100, 100) + '%';

  // -- Flood level badge --
  const badge = document.getElementById('flood-level-badge');
  badge.textContent = level;
  badge.className   = levelStyle[level] || levelStyle.NORMAL;

  // -- Status text --
  const statusMap = {
    NORMAL: 'Safe threshold: 33cm',
    LOW:    '⚠ Low flood — monitor closely',
    MEDIUM: '⚠ Medium — prepare evacuation',
    HIGH:   '🚨 HIGH — Evacuate now!',
    FLASH:  '⚡ FLASH FLOOD — no rain detected!',
  };
  setEl('flood-height-status', statusMap[level] || '');

  // -- Rise rate --
  setEl('rise-rate-value', rr.toFixed(2));
  document.getElementById('rise-rate-bar').style.width =
    Math.min(Math.abs(rr / 10) * 100, 100) + '%';
  const trend = rr > 0.1 ? 'RISING' : rr < -0.1 ? 'FALLING' : 'STABLE';
  const trendBadge = document.getElementById('rise-trend-badge');
  trendBadge.textContent = trend;
  trendBadge.className   = trendStyle[trend] || trendStyle.STABLE;

  // -- Rainfall --
  setEl('rainfall-value', rain.toFixed(1));
  document.getElementById('rainfall-bar').style.width =
    Math.min((rain / 100) * 100, 100) + '%';
  setEl('rain-rate-display', rrate.toFixed(1));
  const intBadge = document.getElementById('rain-intensity-badge');
  intBadge.textContent = intens;

  // -- System mode --
  const modeCard = document.getElementById('system-mode-card');
  const modeVal  = document.getElementById('system-mode-value');
  const modeBadge = document.getElementById('system-mode-badge');
  const modeStatus = document.getElementById('system-mode-status');
  const modeIcon = document.getElementById('mode-icon-wrap');

  if (state === 'IDLE') {
    modeCard.className  = 'rounded-2xl p-6 card-shadow idle-mode';
    modeVal.textContent = 'IDLE';
    modeBadge.textContent = 'IDLE MODE';
    modeBadge.className   = 'text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full font-medium';
    modeStatus.textContent = 'No rain or water detected';
    modeIcon.className  = 'w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 rounded-xl flex items-center justify-center';
  } else {
    const activeColor = level === 'FLASH' ? 'from-purple-500 to-purple-700'
                      : level === 'HIGH'  ? 'from-red-500 to-red-700'
                      : level === 'MEDIUM'? 'from-orange-400 to-orange-600'
                      : 'from-blue-400 to-blue-600';
    modeCard.className  = 'rounded-2xl p-6 card-shadow bg-gradient-to-br from-blue-50 to-cyan-50';
    modeVal.textContent = 'ACTIVE';
    modeBadge.textContent = 'ACTIVE';
    modeBadge.className   = 'text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-medium';
    modeStatus.textContent = level + ' — ' + intens + ' rain';
    modeIcon.className  = `w-12 h-12 bg-gradient-to-br ${activeColor} rounded-xl flex items-center justify-center`;
  }

  // -- Alert status panel --
  updateAlertPanel(fh, rr, level, siren, state);

  // -- Siren --
  const sirenIcon = document.getElementById('siren-status-icon');
  const sirenText = document.getElementById('siren-status-text');
  const sirenCtrl = document.getElementById('siren-control-display');
  if (siren) {
    sirenIcon.textContent = '🚨';
    sirenText.textContent = 'ACTIVE';
    sirenText.className   = 'text-xs text-red-600 font-bold siren-blink';
    sirenCtrl.innerHTML   = '<span class="text-red-600 font-bold siren-blink">🚨 SIREN ACTIVE</span>';
  } else {
    sirenIcon.textContent = '🔇';
    sirenText.textContent = 'Silent';
    sirenText.className   = 'text-xs text-orange-600';
    sirenCtrl.innerHTML   = '🔇 Silent';
  }

  // -- Live readings row --
  setEl('ground-level-value', ground.toFixed(1) + ' cm');
  setEl('soil-loss-value',    soil.toFixed(3) + ' in');
  setEl('distance-value',     dist.toFixed(1) + ' cm');
  setEl('battery-value',      bat + '%');
  setEl('last-update',        new Date().toLocaleTimeString());
  setEl('server-time',        ts.split(' ')[1] || ts);

  // -- Battery header --
  setEl('battery-header', '🔋 ' + bat + '%');

  // -- Sensors tab --
  setEl('raw-distance',     dist.toFixed(1) + ' cm');
  setEl('sensor-ground',    ground.toFixed(1) + ' cm');
  setEl('tip-rainfall',     rain.toFixed(1) + ' mm');
  setEl('tip-rate',         rrate.toFixed(1) + ' mm/h');
  setEl('battery-sensor-pct', bat + '%');
  setEl('soil-sensor-value',  soil.toFixed(3));

  const batBar = document.getElementById('battery-bar');
  batBar.style.width = bat + '%';
  batBar.className = 'h-full rounded-full transition-all duration-500 ' +
    (bat > 50 ? 'bg-green-500' : bat > 20 ? 'bg-yellow-400' : 'bg-red-500');
}

function updateAlertPanel(fh, rr, level, siren, state) {
  const container = document.getElementById('alert-status');
  if (state === 'IDLE') {
    container.innerHTML = `
      <div class="p-4 bg-green-50 rounded-xl border-l-4 border-green-500">
        <p class="font-medium text-green-900">✓ IDLE MODE</p>
        <p class="text-sm text-green-700 mt-1">No rain or water detected — all systems normal</p>
      </div>`;
    return;
  }

  const items = [];
  if (level === 'FLASH')        items.push({ cls:'purple', msg:'⚡ FLASH FLOOD — no rain! Evacuate immediately!' });
  else if (level === 'HIGH')    items.push({ cls:'red',    msg:'🚨 HIGH FLOOD: ' + fh.toFixed(1) + 'cm — EVACUATE NOW!' });
  else if (level === 'MEDIUM')  items.push({ cls:'orange', msg:'⚠️ MEDIUM FLOOD: ' + fh.toFixed(1) + 'cm — Prepare for evacuation' });
  else if (level === 'LOW')     items.push({ cls:'yellow', msg:'🌊 LOW FLOOD: ' + fh.toFixed(1) + 'cm — Stay alert' });
  if (rr > 2)                   items.push({ cls:'red',    msg:'📈 FAST RISE: ' + rr.toFixed(1) + ' cm/min — Danger!' });
  if (siren)                    items.push({ cls:'red',    msg:'🚨 SIREN IS ACTIVE' });

  const colMap = {
    red:    'bg-red-50 border-red-500 text-red-900',
    orange: 'bg-orange-50 border-orange-500 text-orange-900',
    yellow: 'bg-yellow-50 border-yellow-500 text-yellow-900',
    purple: 'bg-purple-50 border-purple-500 text-purple-900',
  };

  if (items.length === 0) {
    container.innerHTML = `
      <div class="p-4 bg-green-50 rounded-xl border-l-4 border-green-500">
        <p class="font-medium text-green-900">✓ Active — within safe limits</p>
        <p class="text-sm text-green-700 mt-1">System monitoring normally</p>
      </div>`;
  } else {
    container.innerHTML = items.map(a => `
      <div class="p-4 rounded-xl border-l-4 animate-pulse ${colMap[a.cls] || colMap.red}">
        <p class="font-medium">${a.msg}</p>
      </div>`).join('');
  }
}

function applyAlerts(alerts) {
  const list = document.getElementById('alert-list');
  if (!alerts || alerts.length === 0) {
    list.innerHTML = '<p class="text-gray-400 text-sm italic">No alerts recorded yet.</p>';
    return;
  }
  list.innerHTML = alerts.map(a => `
    <div class="p-4 bg-red-50 rounded-xl border-l-4 border-red-500">
      <p class="font-medium text-red-900">${a.message}</p>
      <p class="text-xs text-gray-500 mt-1">${a.created_at}</p>
    </div>`).join('');
}

// ---- HISTORY POLL ----
async function fetchHistory() {
  try {
    const res  = await fetch('get_history.php?limit=20&_=' + Date.now());
    const json = await res.json();
    if (!json.history) return;
    renderChart(json.history);
    renderHistoryTable(json.history);
    setEl('chart-last-updated', 'Updated: ' + new Date().toLocaleTimeString());
  } catch(e) {}
}

// Chart: maps flood_height to Y within SVG (0cm=170, 110cm=20)
function heightToY(h) {
  return 170 - Math.min(parseFloat(h) / 110, 1) * 150;
}

function renderChart(rows) {
  if (!rows || rows.length === 0) {
    document.getElementById('chart-no-data').classList.remove('hidden');
    return;
  }
  document.getElementById('chart-no-data').classList.add('hidden');

  const count = rows.length;
  const step  = 355 / Math.max(count - 1, 1);
  const x0    = 55;

  const points = rows.map((r, i) => {
    const x = x0 + i * step;
    const y = heightToY(r.flood_height || 0);
    return `${x.toFixed(1)},${y.toFixed(1)}`;
  }).join(' ');

  document.getElementById('chart-line').setAttribute('points', points);

  // Dots
  const dotsG = document.getElementById('chart-dots');
  dotsG.innerHTML = rows.map((r, i) => {
    const x = x0 + i * step;
    const y = heightToY(r.flood_height || 0);
    const h = parseFloat(r.flood_height || 0);
    const fill = h > 66 ? '#ef4444' : h > 33 ? '#f97316' : h > 1 ? '#eab308' : '#0284c7';
    return `<circle cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="3.5" fill="${fill}" />`;
  }).join('');
}

function renderHistoryTable(rows) {
  const tbody = document.getElementById('history-table-body');
  if (!rows || rows.length === 0) {
    tbody.innerHTML = '<tr><td colspan="7" class="py-6 text-center text-gray-400">No data yet</td></tr>';
    return;
  }

  const levelColors = {
    NORMAL:'bg-emerald-100 text-emerald-700',
    LOW:   'bg-yellow-100 text-yellow-700',
    MEDIUM:'bg-orange-100 text-orange-700',
    HIGH:  'bg-red-100 text-red-700',
    FLASH: 'bg-purple-100 text-purple-700',
  };

  tbody.innerHTML = [...rows].reverse().map(r => {
    const lc = levelColors[r.flood_level] || levelColors.NORMAL;
    const time = r.recorded_at ? r.recorded_at.split(' ')[1] : '--';
    return `
      <tr class="border-b border-gray-50 hover:bg-emerald-50/50">
        <td class="py-3 px-4 text-gray-700">${time}</td>
        <td class="py-3 px-4 font-medium">${parseFloat(r.flood_height||0).toFixed(1)} cm</td>
        <td class="py-3 px-4">${parseFloat(r.rise_rate||0).toFixed(2)} cm/m</td>
        <td class="py-3 px-4">${parseFloat(r.rainfall_mm||0).toFixed(1)} mm</td>
        <td class="py-3 px-4">${r.rain_intensity || 'NONE'}</td>
        <td class="py-3 px-4"><span class="px-2 py-1 rounded-full text-xs font-medium ${lc}">${r.flood_level||'NORMAL'}</span></td>
        <td class="py-3 px-4"><span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs">${r.system_state||'IDLE'}</span></td>
      </tr>`;
  }).join('');
}

// ---- CONNECTIVITY ----
function setOnline() {
  document.getElementById('live-dot').className   = 'pulse-indicator w-2 h-2 bg-green-500 rounded-full';
  setEl('live-label', 'LIVE');
}
function setOffline(msg) {
  document.getElementById('live-dot').className   = 'w-2 h-2 bg-red-500 rounded-full';
  setEl('live-label', msg || 'OFFLINE');
}

// ---- TAB SWITCHING ----
function switchTab(name) {
  document.querySelectorAll('.tab-content').forEach(s => s.classList.add('hidden'));
  document.querySelectorAll('.tab-btn').forEach(b => {
    b.classList.remove('tab-active');
    b.classList.add('text-gray-600');
  });
  document.getElementById('content-' + name).classList.remove('hidden');
  const btn = document.getElementById('tab-' + name);
  btn.classList.add('tab-active');
  btn.classList.remove('text-gray-600');

  // Immediately fetch history when switching to that tab
  if (name === 'history') fetchHistory();
}

// ---- TOAST ----
function showToast(message, type) {
  const toast = document.createElement('div');
  toast.className = `fixed bottom-4 right-4 px-6 py-4 rounded-2xl shadow-2xl z-50 font-semibold text-white ${
    type === 'error' ? 'bg-red-500' : type === 'warning' ? 'bg-orange-500' : 'bg-emerald-500'}`;
  toast.textContent = message;
  document.body.appendChild(toast);
  setTimeout(() => { toast.style.opacity=0; setTimeout(() => toast.remove(), 400); }, 3000);
}

// ---- START ----
fetchLatest();
fetchHistory();
setInterval(fetchLatest,  POLL_LATEST);
setInterval(fetchHistory, POLL_HISTORY);
</script>
</body>
</html>
