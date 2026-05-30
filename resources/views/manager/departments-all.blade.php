<!DOCTYPE html>
<html class="light" lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NEXUS - All Departments</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
      <a class="flex items-center gap-4 px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white rounded-lg transition-all" href="/my-store">
        <span class="material-symbols-outlined text-[20px]">storefront</span><span class="text-sm font-semibold">My Store Overview</span>
      </a>
      <a class="flex items-center gap-4 px-4 py-3 bg-white/10 text-white border-l-4 border-[#fcc01d] rounded-lg transition-all" href="/my-departments">
        <span class="material-symbols-outlined text-[20px]">category</span><span class="text-sm font-semibold">Department Analytics</span>
      </a>
      <a class="flex items-center gap-4 px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white rounded-lg transition-all" href="/my-campaigns">
        <span class="material-symbols-outlined text-[20px]">campaign</span><span class="text-sm font-semibold">Local Promotions</span>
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
      <div class="flex items-center gap-4">
        <a href="/my-departments" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 transition-colors">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
        </a>
        <h2 class="text-xl font-bold text-gray-800">All Departments Overview</h2>
      </div>
      <div class="flex items-center gap-3">
         <span id="date-badge" class="text-xs font-bold text-gray-500 bg-gray-100 px-3 py-1.5 rounded">Filtering Date...</span>
         <div class="w-px h-6 bg-gray-300 mx-1"></div>
         <span id="store-badge" class="text-sm font-semibold text-[#0284c7] bg-blue-50 border border-blue-100 px-4 py-1.5 rounded-full">Store ID</span>
      </div>
    </header>

    <div class="flex-1 p-8 overflow-y-auto">
      <div class="max-w-[1600px] mx-auto space-y-6">
        
        <div id="all-dept-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
             <div class="col-span-full flex justify-center items-center h-32 text-gray-500 font-semibold">
                 <span class="material-symbols-outlined animate-spin mr-2">sync</span> Fetching all departments...
             </div>
        </div>

      </div>
    </div>
  </main>

  <script>
    async function loadAllDepartments() {
        // Ambil parameter dari URL
        const params = new URLSearchParams(window.location.search);
        const storeId = params.get('store_id') || localStorage.getItem('storeId') || '5';
        const sortDir = params.get('sort_dir') || 'desc';
        const startDate = params.get('start_date') || '2012-08-01';
        const endDate = params.get('end_date') || '2012-10-31';

        document.getElementById('store-badge').innerText = `Store ID: #${storeId}`;
        document.getElementById('date-badge').innerText = `${startDate} to ${endDate}`;

        try {
            const response = await fetch(`/api/store/details?store_id=${storeId}&sort_dir=${sortDir}&start_date=${startDate}&end_date=${endDate}`);
            if (!response.ok) throw new Error("API failed");
            
            const result = await response.json();
            if(result.status === 'success') {
                const depts = result.data.all_departments;
                const container = document.getElementById('all-dept-container');
                
                if (!depts || depts.length === 0) {
                    container.innerHTML = `<div class="col-span-full text-center text-red-500 font-bold p-10 bg-white rounded-xl border border-red-200">No departments found for this period.</div>`;
                    return;
                }

                container.innerHTML = depts.map(dept => {
                    let statusColor = dept.status === 'Needs Action' || dept.total_sales.includes('K') ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700';
                    let iconColor = dept.status === 'Needs Action' || dept.total_sales.includes('K') ? 'bg-amber-50 text-amber-600' : 'bg-blue-50 text-blue-600';

                    return `
                    <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-md hover:border-[#0284c7] transition-all group">
                        <div class="flex justify-between items-start mb-4">
                        <div class="p-3 ${iconColor} rounded-lg group-hover:scale-110 transition-transform"><span class="material-symbols-outlined">category</span></div>
                        <span class="${statusColor} px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">${dept.status || 'Active'}</span>
                        </div>
                        <h4 class="text-sm text-gray-500 uppercase font-bold tracking-wide">${dept.dept_name}</h4>
                        <div class="text-3xl font-bold text-gray-900 my-2">${dept.total_sales}</div>
                        <div class="text-gray-500 text-sm font-semibold flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">monitoring</span> Avg: ${dept.avg_weekly}
                        </div>
                    </div>`;
                }).join('');
            }
        } catch (err) {
            console.error("Error fetching all departments:", err);
        }
    }

    document.addEventListener('DOMContentLoaded', loadAllDepartments);
    function logout() { localStorage.removeItem('userRole'); localStorage.removeItem('storeId'); window.location.href = '/login'; }
  </script>
</body>
</html>