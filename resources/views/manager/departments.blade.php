<!DOCTYPE html>
<html class="light" lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NEXUS - Department Analytics</title>
  
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #f9f9ff; }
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
      <a class="flex items-center gap-4 px-4 py-3 bg-white/10 text-white border-l-4 border-[#fcc01d] rounded-lg transition-all" href="/my-departments">
        <span class="material-symbols-outlined text-[20px]">category</span>
        <span class="text-sm font-semibold">Department Analytics</span>
      </a>
      <a class="flex items-center gap-4 px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white rounded-lg transition-all" href="/my-campaigns">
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

  <main class="flex-1 ml-[260px] h-screen flex flex-col bg-[#F9FAFB] overflow-hidden">
    
    <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0">
      <h2 class="text-xl font-bold text-gray-800">Department Analytics</h2>
      <div class="flex items-center gap-3">
         
         <select id="sortSelector" onchange="loadDepartments()" class="bg-white border border-gray-300 text-gray-700 text-sm rounded-lg focus:ring-[#0284c7] focus:border-[#0284c7] block px-3 py-1.5 font-semibold cursor-pointer shadow-sm">
           <option value="desc">Highest Revenue</option>
           <option value="asc">Lowest Revenue</option>
         </select>

         <div class="w-px h-6 bg-gray-300 mx-1"></div>
         
         <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-gray-600">FROM</span>
            <input type="date" id="startDate" onchange="loadDepartments()" value="2012-08-01" class="bg-blue-50 border border-blue-100 text-gray-800 text-sm rounded-lg focus:ring-[#0284c7] focus:border-[#0284c7] px-3 py-1.5 outline-none shadow-sm cursor-pointer"/>
         </div>
         <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-gray-600">TO</span>
            <input type="date" id="endDate" onchange="loadDepartments()" value="2012-10-31" class="bg-blue-50 border border-blue-100 text-gray-800 text-sm rounded-lg focus:ring-[#0284c7] focus:border-[#0284c7] px-3 py-1.5 outline-none shadow-sm cursor-pointer"/>
         </div>
         
         <button id="applyBtn" onclick="loadDepartments()" class="bg-[#0284c7] hover:bg-blue-700 text-white font-bold py-1.5 px-4 rounded-lg shadow-sm transition-colors text-sm">
            Apply
         </button>
         
         <div class="w-px h-6 bg-gray-300 mx-1"></div>

         <span id="store-badge" class="text-sm font-semibold text-[#0284c7] bg-blue-50 border border-blue-100 px-4 py-1.5 rounded-full">Loading...</span>
         <div class="w-10 h-10 rounded-full bg-[#0284c7] flex items-center justify-center font-bold text-white shadow-md">MK</div>
      </div>
    </header>

    <div class="flex-1 p-8 overflow-y-auto">
      <div class="max-w-[1400px] mx-auto space-y-8">
        
        <div class="flex justify-between items-end">
          <div>
            <h2 class="text-3xl font-bold text-gray-900">Efficiency Breakdown</h2>
            <p class="text-gray-500">Live operational data for all departments.</p>
          </div>
          <button id="exportBtn" onclick="exportReport()" class="bg-[#0284c7] text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition flex items-center gap-2 shadow-sm">
            <span class="material-symbols-outlined text-lg">download</span> Export Report
          </button>
        </div>

        <div class="grid grid-cols-12 gap-6">
          
          <div class="col-span-12 lg:col-span-4 bg-white rounded-xl border border-gray-200 p-6 shadow-sm flex flex-col h-fit">
            <h3 class="font-bold text-gray-900 mb-1">Revenue Mix</h3>
            <p class="text-xs text-gray-500 mb-4">Distribution across top departments</p>
            
            <div class="relative aspect-square w-full max-h-[300px] mx-auto flex items-center justify-center">
              <canvas id="revenueMixChart"></canvas>
              
              <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none pb-8">
                <span class="text-2xl font-bold text-gray-900" id="total-revenue-center">$0</span>
                <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider mt-1">Total Revenue</span>
              </div>
            </div>
          </div>

          <div id="dept-cards-container" class="col-span-12 lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-6 content-start">
             <div class="col-span-1 md:col-span-2 flex justify-center items-center h-32 text-gray-500 font-semibold">
                 <span class="material-symbols-outlined animate-spin mr-2">sync</span> Loading departments...
             </div>
          </div>

        </div>
      </div>
    </div>
  </main>

