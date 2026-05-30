<!DOCTYPE html>
<html class="light" lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <title>NEXUS Retail BI | User Management</title>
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
  
  <nav class="flex-1 overflow-y-auto">
    <p class="px-8 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3">Analytics & Monitoring</p>
    <a href="/dashboard" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all">
      <span class="material-symbols-outlined text-xl">dashboard</span><span class="font-semibold text-sm">Global Overview</span>
    </a>
    <a href="/macro" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all">
      <span class="material-symbols-outlined text-xl">public</span><span class="font-semibold text-sm">Macro Analytics</span>
    </a>

    <p class="px-8 text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3 mt-8">Data Management</p>
    <a href="/stores" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all">
      <span class="material-symbols-outlined text-xl">store</span><span class="font-semibold text-sm">Store Management</span>
    </a>
    <a href="/users" class="flex items-center gap-4 px-8 py-3 bg-[#004b8d] text-white border-l-4 border-[#fcc01d] transition-all">
      <span class="material-symbols-outlined text-xl">group</span><span class="font-semibold text-sm">User Management</span>
    </a>
    <a href="/campaign" class="flex items-center gap-4 px-8 py-3 text-white opacity-70 hover:bg-white/10 hover:opacity-100 transition-all">
      <span class="material-symbols-outlined text-xl">campaign</span><span class="font-semibold text-sm">Campaign Control</span>
    </a>
  </nav>

  <div class="mt-auto px-8 pt-6 border-t border-white/10">
    <div class="flex items-center gap-3 mb-6">
      <div class="w-10 h-10 rounded-full bg-[#fcc01d] flex items-center justify-center text-[#004b8d] font-bold text-lg shadow-sm">SA</div>
      <div>
        <p class="text-white font-bold text-sm">Super Admin</p>
        <p class="text-white/60 text-[10px] uppercase tracking-wide">Executive Access</p>
      </div>
    </div>
    
    <div class="flex flex-col gap-3">
      <button onclick="logout()" class="flex items-center justify-center gap-2 w-full bg-red-600 text-white px-4 py-2.5 rounded-lg hover:bg-red-800 transition-colors font-semibold text-sm shadow-sm">
        <span class="material-symbols-outlined text-[18px]">logout</span><span>Sign Out</span>
      </button>
    </div>
  </div>
</aside>

