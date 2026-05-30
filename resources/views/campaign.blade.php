<!DOCTYPE html>
<html class="light" lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>NEXUS Retail BI | Campaign Control</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; color: #161c27; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    .sidebar-scroll::-webkit-scrollbar { width: 4px; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }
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
      <a href="/macro" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">public</span><span class="font-semibold text-sm">Macro Analytics</span></a>
      <p class="px-8 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3 mt-8">Data Management</p>
      <a href="/stores" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">store</span><span class="font-semibold text-sm">Store Management</span></a>
      <a href="/users" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">group</span><span class="font-semibold text-sm">User Management</span></a>
      <a href="/campaign" class="flex items-center gap-4 px-8 py-3 bg-[#004b8d] text-white border-l-4 border-[#fcc01d] transition-all"><span class="material-symbols-outlined text-xl">campaign</span><span class="font-semibold text-sm">Campaign Control</span></a>
    </nav>
    <div class="mt-auto px-8 pt-6 border-t border-white/10">
      <button onclick="logout()" class="flex items-center justify-center gap-2 w-full bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-800 transition-colors font-semibold text-sm shadow-sm"><span class="material-symbols-outlined text-[18px]">logout</span><span>Sign Out</span></button>
    </div>
  </aside>

  <main class="flex-1 ml-[280px] h-full overflow-y-auto flex flex-col bg-[#F8FAFC]">
    
    <div class="p-8 max-w-7xl mx-auto w-full space-y-6 pt-10">
      
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-2">
        <div>
          <h2 class="text-3xl font-bold text-gray-900">Campaign & Promotions</h2>
          <p class="text-sm text-gray-500 mt-1">Super Admin View · Markdown & Promo Lift Analysis</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
          <p class="text-xs font-bold uppercase text-gray-500 mb-4">Total Campaign Spend</p>
          <div id="kpi-spend" class="text-3xl text-gray-900 font-bold">Loading...</div>
        </div>
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
          <p class="text-xs font-bold uppercase text-gray-500 mb-4">Avg Conversion Rate</p>
          <div id="kpi-conversion" class="text-3xl text-gray-900 font-bold">Loading...</div>
        </div>
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
          <p class="text-xs font-bold uppercase text-gray-500 mb-4">Campaign ROI</p>
          <div id="kpi-roi" class="text-3xl text-gray-900 font-bold">Loading...</div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6">
          
          <div class="flex flex-col xl:flex-row xl:justify-between xl:items-start mb-6 gap-4">
            <div>
              <h3 class="font-bold text-lg text-gray-900 mb-1">Markdown Performance Analysis</h3>
              <p class="text-sm text-gray-500 mb-3">Revenue lift by promotional tier (MD1 - MD5)</p>
              
              <div class="inline-flex flex-wrap gap-4 text-[11px] bg-gray-50 px-3 py-1.5 rounded-md border border-gray-200">
                <span class="text-gray-700 font-medium">
                  <strong class="text-gray-900">Type A:</strong> Supercenters
                </span>
                <span class="text-gray-700 font-medium">
                  <strong class="text-gray-900">Type B:</strong> Discount Stores
                </span>
                <span class="text-gray-700 font-medium">
                  <strong class="text-gray-900">Type C:</strong> Neighborhood Markets
                </span>
              </div>
            </div>
            
            <div class="flex items-center gap-2 mt-4 xl:mt-0">
              <span class="text-xs text-gray-400 font-bold uppercase">From</span>
              <input type="date" id="filter-start" value="2011-01-01" class="bg-gray-50 border border-gray-200 text-sm font-semibold text-gray-700 rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-blue-500 outline-none shadow-sm">
              
              <span class="text-xs text-gray-400 font-bold uppercase ml-2">To</span>
              <input type="date" id="filter-end" value="2012-10-31" class="bg-gray-50 border border-gray-200 text-sm font-semibold text-gray-700 rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-blue-500 outline-none shadow-sm">
              
              <button id="btn-apply-filter" class="bg-[#0284c7] text-white px-3 py-1.5 rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition ml-2">Apply</button>
            </div>
          </div>
          
          <div class="h-64 relative w-full border-l border-b border-gray-200 flex items-end justify-around px-4 pb-2" id="markdown-chart-container">
            <div class="w-full flex justify-center text-gray-400 animate-pulse">Menyiapkan Visualisasi Data...</div>
          </div>
          
          <div class="flex justify-center gap-6 mt-6 text-xs font-bold text-gray-600">
            <div class="flex items-center gap-2"><div class="w-3 h-3 bg-[#0284c7] rounded-sm"></div> MD1</div>
            <div class="flex items-center gap-2"><div class="w-3 h-3 bg-blue-400 rounded-sm"></div> MD2</div>
            <div class="flex items-center gap-2"><div class="w-3 h-3 bg-blue-200 rounded-sm"></div> MD3</div>
            <div class="flex items-center gap-2"><div class="w-3 h-3 bg-[#fcc01d] rounded-sm"></div> MD4</div>
            <div class="flex items-center gap-2"><div class="w-3 h-3 bg-red-500 rounded-sm"></div> MD5</div>
          </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
          <h3 class="font-bold text-lg text-gray-900 mb-1">Revenue Share</h3>
          <p class="text-sm text-gray-500 mb-6">Regular vs Holiday/Promo</p>
          <div class="space-y-6" id="revenue-share-list">
            <div class="text-center text-gray-400 animate-pulse">Memuat Data...</div>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
          <h3 class="font-bold text-lg text-gray-900">Top Promotional Weeks</h3>
          <p class="text-sm text-gray-500 mt-1">Weeks with the highest Markdown investment and their environmental context within the selected timeframe.</p>
        </div>
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-200">
              <th class="p-4 font-bold">Week Date</th>
              <th class="p-4 font-bold text-center">Avg Temp</th>
              <th class="p-4 font-bold text-center">Fuel Price</th>
              <th class="p-4 font-bold text-right">Markdown Invested</th>
              <th class="p-4 font-bold text-right">Revenue Generated</th>
            </tr>
          </thead>
          <tbody id="promo-table" class="text-sm divide-y divide-gray-100">
            </tbody>
        </table>
      </div>

    </div>
  </main>
  