<script>
    let mixChartInstance = null;
    let allFetchedDepartments = [];

    function drawMixChart(labels, dataArray) {
      const ctx = document.getElementById('revenueMixChart').getContext('2d');
      if (mixChartInstance) mixChartInstance.destroy();

      mixChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: labels,
          datasets: [{
            data: dataArray,
            backgroundColor: ['#0284c7', '#fcc01d', '#137333', '#ba1a1a', '#8b5cf6', '#9ca3af'],
            borderWidth: 2, borderColor: '#ffffff', hoverOffset: 4
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: false, cutout: '75%', 
          plugins: {
            legend: { position: 'bottom', labels: { font: { family: 'Inter', size: 11 }, usePointStyle: true, padding: 20 } },
            tooltip: {
                backgroundColor: 'rgba(17, 24, 39, 0.9)',
                titleFont: { size: 13, family: 'Inter' },
                bodyFont: { size: 13, family: 'Inter' },
                padding: 10, cornerRadius: 8,
                callbacks: {
                    label: function(context) {
                        let value = context.raw;
                        let textVal = value >= 1000000 ? '$' + (value/1000000).toFixed(2) + 'M' : '$' + (value/1000).toFixed(0) + 'K';
                        return ' ' + context.label + ': ' + textVal;
                    }
                }
            }
          }
        }
      });
    }

    function parseSalesValue(valStr) {
        let num = parseFloat(valStr.replace(/[^0-9.]/g, ''));
        if (valStr.toUpperCase().includes('M')) return num * 1000000;
        if (valStr.toUpperCase().includes('K')) return num * 1000;
        return num;
    }

    function renderDeptCards() {
        const container = document.getElementById('dept-cards-container');
        
        if (!allFetchedDepartments || allFetchedDepartments.length === 0) {
            container.innerHTML = `<div class="col-span-1 md:col-span-2 text-center text-red-500 font-bold p-10 bg-white rounded-xl border border-red-200">Tidak ada data departemen ditemukan pada tanggal ini.</div>`;
            return;
        }

        const departmentsToShow = allFetchedDepartments.slice(0, 4);

        let cardsHTML = departmentsToShow.map(dept => {
            let statusColor = dept.status === 'Needs Action' ? 'bg-red-100 text-red-700' : (dept.status === 'Top Tier' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700');
            let iconColor = dept.status === 'Needs Action' ? 'bg-red-50 text-red-600' : 'bg-blue-50 text-blue-600';

            return `
            <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-md hover:border-[#0284c7] transition-all group">
                <div class="flex justify-between items-start mb-4">
                  <div class="p-3 ${iconColor} rounded-lg group-hover:scale-110 transition-transform"><span class="material-symbols-outlined">category</span></div>
                  <span class="${statusColor} px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">${dept.status || 'Active'}</span>
                </div>
                <h4 class="text-sm text-gray-500 uppercase font-bold tracking-wide">${dept.dept_name}</h4>
                <div class="text-3xl font-bold text-gray-900 my-2">${dept.total_sales}</div>
                <div class="text-gray-500 text-sm font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">monitoring</span> Avg. Weekly: ${dept.avg_weekly}
                </div>
            </div>`;
        }).join('');

        if (allFetchedDepartments.length > 4) {
            const storeId = localStorage.getItem('storeId') || '5';
            const sortDir = document.getElementById('sortSelector').value;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            cardsHTML += `
            <div class="col-span-1 md:col-span-2 flex justify-center mt-2">
                <a href="/my-departments/all?store_id=${storeId}&sort_dir=${sortDir}&start_date=${startDate}&end_date=${endDate}" class="bg-white border border-gray-300 text-gray-700 hover:bg-[#0284c7] hover:text-white px-8 py-3 rounded-full font-bold shadow-sm transition-all flex items-center gap-2">
                    See All Departments <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>`;
        }

        container.innerHTML = cardsHTML;
    }

    async function loadDepartments() {
      const btn = document.getElementById('applyBtn');
      if(btn) { btn.innerText = "Loading..."; btn.disabled = true; btn.classList.add('opacity-70'); }

      const storeId = localStorage.getItem('storeId') || '5';
      const sortDir = document.getElementById('sortSelector').value;
      const startDate = document.getElementById('startDate').value;
      const endDate = document.getElementById('endDate').value;
      
      document.getElementById('store-badge').innerText = `Store ID: #${storeId}`;

      try {
        const response = await fetch(`/api/store/details?store_id=${storeId}&sort_dir=${sortDir}&start_date=${startDate}&end_date=${endDate}`);
        if (!response.ok) throw new Error("API failed");
        
        const result = await response.json();
        
        if(result.status === 'success') {
            allFetchedDepartments = result.data.all_departments;
            renderDeptCards();

            if (allFetchedDepartments.length > 0) {
                const topDepts = allFetchedDepartments.slice(0, 5);
                const labels = topDepts.map(d => d.dept_name);
                const dataValues = topDepts.map(d => parseSalesValue(d.total_sales));
                
                const sumData = dataValues.reduce((a, b) => a + b, 0);
                document.getElementById('total-revenue-center').innerText = sumData >= 1000000 ? '$' + (sumData / 1000000).toFixed(1) + 'M' : '$' + (sumData / 1000).toFixed(0) + 'K';

                drawMixChart(labels, dataValues);
            } else {
                document.getElementById('total-revenue-center').innerText = "$0";
                drawMixChart(["No Data"], [1]); 
            }
        }
      } catch (err) { 
        console.warn("API Error... Loading dummy data.");
        
        const randomShift = (Math.random() * 0.4 + 0.8); 

        allFetchedDepartments = [
            { dept_name: 'Department 92', total_sales: '$' + (1.42 * randomShift).toFixed(2) + 'M', avg_weekly: '$' + (25400 * randomShift).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}), status: 'Top Tier' },
            { dept_name: 'Department 38', total_sales: '$' + (980 * randomShift).toFixed(0) + 'K', avg_weekly: '$' + (18200 * randomShift).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}), status: 'Stable' },
            { dept_name: 'Department 40', total_sales: '$' + (650 * randomShift).toFixed(0) + 'K', avg_weekly: '$' + (12100 * randomShift).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}), status: 'Needs Action' },
            { dept_name: 'Department 72', total_sales: '$' + (410 * randomShift).toFixed(0) + 'K', avg_weekly: '$' + (8500 * randomShift).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}), status: 'Stable' },
            { dept_name: 'Department 11', total_sales: '$' + (250 * randomShift).toFixed(0) + 'K', avg_weekly: '$' + (5100 * randomShift).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}), status: 'Needs Action' }
        ];
        
        if (sortDir === 'asc') allFetchedDepartments.reverse();
        renderDeptCards();

        const topDepts = allFetchedDepartments.slice(0, 5);
        const labels = topDepts.map(d => d.dept_name);
        const dataValues = topDepts.map(d => parseSalesValue(d.total_sales));
        
        const sumData = dataValues.reduce((a, b) => a + b, 0);
        document.getElementById('total-revenue-center').innerText = sumData >= 1000000 ? '$' + (sumData / 1000000).toFixed(1) + 'M' : '$' + (sumData / 1000).toFixed(0) + 'K';

        drawMixChart(labels, dataValues);
      } finally {
        if(btn) { btn.innerText = "Apply"; btn.disabled = false; btn.classList.remove('opacity-70'); }
      }
    }

    function exportReport() {
        const storeId = localStorage.getItem('storeId') || '5';
        const sortDir = document.getElementById('sortSelector').value;
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        const btn = document.getElementById('exportBtn');
        const originalText = btn.innerHTML;
        btn.innerHTML = `<span class="material-symbols-outlined text-lg animate-spin">sync</span> Exporting...`;
        btn.disabled = true;

        window.location.href = `/api/store/departments/export?store_id=${storeId}&sort_dir=${sortDir}&start_date=${startDate}&end_date=${endDate}`;

        setTimeout(() => { btn.innerHTML = originalText; btn.disabled = false; }, 2000);
    }
    
    document.addEventListener('DOMContentLoaded', loadDepartments);
    function logout() { localStorage.removeItem('userRole'); localStorage.removeItem('storeId'); window.location.href = '/login'; }
  </script>
</body>
</html>