<main class="flex-1 ml-[280px] h-full overflow-y-auto flex flex-col bg-background relative">
  
  <header class="flex justify-between items-center w-full px-8 h-16 bg-white shadow-sm sticky top-0 z-40">
    <div class="flex-1 max-w-2xl relative flex items-center">
      <span class="material-symbols-outlined absolute left-3 text-gray-400">search</span>
      <input class="w-full bg-gray-50 border border-gray-200 text-sm rounded-full py-2 pl-10 pr-4 focus:outline-none focus:ring-1 focus:ring-blue-500 transition-all" placeholder="Search systems or users..." type="text"/>
    </div>
  </header>

  <div class="p-8 space-y-8 flex-1 max-w-7xl mx-auto w-full">
    <section class="space-y-6">
      
      <div class="flex justify-between items-end mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900 mb-1">User Management</h1>
          <p class="text-sm text-gray-500">Manage global administrative access and store manager profiles.</p>
        </div>
        <button onclick="openModal()" class="flex items-center gap-2 bg-[#0284c7] text-white px-4 py-2 rounded-lg shadow-sm hover:bg-blue-800 transition-all text-sm font-semibold">
          <span class="material-symbols-outlined text-[18px]">add</span>
          Create New Account
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex flex-col justify-between h-[120px]">
          <div class="flex justify-between items-start">
            <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold">Total Accounts</p>
            <div class="p-1.5 bg-blue-50 rounded-full text-[#0284c7] flex items-center justify-center">
              <span class="material-symbols-outlined text-[16px]">group</span>
            </div>
          </div>
          <div>
            <p id="kpi-total" class="text-[28px] font-bold text-gray-900 leading-none mb-1">0</p>
            <p class="text-[12px] text-gray-500 font-medium">Registered in System</p>
          </div>
        </div>
        
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex flex-col justify-between h-[120px]">
          <div class="flex justify-between items-start">
            <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold">Branch Admins</p>
            <div class="p-1.5 bg-green-50 rounded-full text-green-700 flex items-center justify-center">
              <span class="material-symbols-outlined text-[16px]">storefront</span>
            </div>
          </div>
          <div>
            <p id="kpi-admins" class="text-[28px] font-bold text-gray-900 leading-none mb-1">0</p>
            <p class="text-[12px] text-green-600 flex items-center gap-1 font-medium"><span class="material-symbols-outlined text-[14px]">check_circle</span> Store Managers</p>
          </div>
        </div>
        
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex flex-col justify-between h-[120px]">
          <div class="flex justify-between items-start">
            <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold">Unassigned Stores</p>
            <div class="p-1.5 bg-orange-50 rounded-full text-orange-600 flex items-center justify-center">
              <span class="material-symbols-outlined text-[16px]">domain_disabled</span>
            </div>
          </div>
          <div>
            <p id="kpi-unassigned" class="text-[28px] font-bold text-gray-900 leading-none mb-1">45</p>
            <p class="text-[12px] text-orange-600 flex items-center gap-1 font-medium"><span class="material-symbols-outlined text-[14px]">warning</span> Needs Manager</p>
          </div>
        </div>
        
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex flex-col justify-between h-[120px]">
          <div class="flex justify-between items-start">
            <p class="text-[11px] text-gray-500 uppercase tracking-wider font-semibold">Super Admins</p>
            <div class="p-1.5 bg-purple-50 rounded-full text-purple-600 flex items-center justify-center">
              <span class="material-symbols-outlined text-[16px]">shield_person</span>
            </div>
          </div>
          <div>
            <p id="kpi-superadmins" class="text-[28px] font-bold text-gray-900 leading-none mb-1">0</p>
            <p class="text-[12px] text-purple-600 flex items-center gap-1 font-medium"><span class="material-symbols-outlined text-[14px]">verified_user</span> Executive Access</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-white">
          <h3 class="text-[16px] font-bold text-gray-900">Branch Managers Directory</h3>
        </div>
        
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-gray-50 text-gray-500 text-[11px] font-semibold uppercase tracking-wider border-b border-gray-200">
                <th class="px-6 py-3 whitespace-nowrap">Manager Name</th>
                <th class="px-6 py-3 whitespace-nowrap">Location / Branch</th>
                <th class="px-6 py-3 whitespace-nowrap">Access Level</th>
                <th class="px-6 py-3 whitespace-nowrap">Status</th>
                <th class="px-6 py-3 text-right whitespace-nowrap">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-800" id="usersTableBody">
              <tr><td colspan="5" class="text-center py-8 text-gray-400 animate-pulse">Loading User Data...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

    </section>
  </div>
</main>

