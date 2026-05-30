<!DOCTYPE html>
<html class="light" lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>NEXUS - Local Promotions</title>
  
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    .hide-scrollbar::-webkit-scrollbar { display: none; }
  </style>
</head>
<body class="flex h-screen overflow-hidden text-gray-900">

  <aside class="fixed left-0 top-0 h-full w-[260px] bg-[#0284c7] flex flex-col py-8 shadow-xl z-50">
    <div class="px-8 mb-10 text-white">
      <h1 class="text-2xl font-bold leading-tight">NEXUS <br><span class="text-[#fcc01d]">Retail BI</span></h1>
    </div>
    
    <nav class="flex-1 overflow-y-auto px-4 space-y-1">
      <p class="px-4 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3">Store Operations</p>
      <a class="flex items-center gap-4 px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white rounded-lg transition-all" href="/my-store">
        <span class="material-symbols-outlined text-[20px]">storefront</span>
        <span class="text-sm font-semibold">My Store Overview</span>
      </a>
      <a class="flex items-center gap-4 px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white rounded-lg transition-all" href="/my-departments">
        <span class="material-symbols-outlined text-[20px]">category</span>
        <span class="text-sm font-semibold">Department Analytics</span>
      </a>
      <a class="flex items-center gap-4 px-4 py-3 bg-white/10 text-white border-l-4 border-[#fcc01d] rounded-lg transition-all" href="/my-campaigns">
        <span class="material-symbols-outlined text-[20px]">campaign</span>
        <span class="text-sm font-semibold">Local Promotions</span>
      </a>
    </nav>
    
    <div class="p-6 border-t border-white/10">
      <button onclick="logout()" class="flex items-center justify-center gap-2 w-full bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-800 transition-colors font-semibold text-sm shadow-sm">
        <span class="material-symbols-outlined text-[18px]">logout</span><span>Sign Out</span>
      </button>
    </div>
  </aside>

  <main class="flex-1 ml-[260px] h-screen flex flex-col overflow-hidden">
    
    <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0">
      <h2 class="text-xl font-bold text-gray-800">Promotions & Markdowns</h2>
      <div class="flex items-center gap-4">
         
         <select id="timeframeSelector" onchange="loadCampaignData()" class="bg-white border border-gray-300 text-gray-700 text-sm rounded-lg focus:ring-[#0284c7] focus:border-[#0284c7] block px-3 py-1.5 font-semibold cursor-pointer shadow-sm">
           <option value="7d">Last 7 Days</option>
           <option value="30d">Last 30 Days</option>
           <option value="ytd">Year to Date</option>
         </select>
         
         <div class="w-px h-6 bg-gray-300 mx-1"></div>

         <span id="store-badge" class="text-sm font-semibold text-[#0284c7] bg-blue-50 border border-blue-100 px-4 py-1.5 rounded-full">Loading...</span>
         <div class="w-10 h-10 rounded-full bg-[#0284c7] flex items-center justify-center font-bold text-white shadow-md">MK</div>
      </div>
    </header>

    <div class="flex-1 p-8 overflow-y-auto">
      <div class="max-w-[1400px] mx-auto space-y-8">
        
        <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="flex justify-between items-start mb-4">
              <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Promotion ROI</p>
              <span class="material-symbols-outlined text-[#0284c7]">payments</span>
            </div>
            <div class="flex items-baseline gap-2">
              <p class="text-3xl font-bold text-gray-900" id="kpi-roi">...</p>
              <p class="text-xs font-bold text-green-600 flex items-center"><span class="material-symbols-outlined text-sm">arrow_upward</span> <span id="kpi-roi-trend">0%</span></p>
            </div>
          </div>
          
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="flex justify-between items-start mb-4">
              <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Incremental Rev</p>
              <span class="material-symbols-outlined text-[#0284c7]">trending_up</span>
            </div>
            <div class="flex items-baseline gap-2">
              <p class="text-3xl font-bold text-gray-900" id="kpi-inc-rev">...</p>
              <p class="text-xs font-bold text-green-600 flex items-center"><span class="material-symbols-outlined text-sm">arrow_upward</span> <span id="kpi-inc-trend">0%</span></p>
            </div>
          </div>
          
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="flex justify-between items-start mb-4">
              <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Foot Traffic Lift</p>
              <span class="material-symbols-outlined text-[#0284c7]">groups</span>
            </div>
            <div class="flex items-baseline gap-2">
              <p class="text-3xl font-bold text-gray-900" id="kpi-traffic">...</p>
              <p class="text-[10px] font-bold text-yellow-800 bg-yellow-100 px-1.5 rounded">Target: 15%</p>
            </div>
          </div>
          
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="flex justify-between items-start mb-4">
              <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Active Markdowns</p>
              <span class="material-symbols-outlined text-[#0284c7]">sell</span>
            </div>
            <div class="flex items-baseline gap-2">
              <p class="text-3xl font-bold text-gray-900" id="kpi-md-count">...</p>
              <p class="text-xs text-gray-500">across depts</p>
            </div>
            <div class="w-full bg-gray-100 h-1.5 rounded-full mt-3 overflow-hidden">
              <div class="bg-[#fcc01d] h-full w-2/3"></div>
            </div>
          </div>
        </section>

        <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">
          
          <div class="xl:col-span-2 bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="flex justify-between items-center mb-6">
              <div>
                <h3 class="text-lg font-bold text-gray-900">Markdown Impact Analysis</h3>
                <p class="text-sm text-gray-500">Sales Lift vs. Traffic Lift by MD Tier</p>
              </div>
              <div class="flex gap-4">
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#0284c7]"></span><span class="text-xs font-semibold text-gray-600">Sales Lift</span></div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#fcc01d]"></span><span class="text-xs font-semibold text-gray-600">Traffic Lift</span></div>
              </div>
            </div>
            <div class="h-[280px] w-full relative">
              <canvas id="mdImpactChart"></canvas>
            </div>
          </div>

          <div class="bg-[#004b8d] p-6 rounded-xl shadow-lg flex flex-col relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16 blur-xl"></div>
            <div class="mb-8 relative z-10">
              <h3 class="text-lg font-bold text-white">Foot Traffic Trends</h3>
              <p class="text-sm text-blue-200">Promo vs. Baseline</p>
            </div>
            <div class="flex-1 relative w-full h-[180px] z-10">
              <canvas id="trafficChart"></canvas>
            </div>
          </div>
        </section>

      </div>
    </div>
  </main>

  <script>
    let mdChartInstance = null;
    let trafficChartInstance = null;

    function initChart() {
        // --- CHART 1: Markdown Impact (Bar Chart) ---
        const ctxMd = document.getElementById('mdImpactChart').getContext('2d');
        mdChartInstance = new Chart(ctxMd, {
            type: 'bar',
            data: {
                labels: ['MD1', 'MD2', 'MD3', 'MD4'],
                datasets: [
                    {
                        label: 'Sales Lift',
                        data: [45, 60, 85, 70],
                        backgroundColor: '#0284c7',
                        borderRadius: 4, 
                        barPercentage: 0.6,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Traffic Lift',
                        data: [30, 40, 55, 65],
                        backgroundColor: '#fcc01d',
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }, 
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        titleFont: { size: 13, family: 'Inter' },
                        bodyFont: { size: 13, family: 'Inter' },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) { return context.dataset.label + ': ' + context.parsed.y + '%'; }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [4, 4], color: '#e5e7eb' },
                        ticks: {
                            font: { family: 'Inter', size: 11 },
                            color: '#6b7280',
                            callback: function(value) { return value + '%' } 
                        },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { family: 'Inter', size: 12, weight: 'bold' },
                            color: function(context) { return context.tick.label === 'MD3*' ? '#0284c7' : '#4b5563'; }
                        },
                        border: { display: false }
                    }
                }
            }
        });

        // --- CHART 2: Traffic Trend (Line Chart) ---
        const ctxTraffic = document.getElementById('trafficChart').getContext('2d');
        trafficChartInstance = new Chart(ctxTraffic, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [
                    {
                        label: 'Promo Traffic',
                        data: [120, 150, 180, 240, 210, 170, 140],
                        borderColor: '#fcc01d',
                        backgroundColor: 'rgba(252, 192, 29, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#fcc01d'
                    },
                    {
                        label: 'Baseline',
                        data: [110, 120, 115, 130, 125, 110, 105],
                        borderColor: 'rgba(255, 255, 255, 0.4)',
                        borderDash: [5, 5],
                        borderWidth: 2,
                        fill: false,
                        tension: 0.4,
                        pointRadius: 0
                    }
                ]
            },
            options: {
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    y: { display: false, min: 50 },
                    x: {
                        grid: { display: false },
                        ticks: { color: 'rgba(255, 255, 255, 0.7)', font: { family: 'Inter', size: 11 } }
                    }
                }
            }
        });
    }

    async function loadCampaignData() {
        const storeId = localStorage.getItem('storeId') || '5';
        const timeframe = document.getElementById('timeframeSelector').value;
        
        document.getElementById('store-badge').innerText = `Store ID: #${storeId}`;

        try {
            const response = await fetch(`/api/campaigns/overview?store_id=${storeId}&timeframe=${timeframe}`);
            if (!response.ok) throw new Error("Server response was not ok");
            const result = await response.json();
            
            if(result.status === 'success') {
                document.getElementById('kpi-roi').innerText = result.data.avg_roi + 'x';
                document.getElementById('kpi-inc-rev').innerText = '$' + result.data.incremental_rev;
                document.getElementById('kpi-traffic').innerText = '+' + result.data.traffic_lift + '%';
                document.getElementById('kpi-md-count').innerText = result.data.active_markdowns;
            } else {
                throw new Error("API returned failed status");
            }
        } catch (error) {
            console.warn("API Error, menggunakan fallback data.");
            
            let multiplier = timeframe === '7d' ? 1 : (timeframe === '30d' ? 4 : 12);
            
            document.getElementById('kpi-roi').innerText = (3.4 + (multiplier*0.1)).toFixed(1) + 'x';
            document.getElementById('kpi-inc-rev').innerText = '$' + (142.5 * multiplier).toFixed(1) + 'k';
            document.getElementById('kpi-traffic').innerText = '+' + (18.2 + multiplier).toFixed(1) + '%';
            document.getElementById('kpi-md-count').innerText = 52 + (multiplier * 2);

            // Update Chart.js dengan animasi
            if(mdChartInstance) {
                mdChartInstance.data.datasets[0].data = [45, 60, 85, 70].map(val => val * (1 + multiplier*0.05));
                mdChartInstance.data.datasets[1].data = [30, 40, 55, 65].map(val => val * (1 + multiplier*0.05));
                mdChartInstance.update();
            }

            if(trafficChartInstance) {
                const basePromo = [120, 150, 180, 240, 210, 170, 140];
                const baseLine = [110, 120, 115, 130, 125, 110, 105];
                
                trafficChartInstance.data.datasets[0].data = basePromo.map(val => val * (1 + multiplier*0.05) + Math.random()*20);
                trafficChartInstance.data.datasets[1].data = baseLine.map(val => val * (1 + multiplier*0.02) + Math.random()*10);
                trafficChartInstance.update();
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        initChart();
        loadCampaignData();
    });

    function logout() {
      localStorage.removeItem('userRole');
      localStorage.removeItem('storeId');
      window.location.href = '/login'; 
    }
  </script>
</body>
</html>