<!DOCTYPE html>
<html class="light" lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>NEXUS Retail BI | Store Management</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  
  <style>
    body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; color: #161c27; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.4); }
  </style>
</head>
<body class="flex h-screen overflow-hidden antialiased">

  <aside class="fixed left-0 top-0 h-full w-[280px] bg-[#0284c7] flex flex-col py-8 z-50 shadow-md">
    <div class="px-8 mb-10">
      <h1 class="text-2xl font-bold text-white leading-tight">NEXUS <br><span class="text-[#fcc01d]">Retail BI</span></h1>
    </div>
    
    <nav class="flex-1 overflow-y-auto">
      <p class="px-8 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3">Analytics & Monitoring</p>
      <a href="/dashboard" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">dashboard</span><span class="font-semibold text-sm">Global Overview</span></a>
      <a href="/macro" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">public</span><span class="font-semibold text-sm">Macro Analytics</span></a>

      <p class="px-8 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3 mt-8">Data Management</p>
      <a href="/stores" class="flex items-center gap-4 px-8 py-3 bg-[#004b8d] text-white border-l-4 border-[#fcc01d] transition-all"><span class="material-symbols-outlined text-xl">store</span><span class="font-semibold text-sm">Store Management</span></a>
      <a href="/users" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">group</span><span class="font-semibold text-sm">User Management</span></a>
      <a href="/campaign" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all"><span class="material-symbols-outlined text-xl">campaign</span><span class="font-semibold text-sm">Campaign Control</span></a>
    </nav>

    <div class="mt-auto px-8 pt-6 border-t border-white/10">
      <div class="flex flex-col gap-3">
        <button onclick="logout()" class="flex items-center justify-center gap-2 w-full bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-800 transition-colors font-semibold text-sm shadow-sm">
          <span class="material-symbols-outlined text-[18px]">logout</span><span>Sign Out</span>
        </button>
      </div>
    </div>
  </aside>

  <main class="flex-1 ml-[280px] h-full overflow-y-auto flex flex-col bg-gray-50 relative">
    
    <div class="p-8">
      <div class="max-w-[1400px] mx-auto space-y-6">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 pt-4">
          <div>
            <div class="flex items-center gap-2 mb-1">
              <a href="#" class="text-[#0284c7] hover:underline text-sm font-semibold">Store Directory</a>
              <span class="text-gray-400 text-sm">/</span>
              <span class="text-gray-500 text-sm">Details</span>
            </div>
            <h2 class="text-[28px] font-bold text-gray-900 mb-1" id="ui-store-title">Store Performance</h2>
            <p class="text-sm text-gray-500" id="ui-store-subtitle">Data synced up to: Loading...</p>
          </div>
          
          <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-gray-200 shadow-sm hover:shadow transition-shadow">
              <span class="material-symbols-outlined text-[18px] text-[#0284c7]">store</span>
              <select id="store-selector" onchange="loadStoreData()" class="bg-transparent border-none text-[#0284c7] font-bold text-sm focus:ring-0 cursor-pointer outline-none p-0 pr-6">
                </select>
            </div>

            <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#E6F4EA] text-[#137333] font-semibold text-sm border border-[#CEEAD6] shadow-sm">
              <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
              Store Operational
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
          <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
              <h3 class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Latest Weekly Revenue</h3>
              <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-[#0284c7]">
                <span class="material-symbols-outlined text-[18px]">attach_money</span>
              </div>
            </div>
            <div>
              <div class="text-[28px] font-bold text-gray-900 leading-none mb-2" id="kpi-revenue">...</div>
              <div class="flex items-center gap-1 text-xs font-medium" id="kpi-revenue-lift-container">
                <span class="material-symbols-outlined text-[14px]" id="kpi-revenue-icon">trending_up</span>
                <span id="kpi-revenue-lift">0%</span> <span class="text-gray-400 font-normal ml-1">vs prev week</span>
              </div>
            </div>
          </div>
          
          <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
              <h3 class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Active Departments</h3>
              <div class="w-8 h-8 rounded-full bg-green-50 flex items-center justify-center text-[#137333]">
                <span class="material-symbols-outlined text-[18px]">category</span>
              </div>
            </div>
            <div>
              <div class="text-[28px] font-bold text-gray-900 leading-none mb-2" id="kpi-depts">...</div>
              <div class="flex items-center gap-1 text-xs font-medium text-[#137333]">
                <span class="material-symbols-outlined text-[14px]">check_circle</span> Operational
              </div>
            </div>
          </div>
          
          <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
              <h3 class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Local Temperature</h3>
              <div class="w-8 h-8 rounded-full bg-orange-50 flex items-center justify-center text-orange-600">
                <span class="material-symbols-outlined text-[18px]">thermostat</span>
              </div>
            </div>
            <div>
              <div class="text-[28px] font-bold text-gray-900 leading-none mb-2" id="kpi-temp">...</div>
              <div class="flex items-center gap-1 text-xs font-medium text-orange-600">
                <span class="material-symbols-outlined text-[14px]">wb_sunny</span> Recorded Data
              </div>
            </div>
          </div>
          
          <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
              <h3 class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Unemployment Rate</h3>
              <div class="w-8 h-8 rounded-full bg-purple-50 flex items-center justify-center text-purple-700">
                <span class="material-symbols-outlined text-[18px]">work_off</span>
              </div>
            </div>
            <div>
              <div class="text-[28px] font-bold text-gray-900 leading-none mb-2" id="kpi-unemployment">...</div>
              <div class="flex items-center gap-1 text-xs font-medium text-gray-500">
                <span class="material-symbols-outlined text-[14px]">public</span> Local Economy
              </div>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
          
          <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
              <div>
                <h3 class="text-[16px] font-bold text-gray-900">Departments Performance</h3>
                <p class="text-sm text-gray-500 mt-1">All-time revenue leaders for this location</p>
              </div>
              <div class="flex items-center gap-2">
                <span class="text-sm text-gray-500 font-semibold">Sort:</span>
                <select id="sort-selector" onchange="loadStoreData()" class="bg-gray-50 border border-gray-200 text-sm font-semibold text-gray-700 rounded-lg px-3 py-1.5 focus:ring-1 focus:ring-blue-500 cursor-pointer outline-none shadow-sm">
                  <option value="desc">Highest Sales (DESC)</option>
                  <option value="asc">Lowest Sales (ASC)</option>
                </select>
              </div>
            </div>
            <div class="overflow-x-auto flex-1">
              <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-[11px] text-gray-500 uppercase tracking-wider border-b border-gray-200 font-semibold">
                  <tr>
                    <th class="px-6 py-3">Department</th>
                    <th class="px-6 py-3">Avg Weekly Sales</th>
                    <th class="px-6 py-3 text-right">Total Historical Sales</th>
                    <th class="px-6 py-3 text-center">Status</th>
                  </tr>
                </thead>
                <tbody class="text-sm text-gray-900 divide-y divide-gray-100" id="dept-table">
                  <tr><td colspan="4" class="text-center py-6 text-gray-400">Loading Data...</td></tr>
                </tbody>
              </table>
            </div>
            <div class="bg-gray-50 border-t border-gray-200 p-3 flex justify-center">
              <button id="btn-see-more" onclick="toggleSeeMore()" class="hidden text-sm font-semibold text-[#0284c7] hover:underline">
                See More Departments
              </button>
            </div>
          </div>

          <div class="lg:col-span-1 bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col h-full">
            <div class="p-6 border-b border-gray-100">
              <h3 class="text-[16px] font-bold text-gray-900">Store Information</h3>
              <p class="text-sm text-gray-500 mt-1">Branch configuration details</p>
            </div>
            <div class="p-6 flex flex-col gap-4 flex-1">
              <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <span class="text-sm text-gray-500">Store ID</span>
                <span class="text-sm font-bold text-gray-900" id="info-id">...</span>
              </div>
              <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <span class="text-sm text-gray-500">Classification</span>
                <span class="text-sm font-bold text-[#0284c7] bg-blue-50 px-2 py-1 rounded" id="info-type">...</span>
              </div>
              <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <span class="text-sm text-gray-500">Building Size</span>
                <span class="text-sm font-semibold text-gray-900" id="info-size">...</span>
              </div>
              
              <div class="mt-auto pt-4">
                <button onclick="openEditStoreModal()" class="w-full bg-gray-50 border border-gray-200 text-gray-700 py-2.5 rounded-lg text-sm font-semibold hover:bg-gray-100 hover:border-gray-300 hover:shadow-sm transition-all flex items-center justify-center gap-2">
                  <span class="material-symbols-outlined text-[18px]">edit</span> Edit Details
                </button>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
  </main>

  <div id="editStoreModal" class="fixed inset-0 bg-black/50 z-[100] hidden flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
        <h3 class="text-lg font-bold text-gray-900">Edit Store Information</h3>
        <button type="button" onclick="closeStoreModal()" class="text-gray-400 hover:text-gray-900">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>
      <form class="p-6 space-y-4" onsubmit="event.preventDefault(); saveStoreDetails();">
        <div>
          <label class="block text-sm font-semibold text-gray-900 mb-1">Store ID</label>
          <input type="text" id="editStoreId" class="w-full bg-gray-100 border border-gray-300 rounded-lg px-3 py-2 text-gray-500" disabled>
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-900 mb-1">Classification Type</label>
          <select id="editStoreType" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#0284c7] focus:border-[#0284c7]" required>
            <option value="A">Type A (Supercenter)</option>
            <option value="B">Type B (Discount Store)</option>
            <option value="C">Type C (Neighborhood Market)</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-900 mb-1">Building Size (Sq Ft)</label>
          <input type="number" id="editStoreSize" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#0284c7] focus:border-[#0284c7]" required>
        </div>
        <div class="pt-4 flex justify-end gap-3">
          <button type="button" onclick="closeStoreModal()" class="px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-semibold bg-[#0284c7] text-white hover:bg-blue-800 rounded-lg transition-colors">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
  
  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    let allDepartmentsData = [];
    let isShowingAll = false;

    document.addEventListener('DOMContentLoaded', function() {
        const selector = document.getElementById('store-selector');
        for(let i = 1; i <= 45; i++) {
            const opt = document.createElement('option');
            opt.value = i;
            opt.innerHTML = `Store #${i}`;
            if(i === 1) opt.selected = true; 
            selector.appendChild(opt);
        }
        
        loadStoreData(); 
    });

    function loadStoreData() {
        const storeId = document.getElementById('store-selector').value;
        const sortDir = document.getElementById('sort-selector').value;
        document.body.style.opacity = '0.7';
        isShowingAll = false; 

        fetch(`/api/analytics/store-details?store_id=${storeId}&sort_dir=${sortDir}`)
            .then(res => res.json())
            .then(response => {
                document.body.style.opacity = '1';
                if(response.status === 'success') {
                    const data = response.data;
                    const kpi = data.kpis;
                    const info = data.store_info;

                    document.getElementById('ui-store-title').textContent = `Store #${info.id} Performance`;
                    document.getElementById('ui-store-subtitle').textContent = `Data synced up to: ${kpi.latest_date}`;

                    document.getElementById('kpi-revenue').textContent = '$' + (kpi.latest_revenue / 1000).toFixed(1) + 'K';
                    document.getElementById('kpi-depts').textContent = kpi.active_depts;
                    document.getElementById('kpi-temp').textContent = kpi.temperature + ' °F';
                    document.getElementById('kpi-unemployment').textContent = kpi.unemployment + '%';

                    const liftEl = document.getElementById('kpi-revenue-lift');
                    const liftIcon = document.getElementById('kpi-revenue-icon');
                    const liftContainer = document.getElementById('kpi-revenue-lift-container');
                    
                    liftEl.textContent = (kpi.revenue_lift > 0 ? '+' : '') + kpi.revenue_lift + '%';
                    if(kpi.revenue_lift >= 0) {
                        liftContainer.className = "flex items-center gap-1 text-xs font-medium text-[#137333]";
                        liftIcon.textContent = "trending_up";
                    } else {
                        liftContainer.className = "flex items-center gap-1 text-xs font-medium text-red-600";
                        liftIcon.textContent = "trending_down";
                    }

                    document.getElementById('info-id').textContent = `#00${info.id}`;
                    document.getElementById('info-type').textContent = `Type ${info.type}`;
                    document.getElementById('info-size').textContent = info.size;

                    allDepartmentsData = data.all_departments;
                    renderDepartmentsTable();

                } else {
                    alert("Error dari Server: " + response.message);
                }
            })
            .catch(err => {
                document.body.style.opacity = '1';
                console.error("Fetch Error:", err);
            });
    }

    function renderDepartmentsTable() {
        const tbody = document.getElementById('dept-table');
        const seeMoreBtn = document.getElementById('btn-see-more');
        tbody.innerHTML = '';

        if (allDepartmentsData.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center py-6 text-gray-400">No departments found</td></tr>';
            seeMoreBtn.style.display = 'none';
            return;
        }

        const limit = isShowingAll ? allDepartmentsData.length : 4;
        const departmentsToShow = allDepartmentsData.slice(0, limit);

        departmentsToShow.forEach(dept => {
            const isTop = parseFloat(dept.total_sales.replace(/[^0-9.]/g, '')) > 5;
            const statusStyle = isTop ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
            const statusText = isTop ? 'Top Tier' : 'Standard';

            tbody.insertAdjacentHTML('beforeend', `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-bold text-gray-800">${dept.dept_name}</td>
                    <td class="px-6 py-4 text-gray-600">${dept.avg_weekly}</td>
                    <td class="px-6 py-4 text-right font-bold text-[#137333]">${dept.total_sales}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-block px-2.5 py-1 ${statusStyle} rounded-md text-[10px] font-bold uppercase">${statusText}</span>
                    </td>
                </tr>
            `);
        });

        if (allDepartmentsData.length > 4) {
            seeMoreBtn.style.display = 'block';
            seeMoreBtn.textContent = isShowingAll ? 'Show Less' : `See All ${allDepartmentsData.length} Departments`;
        } else {
            seeMoreBtn.style.display = 'none';
        }
    }

    function toggleSeeMore() {
        isShowingAll = !isShowingAll;
        renderDepartmentsTable();
    }

    function openEditStoreModal() {
        const storeId = document.getElementById('store-selector').value;
        const currentType = document.getElementById('info-type').textContent.replace('Type ', '');
        const currentSize = document.getElementById('info-size').textContent.replace(' Sq Ft', '').replace(/,/g, '');

        document.getElementById('editStoreId').value = `Store #${storeId}`;
        document.getElementById('editStoreType').value = currentType;
        document.getElementById('editStoreSize').value = currentSize;

        document.getElementById('editStoreModal').classList.remove('hidden');
    }

    function closeStoreModal() {
        document.getElementById('editStoreModal').classList.add('hidden');
    }

    function saveStoreDetails() {
        const storeIdStr = document.getElementById('editStoreId').value;
        const storeId = storeIdStr.replace('Store #', '');
        
        const payload = {
            type: document.getElementById('editStoreType').value,
            size: document.getElementById('editStoreSize').value
        };

        fetch(`/api/analytics/store-details/${storeId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(response => {
            if (response.status === 'success') {
                closeStoreModal();
                alert(response.message);
                loadStoreData(); 
            } else {
                alert('Error: ' + response.message);
            }
        })
        .catch(err => console.error("Error updating store:", err));
    }

    function logout() {
      localStorage.removeItem('userRole');
      localStorage.removeItem('storeId');
      window.location.href = '/login'; 
    }
  </script>
</body>
</html>