<script>
    function loadCampaignData() {
        const startDateInput = document.getElementById('filter-start');
        const endDateInput = document.getElementById('filter-end');
        
        if(!startDateInput || !endDateInput) return;
        
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;
        
        const chartContainer = document.getElementById('markdown-chart-container');
        if(chartContainer) chartContainer.style.opacity = '0.3';

        fetch(`/api/analytics/campaigns?start_date=${startDate}&end_date=${endDate}`)
            .then(res => res.json())
            .then(response => {
                if(response.status === 'success') {
                    const data = response.data;

                    // 1. Update KPIs
                    document.getElementById('kpi-spend').textContent = '$' + (data.kpis.total_spend / 1000000).toFixed(2) + 'M';
                    document.getElementById('kpi-conversion').textContent = data.kpis.avg_conversion + '%';
                    document.getElementById('kpi-roi').textContent = data.kpis.campaign_roi + 'x';

                    // 2. Update Revenue Share & Promo Effectiveness
                    const shareContainer = document.getElementById('revenue-share-list');
                    if (shareContainer) {
                        shareContainer.innerHTML = '';
                        data.revenue_share.forEach(share => {
                            shareContainer.insertAdjacentHTML('beforeend', `
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm text-gray-700">${share.name}</span>
                                        <span class="text-sm font-bold">${share.percentage}%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2">
                                        <div class="${share.color} h-2 rounded-full transition-all duration-500" style="width: ${share.percentage}%"></div>
                                    </div>
                                </div>
                            `);
                        });

                        const liftColor = data.promo_lift >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50';
                        const liftIcon = data.promo_lift >= 0 ? 'trending_up' : 'trending_down';
                        const liftSign = data.promo_lift >= 0 ? '+' : '';

                        shareContainer.insertAdjacentHTML('beforeend', `
                            <div class="mt-6 pt-5 border-t border-gray-100">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-bold text-gray-700">Promo Effectiveness (Lift)</span>
                                    <div class="flex items-center gap-1 px-2 py-1 rounded text-xs font-bold ${liftColor}">
                                        <span class="material-symbols-outlined text-[14px]">${liftIcon}</span>
                                        ${liftSign}${data.promo_lift}%
                                    </div>
                                </div>
                            </div>
                        `);
                    }

                    // 3. Update Table
                    const tableBody = document.getElementById('promo-table');
                    if (tableBody) {
                        tableBody.innerHTML = '';
                        data.top_promo_weeks.forEach(week => {
                            tableBody.insertAdjacentHTML('beforeend', `
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="p-4 font-bold text-gray-800">${week.date}</td>
                                    <td class="p-4 text-center text-gray-600">${week.temp}</td>
                                    <td class="p-4 text-center text-gray-600">${week.fuel}</td>
                                    <td class="p-4 text-right font-bold text-red-500">${week.markdown}</td>
                                    <td class="p-4 text-right font-bold text-emerald-600">${week.sales}</td>
                                </tr>
                            `);
                        });
                    }

                    // 4. Update Markdown Chart
                    if (chartContainer) {
                        chartContainer.innerHTML = '';
                        chartContainer.style.opacity = '1';
                        const colors = ['bg-[#0284c7]', 'bg-blue-400', 'bg-blue-200', 'bg-[#fcc01d]', 'bg-red-500'];
                        
                        let maxVal = 1;
                        Object.values(data.markdown_performance).forEach(deptData => {
                            deptData.forEach(val => { if(val > maxVal) maxVal = val; });
                        });

                        Object.keys(data.markdown_performance).forEach(dept => {
                            const values = data.markdown_performance[dept];
                            
                            let barsHtml = '';
                            values.forEach((val, i) => {
                                const heightPct = Math.max((val / maxVal) * 100, 2); 
                                
                                const formattedVal = val > 1000000 
                                    ? '$' + (val / 1000000).toFixed(2) + 'M' 
                                    : '$' + (val / 1000).toFixed(1) + 'K';

                                barsHtml += `
                                    <div class="group relative flex flex-col justify-end w-4 md:w-6 h-full cursor-pointer">
                                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-[10px] font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-20 pointer-events-none shadow-md">
                                            ${formattedVal}
                                        </div>
                                        <div class="w-full rounded-t-sm ${colors[i]} transition-all duration-500" style="height: ${heightPct}%;"></div>
                                    </div>
                                `;
                            });

                            chartContainer.insertAdjacentHTML('beforeend', `
                                <div class="relative z-10 flex flex-col items-center flex-1">
                                    <div class="flex items-end gap-1 h-48 w-full justify-center">
                                        ${barsHtml}
                                    </div>
                                    <span class="mt-4 text-xs font-bold text-gray-500">${dept}</span>
                                </div>
                            `);
                        });
                    }
                }
            })
            .catch(err => console.error("Error:", err));
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadCampaignData();

        const btnApply = document.getElementById('btn-apply-filter');
        if(btnApply) {
            btnApply.addEventListener('click', loadCampaignData);
        }
    });

    function logout() {
      localStorage.removeItem('userRole');
      window.location.href = '/login'; 
    }
</script>
</body>
</html>