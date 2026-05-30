<!DOCTYPE html>
<html class="light" lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>NEXUS Retail BI | Macro Analytics</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; color: #161c27; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    .sidebar-scroll::-webkit-scrollbar { width: 4px; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }
    .chart-container { position: relative; width: 100%; height: 220px; }
  </style>
</head>
<body class="flex h-screen overflow-hidden antialiased">

  <aside class="fixed left-0 top-0 h-full w-[280px] bg-[#0284c7] flex flex-col py-8 z-50 shadow-md">
    <div class="px-8 mb-10">
      <h1 class="text-2xl font-bold text-white leading-tight">NEXUS <br><span class="text-[#fcc01d]">Retail BI</span></h1>
    </div>
    
    <nav class="flex-1 overflow-y-auto sidebar-scroll">
      <p class="px-8 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3">Analytics & Monitoring</p>
      <a href="/dashboard" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">dashboard</span><span class="font-semibold text-sm">Global Overview</span></a>
      <a href="/macro" class="flex items-center gap-4 px-8 py-3 bg-[#004b8d] text-white border-l-4 border-[#fcc01d] transition-all"><span class="material-symbols-outlined text-xl">public</span><span class="font-semibold text-sm">Macro Analytics</span></a>

      <p class="px-8 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3 mt-8">Data Management</p>
      <a href="/stores" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">store</span><span class="font-semibold text-sm">Store Management</span></a>
      <a href="/users" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">group</span><span class="font-semibold text-sm">User Management</span></a>
      <a href="/campaign" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">campaign</span><span class="font-semibold text-sm">Campaign Control</span></a>
    </nav>

    <div class="mt-auto px-8 pt-6 border-t border-white/10">
      <button onclick="logout()" class="flex items-center justify-center gap-2 w-full bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-800 transition-colors font-semibold text-sm shadow-sm">
        <span class="material-symbols-outlined text-[18px]">logout</span><span>Sign Out</span>
      </button>
    </div>
  </aside>

  <main class="flex-1 ml-[280px] h-full overflow-y-auto flex flex-col bg-[#F8FAFC]">
    
    <div class="p-8 max-w-[1400px] mx-auto w-full space-y-6 pt-10">
      
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-8">
        <div>
          <h2 class="text-3xl font-bold text-gray-900 mb-1">Demographics & Macroeconomics</h2>
          <p class="text-sm text-gray-500">Advanced store scale performance vs. economic indicators.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <span class="text-xs text-gray-400 font-bold uppercase">From</span>
          <input type="date" id="filter-start" value="2012-01-01" class="bg-white border border-gray-200 text-sm font-semibold text-gray-700 rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-blue-500 shadow-sm">
          
          <span class="text-xs text-gray-400 font-bold uppercase ml-2">To</span>
          <input type="date" id="filter-end" value="2012-10-31" class="bg-white border border-gray-200 text-sm font-semibold text-gray-700 rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-blue-500 shadow-sm">
          
          <button id="btn-apply-filter" class="bg-[#0284c7] text-white px-3 py-1.5 rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition ml-2">Apply</button>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
          <h3 class="text-xs text-gray-500 uppercase font-bold mb-4 tracking-wider">Sales vs Fuel Price</h3>
          <div class="chart-container"><canvas id="chartFuel"></canvas></div>
          <div class="mt-4 flex justify-between items-center text-xs">
            <span class="flex items-center gap-2 text-gray-600"><span class="w-3 h-1 bg-[#0284c7]"></span>Gross Sales</span>
            <span class="flex items-center gap-2 text-gray-600"><span class="w-3 h-1 border-t-2 border-dashed border-[#fcc01d]"></span>Fuel Price</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
          <h3 class="text-xs text-gray-500 uppercase font-bold mb-4 tracking-wider">Sales vs CPI Correlation</h3>
          <div class="chart-container"><canvas id="chartCPI"></canvas></div>
          <div class="mt-4 flex justify-between items-center text-xs">
            <span class="flex items-center gap-2 text-gray-600"><span class="w-3 h-1 bg-[#0284c7]"></span>Gross Sales</span>
            <span class="flex items-center gap-2 text-gray-600"><span class="w-3 h-1 border-t-2 border-dashed border-[#137333]"></span>CPI Index</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
          <h3 class="text-xs text-gray-500 uppercase font-bold mb-4 tracking-wider">Sales vs Unemployment</h3>
          <div class="chart-container"><canvas id="chartUnemp"></canvas></div>
          <div class="mt-4 flex justify-between items-center text-xs">
            <span class="flex items-center gap-2 text-gray-600"><span class="w-3 h-1 bg-[#0284c7]"></span>Gross Sales</span>
            <span class="flex items-center gap-2 text-gray-600"><span class="w-3 h-1 border-t-2 border-dashed border-red-500"></span>Unemployment</span>
          </div>
        </div>
      </div>

      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8">
        <h3 class="text-[18px] font-bold text-gray-900 mb-4">Store Type Macro Resilience</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="text-[11px] uppercase text-gray-500 font-bold tracking-wider border-b border-gray-200 bg-gray-50">
                <th class="py-3 px-4">Store Classification</th>
                <th class="py-3 px-4 text-right">Revenue Generated</th>
                <th class="py-3 px-4 text-right">Transactions</th>
                <th class="py-3 px-4 text-center">Fuel Price Resil.</th>
                <th class="py-3 px-4 text-center">Emp. Delta Impact</th>
              </tr>
            </thead>
            <tbody id="store-comparison-table" class="divide-y divide-gray-100 text-sm">
              <tr><td colspan="5" class="py-6 text-center text-gray-400">Loading data...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-200">
          <h3 class="text-[18px] font-bold text-gray-900 mb-4">Regional Demographic Saturation (Indonesia Focus)</h3>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                  <th class="py-3 px-4 font-bold uppercase text-gray-500 text-[11px] tracking-wider">Region</th>
                  <th class="py-3 px-4 font-bold uppercase text-gray-500 text-[11px] tracking-wider">Population Center</th>
                  <th class="py-3 px-4 font-bold uppercase text-gray-500 text-[11px] tracking-wider">Dominant Type</th>
                  <th class="py-3 px-4 font-bold uppercase text-gray-500 text-[11px] tracking-wider text-right">Performance</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100 text-sm">
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="py-4 px-4 font-bold text-gray-900">Jawa & Bali</td>
                  <td class="py-4 px-4 text-gray-600">Metropolitan Hub</td>
                  <td class="py-4 px-4 text-gray-600">Type C (Neighborhood)</td>
                  <td class="py-4 px-4 text-right text-[#0284c7] font-bold">Excellent</td>
                </tr>
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="py-4 px-4 font-bold text-gray-900">Kalimantan</td>
                  <td class="py-4 px-4 text-gray-600">Developing Hub (IKN)</td>
                  <td class="py-4 px-4 text-gray-600">Type A (Supercenter)</td>
                  <td class="py-4 px-4 text-right text-[#137333] font-bold">Optimal Growth</td>
                </tr>
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="py-4 px-4 font-bold text-gray-900">Sumatera</td>
                  <td class="py-4 px-4 text-gray-600">Industrial & Urban</td>
                  <td class="py-4 px-4 text-gray-600">Type A (Supercenter)</td>
                  <td class="py-4 px-4 text-right text-[#0284c7] font-bold">Targeted</td>
                </tr>
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="py-4 px-4 font-bold text-gray-900">Sulawesi Raya</td>
                  <td class="py-4 px-4 text-gray-600">Developing Rural</td>
                  <td class="py-4 px-4 text-gray-600">Type B (Discount)</td>
                  <td class="py-4 px-4 text-right text-red-500 font-bold">At Risk</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="lg:col-span-1">
          <div class="bg-[#004b8d] p-6 rounded-xl shadow-lg relative overflow-hidden h-full flex flex-col justify-center">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 blur-2xl"></div>
            <h4 class="text-white text-xs font-bold uppercase mb-4 opacity-80 tracking-wider">Strategic Outlook (DSS)</h4>
            
            <div class="flex items-center gap-2 mb-2">
              <span id="dss-icon" class="material-symbols-outlined text-white text-2xl">autorenew</span>
              <span id="dss-status" class="text-white font-bold text-sm uppercase tracking-wide">Analyzing Data...</span>
            </div>
            
            <p id="dss-desc" class="text-white text-lg font-bold leading-snug">Sistem pakar sedang menghitung korelasi ekonomi...</p>
            
            <div class="mt-6 flex items-start gap-3 bg-black/20 p-4 rounded-lg border border-white/10">
              <span class="material-symbols-outlined text-white/50">ads_click</span>
              <span id="dss-action" class="text-white/90 text-sm leading-relaxed">Menyiapkan rekomendasi strategis...</span>
            </div>
          </div>
        </div>
        </div>

    </div>
  </main>

  <script>
    let chartFuel, chartCPI, chartUnemp;

    function formatCurrency(val) {
        if (val >= 1000000) return '$' + (val / 1000000).toFixed(1) + 'M';
        if (val >= 1000) return '$' + (val / 1000).toFixed(1) + 'K';
        return '$' + val;
    }

    function initChart(ctxId, labelMacro, colorMacro) {
        const ctx = document.getElementById(ctxId).getContext('2d');
        return new Chart(ctx, {
            type: 'line',
            data: { labels: [], datasets: [] },
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                    ySales: { type: 'linear', display: false, position: 'left' },
                    yMacro: { type: 'linear', display: false, position: 'right' }
                }
            }
        });
    }

    function updateCharts(trends) {
        const labels = trends.map(t => t.month_label);
        const salesData = trends.map(t => t.total_sales);
        const fuelData = trends.map(t => t.avg_fuel);
        const cpiData = trends.map(t => t.avg_cpi);
        const unempData = trends.map(t => t.avg_unemp);

        const salesDataset = {
            label: 'Gross Sales', data: salesData, yAxisID: 'ySales',
            borderColor: '#0284c7', backgroundColor: 'rgba(2, 132, 199, 0.1)',
            borderWidth: 2, pointRadius: 0, fill: true, tension: 0.4
        };

        // Fuel Chart
        chartFuel.data = {
            labels: labels,
            datasets: [salesDataset, {
                label: 'Fuel Price', data: fuelData, yAxisID: 'yMacro',
                borderColor: '#fcc01d', borderDash: [5, 5], borderWidth: 2, pointRadius: 0, tension: 0.4
            }]
        };
        chartFuel.update();

        // CPI Chart
        chartCPI.data = {
            labels: labels,
            datasets: [salesDataset, {
                label: 'CPI Index', data: cpiData, yAxisID: 'yMacro',
                borderColor: '#137333', borderDash: [5, 5], borderWidth: 2, pointRadius: 0, tension: 0.4
            }]
        };
        chartCPI.update();

        // Unemployment Chart
        chartUnemp.data = {
            labels: labels,
            datasets: [salesDataset, {
                label: 'Unemployment', data: unempData, yAxisID: 'yMacro',
                borderColor: '#ef4444', borderDash: [5, 5], borderWidth: 2, pointRadius: 0, tension: 0.4
            }]
        };
        chartUnemp.update();
    }

    function loadMacroData() {
        const startDate = document.getElementById('filter-start').value;
        const endDate = document.getElementById('filter-end').value;

        fetch(`/api/analytics/macro?start_date=${startDate}&end_date=${endDate}`)
            .then(res => res.json())
            .then(response => {
                if(response.status === 'success') {
                    // Update Charts
                    updateCharts(response.data.trends);

                    // Update Table
                    const tbody = document.getElementById('store-comparison-table');
                    tbody.innerHTML = '';
                    
                    response.data.comparison.forEach(store => {
                        const styleMap = {
                            'High': 'bg-blue-100 text-blue-800', 'Moderate': 'bg-gray-100 text-gray-700',
                            'Low': 'bg-red-50 text-red-600', 'High Sensitivity': 'bg-red-100 text-red-700'
                        };

                        tbody.insertAdjacentHTML('beforeend', `
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-4 flex items-center gap-3">
                                    <div class="w-2 h-8 ${store.color} rounded-full"></div>
                                    <span class="font-bold text-gray-900">${store.type_name}</span>
                                </td>
                                <td class="py-4 px-4 text-right font-bold text-gray-800">${formatCurrency(store.revenue)}</td>
                                <td class="py-4 px-4 text-right text-gray-600">${store.transactions.toLocaleString()}</td>
                                <td class="py-4 px-4 text-center">
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase ${styleMap[store.fuel_resil] || 'bg-gray-100'}">${store.fuel_resil}</span>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase ${styleMap[store.emp_impact] || 'bg-gray-100'}">${store.emp_impact}</span>
                                </td>
                            </tr>
                        `);
                    });

                    // Update DSS Box
                    if(response.data.outlook) {
                        const dss = response.data.outlook;
                        
                        const dssIcon = document.getElementById('dss-icon');
                        dssIcon.textContent = dss.icon;
                        dssIcon.className = `material-symbols-outlined text-2xl ${dss.color}`;
                        
                        const dssStatus = document.getElementById('dss-status');
                        dssStatus.textContent = dss.status;
                        dssStatus.className = `font-bold text-sm uppercase tracking-wide ${dss.color}`;
                        
                        document.getElementById('dss-desc').textContent = dss.desc;
                        document.getElementById('dss-action').textContent = dss.action;
                    }
                }
            });
    }

    document.addEventListener('DOMContentLoaded', function() {
        chartFuel = initChart('chartFuel', 'Fuel', '#fcc01d');
        chartCPI = initChart('chartCPI', 'CPI', '#137333');
        chartUnemp = initChart('chartUnemp', 'Unemployment', '#ef4444');

        loadMacroData();

        document.getElementById('btn-apply-filter').addEventListener('click', loadMacroData);
    });

    function logout() {
      localStorage.removeItem('userRole');
      window.location.href = '/login'; 
    }
  </script>
</body>
</html>