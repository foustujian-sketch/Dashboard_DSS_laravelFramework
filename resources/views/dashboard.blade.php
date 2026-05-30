<!DOCTYPE html>
<html class="light" lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>NEXUS Retail BI | Super Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "tertiary-fixed": "#f0dbff", "on-surface": "#161c27", "surface-container-highest": "#dde2f3", "surface-container-lowest": "#ffffff",
            "on-primary-fixed": "#001c3a", "on-secondary-container": "#6c5000", "secondary-fixed": "#ffdf9f", "outline-variant": "#c2c6d2",
            "on-primary-container": "#ffffff", "background": "#f9f9ff", "surface-dim": "#d4daea", "tertiary": "#4e0089",
            "error-container": "#ffdad6", "surface-tint": "#0284c7", "primary-fixed": "#d4e3ff", "surface-container-low": "#f1f3ff",
            "on-primary-fixed-variant": "#004786", "on-secondary-fixed-variant": "#5b4300", "surface-container": "#e8eeff",
            "on-surface-variant": "#424750", "surface-container-high": "#e3e8f9", "inverse-primary": "#a6c8ff", "on-background": "#161c27",
            "error": "#ba1a1a", "on-tertiary": "#ffffff", "primary": "#0284c7", "surface-bright": "#f9f9ff", "inverse-on-surface": "#ecf0ff",
            "on-error-container": "#93000a", "on-secondary-fixed": "#261a00", "secondary-fixed-dim": "#f9bd19", "on-primary": "#ffffff",
            "secondary-container": "#fcc01d", "primary-container": "#004b8d", "surface": "#f9f9ff", "outline": "#727782",
            "on-error": "#ffffff", "on-tertiary-fixed-variant": "#63239c", "tertiary-fixed-dim": "#ddb8ff", "on-tertiary-container": "#d5a8ff",
            "secondary": "#795900", "surface-variant": "#dde2f3", "inverse-surface": "#0284c7", "on-secondary": "#ffffff",
            "on-tertiary-fixed": "#2c0051", "primary-fixed-dim": "#a6c8ff", "tertiary-container": "#6728a1"
          },
          spacing: { "xl": "32px", "gutter": "16px", "base": "8px", "lg": "24px", "margin-desktop": "32px", "margin-mobile": "16px", "md": "16px", "sm": "12px", "xs": "4px" },
          fontFamily: { "headline-lg": ["Inter"], "body-md": ["Inter"], "title-md": ["Inter"], "body-lg": ["Inter"], "headline-lg-mobile": ["Inter"], "label-sm": ["Inter"], "data-table": ["Inter"], "display-lg": ["Inter"] },
          fontSize: { "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}], "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}], "title-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}], "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}], "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}], "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}], "data-table": ["13px", {"lineHeight": "18px", "fontWeight": "500"}], "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}] }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Inter', sans-serif; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    .trend-up { color: #10b981; }
    .trend-down { color: #ef4444; }
    .chart-container { position: relative; height: 300px; width: 100%; }
    .sidebar-scroll::-webkit-scrollbar { width: 4px; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }
  </style>
</head>
<body class="bg-background text-on-surface">

<aside class="fixed left-0 top-0 h-full w-[280px] bg-[#0284c7] flex flex-col py-8 z-50 shadow-md">
  <div class="px-8 mb-10">
    <h1 class="text-2xl font-bold text-white leading-tight">NEXUS <br><span class="text-[#fcc01d]">Retail BI</span></h1>
  </div>
  
  <nav class="flex-1 overflow-y-auto">
    <p class="px-8 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3">Analytics & Monitoring</p>
    
    <a href="/dashboard" class="flex items-center gap-4 px-8 py-3 bg-[#004b8d] text-white border-l-4 border-[#fcc01d] transition-all">
      <span class="material-symbols-outlined text-xl">dashboard</span>
      <span class="font-semibold text-sm">Global Overview</span>
    </a>

    <a href="/macro" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all">
      <span class="material-symbols-outlined text-xl">public</span>
      <span class="font-semibold text-sm">Macro Analytics</span>
    </a>

    <p class="px-8 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3 mt-8">Data Management</p>
    
    <a href="/stores" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all">
      <span class="material-symbols-outlined text-xl">store</span>
      <span class="font-semibold text-sm">Store Management</span>
    </a>

    <a href="/users" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all">
      <span class="material-symbols-outlined text-xl">group</span>
      <span class="font-semibold text-sm">User Management</span>
    </a>

    <a href="/campaign" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all">
      <span class="material-symbols-outlined text-xl">campaign</span>
      <span class="font-semibold text-sm">Campaign Control</span>
    </a>
  </nav>

  <div class="mt-auto px-8 pt-6 border-t border-white/10">
    <button onclick="logout()" class="flex items-center justify-center gap-2 w-full bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-800 transition-colors font-semibold text-sm shadow-sm">
      <span class="material-symbols-outlined text-[18px]">logout</span>
      <span>Sign Out</span>
    </button>
  </div>
</aside>

  <main class="ml-[280px] min-h-screen">
    <div class="p-margin-desktop space-y-lg pt-12">
      
      <div class="flex justify-between items-end mb-8">
        <div>
          <p class="text-label-sm font-label-sm text-primary uppercase tracking-widest mb-1">Helicopter View</p>
          <h2 class="font-headline-lg text-headline-lg text-on-surface">Global Executive Overview</h2>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-gutter mb-8">
        <div class="bg-white p-lg rounded-xl shadow-sm border border-outline-variant flex flex-col justify-center h-32">
          <div class="flex justify-between items-start mb-2">
            <p class="text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Total National Revenue</p>
            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">payments</span>
          </div>
          <p id="kpi-revenue" class="font-headline-lg text-headline-lg text-on-surface">Loading...</p>
          <div id="kpi-revenue-change" class="flex items-center gap-1 text-xs font-medium mt-1"></div>
        </div>

        <div class="bg-white p-lg rounded-xl shadow-sm border border-outline-variant flex flex-col justify-center h-32">
          <div class="flex justify-between items-start mb-2">
            <p class="text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Active Stores</p>
            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">store</span>
          </div>
          <p id="kpi-stores" class="font-headline-lg text-headline-lg text-on-surface">Loading...</p>
          <div class="flex items-center gap-1 text-xs font-medium mt-1 text-green-600">
            <span class="material-symbols-outlined text-[14px]">check_circle</span>
            Stable
          </div>
        </div>

        <div class="bg-white p-lg rounded-xl shadow-sm border border-outline-variant flex flex-col justify-center h-32">
          <div class="flex justify-between items-start mb-2">
            <p class="text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Average Weekly Sales</p>
            <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">analytics</span>
          </div>
          <p id="kpi-avg-sales" class="font-headline-lg text-headline-lg text-on-surface">Loading...</p>
          <div id="kpi-avg-sales-change" class="flex items-center gap-1 text-xs font-medium mt-1"></div>
        </div>

        <div class="bg-primary p-lg rounded-xl shadow-md border-none flex flex-col justify-center h-32 text-white">
          <div class="flex justify-between items-start mb-2">
            <p class="text-label-sm font-label-sm text-primary-fixed-dim uppercase tracking-wider opacity-80">System Health</p>
            <span class="material-symbols-outlined text-secondary-container" style="font-variation-settings: 'FILL' 1;">dns</span>
          </div>
          <p class="font-headline-lg text-headline-lg text-white">Secure</p>
        </div>
      </div>

      <div class="grid grid-cols-12 gap-gutter">
        <div class="col-span-12 lg:col-span-8 bg-white p-lg rounded-xl shadow-sm border border-outline-variant">
          <div class="flex flex-col xl:flex-row xl:justify-between xl:items-start mb-xl gap-4">
            <div>
              <h3 class="font-title-md text-title-md text-on-surface">Monthly Sales Trends</h3>
              <p class="text-body-md text-on-surface-variant">Real-time national revenue tracking</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-2">
              <span class="text-xs text-on-surface-variant font-bold uppercase">From</span>
              <input type="date" id="filter-start" value="2012-01-01" class="bg-surface-container-low border border-outline-variant text-sm font-semibold rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-primary outline-none shadow-sm text-on-surface">
              
              <span class="text-xs text-on-surface-variant font-bold uppercase ml-2">To</span>
              <input type="date" id="filter-end" value="2012-10-31" class="bg-surface-container-low border border-outline-variant text-sm font-semibold rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-primary outline-none shadow-sm text-on-surface">
              
              <button id="btn-apply-filter" class="bg-primary text-white px-3 py-1.5 rounded-lg text-sm font-bold shadow-sm hover:bg-primary-container transition ml-2">Apply</button>
            </div>
          </div>
          
          <div id="monthly-chart-container" class="chart-container flex items-end justify-between px-md pb-xs h-64 border-b border-surface-variant gap-2 overflow-x-auto sidebar-scroll">
            <div class="w-full h-full flex items-center justify-center text-outline font-medium animate-pulse">Loading chart data...</div>
          </div>
        </div>

        <div class="col-span-12 lg:col-span-4 flex flex-col gap-gutter">
          <div class="bg-white p-lg rounded-xl shadow-sm border border-outline-variant flex-1 flex flex-col">
            <div class="flex flex-col gap-2 mb-6">
              <div class="flex justify-between items-start">
                <h3 class="font-title-md text-title-md text-on-surface">Top Performing Stores</h3>
                
                <select id="store-type-filter" class="appearance-none bg-gray-50 border border-gray-200 text-xs font-semibold rounded-lg pl-3 pr-8 py-1 focus:ring-2 focus:ring-primary focus:border-primary cursor-pointer">
                  <option value="all">All Types</option>
                  <option value="A">Type A Only</option>
                  <option value="B">Type B Only</option>
                  <option value="C">Type C Only</option>
                </select>
              </div>

              <div class="inline-flex flex-wrap gap-2 text-[10px] bg-surface-container-low px-2 py-1.5 rounded border border-outline-variant mt-1">
                <span class="text-on-surface-variant"><strong class="text-on-surface">Type A:</strong> Supercenters</span>
                <span class="text-on-surface-variant"><strong class="text-on-surface">Type B:</strong> Discount Stores</span>
                <span class="text-on-surface-variant"><strong class="text-on-surface">Type C:</strong> Neighborhood</span>
              </div>
            </div>

            <div id="top-stores-list" class="space-y-0 flex-1 overflow-y-auto pr-2 sidebar-scroll" style="max-height: 250px;">
              </div>
          </div>
        </div>
      </div>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const storeTypeFilter = document.getElementById('store-type-filter');
        const btnApplyFilter = document.getElementById('btn-apply-filter');
        
        let currentStoreType = 'all';

        function formatCurrency(value) {
            if (value >= 1000000) {
                return new Intl.NumberFormat('en-US', {
                    style: 'currency', currency: 'USD', maximumFractionDigits: 1
                }).format(value / 1000000) + 'M';
            } else if (value >= 1000) {
                return new Intl.NumberFormat('en-US', {
                    style: 'currency', currency: 'USD', maximumFractionDigits: 1
                }).format(value / 1000) + 'K';
            }
            return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(value);
        }

        function updateKPIs(kpis) {
            document.getElementById('kpi-revenue').textContent = formatCurrency(kpis.total_revenue);
            const revenueChangeElement = document.getElementById('kpi-revenue-change');
            revenueChangeElement.innerHTML = `
                <span class="material-symbols-outlined text-[14px] ${kpis.total_revenue_change >= 0 ? 'text-green-600' : 'text-red-600'}">
                    ${kpis.total_revenue_change >= 0 ? 'trending_up' : 'trending_down'}
                </span>
                <span class="${kpis.total_revenue_change >= 0 ? 'text-green-600' : 'text-red-600'}">
                    ${kpis.total_revenue_change.toFixed(1)}%
                </span>
                <span class="text-outline font-normal ml-1">vs. prev year</span>
            `;

            document.getElementById('kpi-stores').textContent = kpis.active_stores;

            document.getElementById('kpi-avg-sales').textContent = formatCurrency(kpis.avg_weekly_sales);
            const avgSalesChangeElement = document.getElementById('kpi-avg-sales-change');
            avgSalesChangeElement.innerHTML = `
                <span class="material-symbols-outlined text-[14px] ${kpis.avg_weekly_sales_change >= 0 ? 'text-green-600' : 'text-red-600'}">
                    ${kpis.avg_weekly_sales_change >= 0 ? 'trending_up' : 'trending_down'}
                </span>
                <span class="${kpis.avg_weekly_sales_change >= 0 ? 'text-green-600' : 'text-red-600'}">
                    ${kpis.avg_weekly_sales_change.toFixed(1)}%
                </span>
                <span class="text-outline font-normal ml-1">vs. prev year</span>
            `;
        }

function updateMonthlyTrends(trends) {
            const chartContainer = document.getElementById('monthly-chart-container');
            chartContainer.innerHTML = ''; 

            if (trends.length === 0) {
                chartContainer.innerHTML = '<div class="w-full h-full flex items-center justify-center text-gray-400 font-medium">No data available for this timeframe.</div>';
                return;
            }
            
            // PERBAIKAN 1: Container utama diubah menjadi 'block' agar scroll-x berfungsi sempurna tanpa memotong sisi kiri
            chartContainer.className = 'chart-container block w-full overflow-x-auto sidebar-scroll border-b border-gray-100 pt-14 pb-4 h-64';

            const maxSales = Math.max(...trends.map(t => t.sales || t.total_sales));

            // PERBAIKAN 2: Kita buat bungkus dalam (Inner Wrapper). 
            // min-w-max memastikan lebarnya sesuai isi, mx-auto membuatnya ke tengah jika isinya sedikit, dan px-8 memberi ruang agar pinggirnya tidak mepet.
            let innerHtml = '<div class="flex items-end justify-center min-w-max h-full gap-4 sm:gap-8 px-8 mx-auto">';

            trends.forEach(item => {
                const salesValue = item.sales || item.total_sales;
                const heightPct = Math.max((salesValue / maxSales) * 100, 5); 
                const salesFormatted = formatCurrency(salesValue);
                const monthName = item.month || item.month_name;

                innerHtml += `
                <div class="flex flex-col items-center justify-end h-full group relative cursor-pointer min-w-[40px] md:min-w-[60px]">
                    
                    <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-20 pointer-events-none flex flex-col items-center">
                        <div class="bg-gray-900 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-xl whitespace-nowrap">
                            ${salesFormatted}
                        </div>
                        <div class="w-0 h-0 border-l-[6px] border-l-transparent border-r-[6px] border-r-transparent border-t-[6px] border-t-gray-900"></div>
                    </div>

                    <div class="w-full bg-gradient-to-t from-blue-300 to-[#0284c7]/60 rounded-t-md transition-all duration-300 group-hover:from-blue-400 group-hover:to-[#0284c7] group-hover:shadow-[0_0_15px_rgba(2,132,199,0.5)]" style="height: ${heightPct}%"></div>
                    
                    <span class="text-[10px] md:text-xs font-bold text-gray-400 mt-3 whitespace-nowrap group-hover:text-[#0284c7] transition-colors">${monthName}</span>
                </div>
                `;
            });

            innerHtml += '</div>';
            chartContainer.innerHTML = innerHtml; // Masukkan bungkus dalam ke container utama
        }
        function updateTopStores(topStores) {
            const topStoresContainer = document.getElementById('top-stores-list');
            if (!topStoresContainer) return;

            topStoresContainer.innerHTML = '';
            if (topStores.length === 0) {
                topStoresContainer.innerHTML = '<p class="text-on-surface-variant text-sm mt-4">No top stores data available for this filter.</p>';
                return;
            }

            const maxTopStoreRevenue = Math.max(...topStores.map(store => store.revenue));

            topStores.forEach((store, index) => {
                const storeRevenueFormatted = formatCurrency(store.revenue);
                const rankNumber = String(index + 1).padStart(2, '0');
                const barWidth = (store.revenue / maxTopStoreRevenue) * 100;
                
                const itemHtml = `
                    <div class="flex items-center gap-md py-4 border-b border-surface-variant/60 last:border-0">
                      <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center font-bold text-primary">${rankNumber}</div>
                      <div class="flex-1">
                        <div class="flex justify-between mb-2">
                          <span class="text-body-md font-bold text-on-surface">${store.name}</span>
                          <span class="text-label-sm font-bold text-primary">${storeRevenueFormatted}</span>
                        </div>
                        <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
                          <div class="bg-primary h-full" style="width: ${barWidth}%"></div>
                        </div>
                      </div>
                    </div>
                `;
                topStoresContainer.insertAdjacentHTML('beforeend', itemHtml);
            });
        }

        async function fetchData() {
            const chartContainer = document.getElementById('monthly-chart-container');
            chartContainer.innerHTML = '<div class="w-full h-full flex items-center justify-center text-outline font-medium animate-pulse">Loading data...</div>';

            // Ambil value dari input date
            const startDate = document.getElementById('filter-start').value;
            const endDate = document.getElementById('filter-end').value;

            try {
                // Fetch data menggunakan start_date dan end_date
                const response = await fetch(`/api/analytics/global-overview?start_date=${startDate}&end_date=${endDate}&store_type=${currentStoreType}`);
                const res = await response.json();

                if (res.status === 'success') {
                    updateKPIs(res.data.kpis);
                    updateMonthlyTrends(res.data.monthly_trends);
                    updateTopStores(res.data.top_stores);
                } else {
                    console.error('Failed to fetch data:', res.message);
                    chartContainer.innerHTML = '<div class="w-full h-full flex items-center justify-center text-red-600 font-medium">Error loading data.</div>';
                }
            } catch (error) {
                console.error('Error fetching dynamic components:', error);
                chartContainer.innerHTML = '<div class="w-full h-full flex items-center justify-center text-red-600 font-medium">Network error or server issue.</div>';
            }
        }

        fetchData(); // Load awal

        // Trigger fetch saat tombol Apply di klik
        if(btnApplyFilter) {
            btnApplyFilter.addEventListener('click', function(e) {
                fetchData();
            });
        }

        // Trigger fetch saat tipe toko diubah
        if(storeTypeFilter) {
            storeTypeFilter.addEventListener('change', function(e) {
                currentStoreType = e.target.value;
                fetchData();
            });
        }
    });

    function logout() {
      localStorage.removeItem('userRole');
      window.location.href = '/login'; 
    }
  </script>
</body>
</html>