<div id="userModal" class="fixed inset-0 bg-black/50 z-[100] hidden flex items-center justify-center">
  <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
      <h3 class="text-lg font-bold text-gray-900" id="modalTitle">Create New Account</h3>
      <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-900">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form class="p-6 space-y-4" onsubmit="event.preventDefault(); saveUser();">
      <input type="hidden" id="userId">
      <div>
        <label class="block text-sm font-semibold text-gray-900 mb-1">Name</label>
        <input type="text" id="userName" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#0284c7] focus:border-[#0284c7]" required>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-900 mb-1">Email</label>
        <input type="email" id="userEmail" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#0284c7] focus:border-[#0284c7]" required>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-900 mb-1">Password</label>
        <input type="password" id="userPassword" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#0284c7] focus:border-[#0284c7]" placeholder="Leave blank to keep unchanged">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-900 mb-1">Role</label>
        <select id="userRole" onchange="toggleStoreId()" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#0284c7] focus:border-[#0284c7]" required>
          <option value="superadmin">Super Admin</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div id="storeIdContainer" class="hidden">
        <label class="block text-sm font-semibold text-gray-900 mb-1">Store ID (1-45)</label>
        <input type="number" id="storeId" min="1" max="45" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 focus:ring-[#0284c7] focus:border-[#0284c7]">
        <p class="text-xs text-gray-500 mt-1">Required for Admin role</p>
      </div>
      <div class="pt-4 flex justify-end gap-3">
        <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">Cancel</button>
        <button type="submit" class="px-4 py-2 text-sm font-semibold bg-[#0284c7] text-white hover:bg-blue-800 rounded-lg transition-colors">Save User</button>
      </div>
    </form>
  </div>
</div>

<script>
  const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  document.addEventListener('DOMContentLoaded', function() {
      loadUsers(); 
  });

  function loadUsers() {
      fetch('/api/users')
          .then(res => res.json())
          .then(response => {
              if (response.status === 'success') {
                  const users = response.data;
                  const kpis = response.kpis;
                  
                  // Update Angka KPI Secara Dinamis
                  if(kpis) {
                      document.getElementById('kpi-total').textContent = kpis.total;
                      document.getElementById('kpi-admins').textContent = kpis.admins;
                      document.getElementById('kpi-unassigned').textContent = kpis.unassigned;
                      document.getElementById('kpi-superadmins').textContent = kpis.superadmins;
                  } else {
                      document.getElementById('kpi-total').textContent = users.length;
                  }

                  const tbody = document.getElementById('usersTableBody');
                  tbody.innerHTML = ''; 

                  if(users.length === 0) {
                      tbody.innerHTML = '<tr><td colspan="5" class="text-center py-8 text-gray-500">No users found. Create one!</td></tr>';
                      return;
                  }

                  users.forEach(user => {
                      const isSuper = user.role === 'superadmin';
                      const initials = isSuper ? 'SA' : 'M' + (user.store_id || 'X');
                      const bgColor = isSuper ? 'bg-[#fcc01d] text-[#004b8d]' : 'bg-[#0284c7] text-white';
                      const roleName = isSuper ? 'Super Admin' : 'Branch Manager';
                      const storeName = isSuper ? 'Global Headquarters' : `Store ${user.store_id}`;
                      
                      const tr = `
                          <tr class="hover:bg-gray-50 transition-colors">
                              <td class="px-6 py-4">
                                  <div class="flex items-center gap-3">
                                      <div class="w-8 h-8 rounded-full ${bgColor} flex items-center justify-center font-bold text-xs">${initials}</div>
                                      <div>
                                          <div class="font-semibold text-gray-900">${user.name}</div>
                                          <div class="text-[12px] text-gray-500">${user.email}</div>
                                      </div>
                                  </div>
                              </td>
                              <td class="px-6 py-4 font-medium text-gray-700">${storeName}</td>
                              <td class="px-6 py-4">
                                  <span class="px-2.5 py-1 rounded-md ${isSuper ? 'bg-purple-50 text-purple-700' : 'bg-blue-50 text-[#0284c7]'} text-[10px] uppercase font-bold tracking-wider">${roleName}</span>
                              </td>
                              <td class="px-6 py-4">
                                  <span class="flex items-center gap-1.5 text-sm text-gray-700">
                                      <span class="w-2 h-2 bg-green-500 rounded-full"></span> Active
                                  </span>
                              </td>
                              <td class="px-6 py-4 text-right">
                                  <div class="flex items-center justify-end gap-2">
                                      <button onclick="editUser('${user.id}', '${user.name}', '${user.email}', '${user.role}', '${user.store_id || ''}')" class="p-1.5 text-gray-400 hover:text-[#0284c7] rounded transition-all">
                                          <span class="material-symbols-outlined text-[18px]">edit</span>
                                      </button>
                                      <button onclick="deleteUser('${user.id}')" class="p-1.5 text-gray-400 hover:text-red-500 rounded transition-all">
                                          <span class="material-symbols-outlined text-[18px]">delete</span>
                                      </button>
                                  </div>
                              </td>
                          </tr>
                      `;
                      tbody.insertAdjacentHTML('beforeend', tr);
                  });
              }
          })
          .catch(err => {
              document.getElementById('usersTableBody').innerHTML = '<tr><td colspan="5" class="text-center py-4 text-red-500 font-bold">Failed to load API Data</td></tr>';
              console.error("Error memuat users:", err);
          });
  }

  function saveUser() {
      const id = document.getElementById('userId').value;
      const role = document.getElementById('userRole').value;
      const storeId = document.getElementById('storeId').value;
      
      if (role === 'admin' && (storeId < 1 || storeId > 45)) {
          alert('Error: Admin role must have a valid Store ID between 1 and 45.');
          return;
      }

      const payload = {
          name: document.getElementById('userName').value,
          email: document.getElementById('userEmail').value,
          password: document.getElementById('userPassword').value,
          role: role,
          store_id: role === 'admin' ? storeId : null
      };

      const url = id ? `/api/users/${id}` : '/api/users';
      const method = id ? 'PUT' : 'POST';

      fetch(url, {
          method: method,
          headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken 
          },
          body: JSON.stringify(payload)
      })
      .then(res => res.json())
      .then(response => {
          if (response.status === 'success') {
              closeModal();
              loadUsers(); 
              alert("Success!");
          } else {
              alert('Error: ' + response.message);
          }
      })
      .catch(err => console.error("Error saving user:", err));
  }

  function deleteUser(id) {
      if (confirm('Are you sure you want to delete this user permanently? This action cannot be undone.')) {
          fetch(`/api/users/${id}`, {
              method: 'DELETE',
              headers: {
                  'X-CSRF-TOKEN': csrfToken
              }
          })
          .then(res => res.json())
          .then(response => {
              if (response.status === 'success') {
                  loadUsers(); 
              } else {
                  alert("Error: " + response.message);
              }
          })
          .catch(err => console.error("Error deleting user:", err));
      }
  }

  function openModal() {
      document.getElementById('modalTitle').innerText = 'Create New Account';
      document.getElementById('userId').value = '';
      document.getElementById('userName').value = '';
      document.getElementById('userEmail').value = '';
      document.getElementById('userPassword').value = '';
      document.getElementById('userRole').value = 'superadmin';
      document.getElementById('userPassword').required = true;
      toggleStoreId();
      document.getElementById('userModal').classList.remove('hidden');
  }

  function editUser(id, name, email, role, storeId) {
      document.getElementById('modalTitle').innerText = 'Edit User';
      document.getElementById('userId').value = id;
      document.getElementById('userName').value = name;
      document.getElementById('userEmail').value = email;
      document.getElementById('userPassword').value = '';
      document.getElementById('userPassword').required = false; 
      document.getElementById('userRole').value = role;
      toggleStoreId();
      if(role === 'admin') document.getElementById('storeId').value = storeId;
      document.getElementById('userModal').classList.remove('hidden');
  }

  function closeModal() {
      document.getElementById('userModal').classList.add('hidden');
  }

  function toggleStoreId() {
      const role = document.getElementById('userRole').value;
      const storeContainer = document.getElementById('storeIdContainer');
      const storeInput = document.getElementById('storeId');
      
      if (role === 'admin') {
          storeContainer.classList.remove('hidden');
          storeInput.required = true;
      } else {
          storeContainer.classList.add('hidden');
          storeInput.required = false;
          storeInput.value = '';
      }
  }

  function logout() {
      localStorage.removeItem('userRole');
      localStorage.removeItem('storeId');
      window.location.href = '/login'; 
  }
</script>
</body>
</html>