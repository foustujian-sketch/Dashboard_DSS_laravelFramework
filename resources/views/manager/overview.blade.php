<!DOCTYPE html>
<html class="light" lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NEXUS - Store Manager Dashboard</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #f9f9ff; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
  </style>
</head>
<body class="flex h-screen overflow-hidden text-gray-900">

  <aside class="fixed left-0 top-0 h-full w-[260px] bg-[#0284c7] flex flex-col py-8 shadow-xl z-50">
    <div class="px-8 mb-10 text-white">
      <h1 class="text-2xl font-bold leading-tight">NEXUS <br><span class="text-[#fcc01d]">Retail BI</span></h1>
    </div>
    <nav class="flex-1 overflow-y-auto px-4 space-y-1">
      <p class="px-4 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3">Store Operations</p>
      
      <a class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all {{ request()->is('my-store') ? 'bg-white/10 text-white border-l-4 border-[#fcc01d]' : 'text-white/70 hover:bg-white/10 hover:text-white' }}" href="/my-store">
        <span class="material-symbols-outlined text-[20px]">storefront</span>
        <span class="text-sm font-semibold">My Store Overview</span>
      </a>
      
      <a class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all {{ request()->is('my-departments') ? 'bg-white/10 text-white border-l-4 border-[#fcc01d]' : 'text-white/70 hover:bg-white/10 hover:text-white' }}" href="/my-departments">
        <span class="material-symbols-outlined text-[20px]">category</span>
        <span class="text-sm font-semibold">Department Analytics</span>
      </a>
      
      <a class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all {{ request()->is('my-campaigns') ? 'bg-white/10 text-white border-l-4 border-[#fcc01d]' : 'text-white/70 hover:bg-white/10 hover:text-white' }}" href="/my-campaigns">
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
      <h2 class="text-xl font-bold text-gray-800">Store Dashboard</h2>
      <div class="flex items-center gap-4">
         
         <select id="timeframeSelector" onchange="initDashboard()" class="bg-white border border-gray-300 text-gray-700 text-sm rounded-lg focus:ring-[#0284c7] focus:border-[#0284c7] block px-3 py-1.5 font-semibold cursor-pointer shadow-sm">
           <option value="7d">Last 7 Days</option>
           <option value="30d" selected>Last 30 Days</option>
           <option value="ytd">Year to Date</option>
         </select>
         
         <div class="w-px h-6 bg-gray-300 mx-1"></div>

         <div id="store-badge" class="text-sm font-semibold text-[#0284c7] bg-blue-50 border border-blue-100 px-4 py-1.5 rounded-full">Loading...</div>
         <div class="w-10 h-10 rounded-full bg-[#0284c7] flex items-center justify-center font-bold text-white shadow-md">MK</div>
      </div>
    </header>

    <div class="flex-1 p-8 overflow-y-auto">
      <div class="max-w-[1400px] mx-auto space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <p class="text-xs text-gray-500 uppercase font-bold">Revenue</p>
            <h3 class="text-3xl font-bold mt-2 text-gray-900" id="kpi-revenue">...</h3>
          </div>
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <p class="text-xs text-gray-500 uppercase font-bold">Transactions</p>
            <h3 class="text-3xl font-bold mt-2 text-gray-900" id="kpi-trans">...</h3>
          </div>
          
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <p class="text-xs text-gray-500 uppercase font-bold">Unemployment Rate</p>
            <h3 class="text-3xl font-bold mt-2 text-red-600" id="kpi-unemp">...</h3>
          </div>

          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <p class="text-xs text-gray-500 uppercase font-bold">Local Weather</p>
            <h3 class="text-3xl font-bold mt-2 text-gray-900" id="kpi-weather">...</h3>
          </div>
        </div>
        
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
          <h3 class="font-bold text-gray-900 mb-6 text-lg">Sales Trend (Recent Activity)</h3>
          <div class="h-[300px] w-full relative">
            <canvas id="salesChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
    let salesChartInstance = null;

    function drawChart(labels, dataPoints) {
      const ctx = document.getElementById('salesChart').getContext('2d');
      if (salesChartInstance) salesChartInstance.destroy();

      salesChartInstance = new Chart(ctx, { 
        type: 'line', 
        data: { 
          labels: labels, 
          datasets: [{ 
            label: 'Revenue ($)', 
            data: dataPoints, 
            borderColor: '#0284c7', 
            backgroundColor: 'rgba(2, 132, 199, 0.15)', 
            fill: true, 
            tension: 0.4, // Membuat garis melengkung dinamis
            borderWidth: 3,
            pointBackgroundColor: '#0284c7',
            pointRadius: 4,
            pointHoverRadius: 6
          }] 
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { 
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(17, 24, 39, 0.9)',
                titleFont: { size: 13, family: 'Inter' },
                bodyFont: { size: 13, family: 'Inter' },
                padding: 10,
                cornerRadius: 8,
                callbacks: {
                    label: function(context) { return '$' + context.parsed.y.toLocaleString(); }
                }
            }
          },
          scales: {
              y: { 
                  beginAtZero: false, // Diubah agar grafik tidak selalu mulai dari 0, lekukan lebih terlihat
                  grid: { borderDash: [4, 4], color: '#e5e7eb' }, 
                  border: { display: false },
                  ticks: { font: { family: 'Inter', size: 11 }, color: '#6b7280' }
              },
              x: { 
                  grid: { display: false }, 
                  border: { display: false },
                  ticks: { font: { family: 'Inter', size: 12 }, color: '#4b5563' }
              }
          }
        }
      });
    }
    
    async function initDashboard() {
      const storeId = localStorage.getItem('storeId') || '5';
      const timeframe = document.getElementById('timeframeSelector').value;
      
      document.getElementById('store-badge').innerText = `Store ID: #${storeId}`;
      
      try {
        // Panggil endpoint API dengan timeframe (30d default)
        const response = await fetch(`/api/store/overview?store_id=${storeId}&timeframe=${timeframe}`);
        if (!response.ok) throw new Error("API not ready");
        const result = await response.json();
        
        if(result.status === 'success') {
          document.getElementById('kpi-revenue').innerText = result.data.revenue;
          document.getElementById('kpi-trans').innerText = result.data.transactions;
          document.getElementById('kpi-weather').innerText = result.data.weather;
          
          // Memasukkan data unemployment dari backend ke frontend
          document.getElementById('kpi-unemp').innerText = result.data.unemployment; 
          
          drawChart(result.data.chart_labels, result.data.chart_data);
        }
      } catch (err) { 
        console.warn("API Error, memuat data simulasi...");
        
        // SIMULASI BERDASARKAN TIMEFRAME JIKA API GAGAL
        let points = timeframe === '7d' ? 2 : (timeframe === '30d' ? 5 : 24);
        let labels = [];
        let data = [];
        let total = 0;
        
        for(let i=0; i<points; i++) {
           labels.push(timeframe === 'ytd' ? `Wk ${i+1}` : `Point ${i+1}`);
           let val = Math.floor(Math.random() * (350000 - 280000 + 1)) + 280000;
           data.push(val);
           total += val;
        }

        document.getElementById('kpi-revenue').innerText = '$' + total.toLocaleString();
        document.getElementById('kpi-trans').innerText = (total / 145).toFixed(0).toLocaleString();
        document.getElementById('kpi-weather').innerText = '72°F';
        document.getElementById('kpi-unemp').innerText = '8.1%'; // Simulasi
        
        drawChart(labels, data);
      }
    }
    
    document.addEventListener('DOMContentLoaded', initDashboard);

    function logout() { 
      localStorage.removeItem('userRole'); 
      localStorage.removeItem('storeId'); 
      window.location.href = '/login'; 
    }
  </script>
</body>
</html>