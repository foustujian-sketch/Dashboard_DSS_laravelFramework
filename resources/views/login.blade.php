<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>NEXUS Retail BI - Login</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <style data-purpose="design-system">
    :root {
      --primary: #004b8d;
      --primary-foreground: #ffffff;
      --secondary: #e6ebf1;
      --background: #f9f9ff;
      --foreground: #101319;
      --radius: 0.5rem;
    }
    body {
      font-family: 'Inter', sans-serif;
      color: var(--foreground);
    }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 overflow-hidden" 
      style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('{{ asset('images/bg-login.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">

<main class="w-full max-w-5xl h-auto lg:h-[600px] flex flex-col lg:flex-row rounded-2xl overflow-hidden shadow-2xl bg-white relative z-10">
  
  <div class="hidden lg:flex lg:w-[45%] bg-[#0284c7] text-white flex-col justify-between p-10">
    <div>
      <div class="flex items-center gap-3 mb-12">
        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-[#0284c7]">
          <svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"></path><path d="m3 9 2.45-4.9A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.8 1.1L21 9"></path><path d="M12 3v6"></path></svg>
        </div>
        <div>
          <h1 class="text-xl font-bold leading-tight">NEXUS Retail BI</h1>
          <p class="text-[10px] tracking-widest text-blue-100 uppercase font-semibold">Global Data Platform</p>
        </div>
      </div>
      <div class="max-w-md">
        <h2 class="text-4xl font-bold mb-4 leading-tight">Data. Insights.<br/>Performance.</h2>
        <p class="text-sm text-blue-50 mb-8 leading-relaxed">
          Unified analytics platform. Uncover opportunities, optimize staff, and boost profitability across all branches.
        </p>
        <div class="grid grid-cols-2 gap-3">
          <div class="bg-blue-500/30 backdrop-blur-sm rounded-xl p-4 border border-blue-400/20">
            <div class="text-xl font-bold mb-1">45</div>
            <div class="text-xs text-blue-100">Store Analytics</div>
          </div>
          <div class="bg-blue-500/30 backdrop-blur-sm rounded-xl p-4 border border-blue-400/20">
            <div class="text-xl font-bold mb-1">$12.4M</div>
            <div class="text-xs text-blue-100">Managed Revenue</div>
          </div>
        </div>
      </div>
    </div>
    <div class="flex items-center text-xs text-blue-100 gap-2 mt-4">
      <span class="relative flex h-2 w-2">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
      </span>
      All systems operational · Localhost
    </div>
  </div>
  <div class="w-full lg:w-[55%] flex flex-col items-center justify-center p-8 bg-gray-50/50">
    <div class="w-full max-w-sm">
      <div class="mb-6 text-center lg:text-left">
        <h2 class="text-2xl font-bold text-gray-900 mb-1">Welcome back</h2>
        <p class="text-sm text-gray-500">Sign in to your BI portal</p>
      </div>

      <div id="alertBox" class="hidden mb-4 p-3 rounded-lg text-sm font-semibold"></div>

      <div class="grid grid-cols-2 gap-3 mb-6">
        <label id="btn-admin" onclick="selectRole('admin')" class="cursor-pointer relative rounded-xl border border-gray-200 bg-white p-3 hover:border-gray-300 transition-colors">
          <div id="dot-admin" class="hidden absolute right-3 top-3">
            <div class="h-3 w-3 rounded-full border-2 border-[#0284c7] flex items-center justify-center">
              <div class="h-1.5 w-1.5 rounded-full bg-[#0284c7]"></div>
            </div>
          </div>
          <div class="flex flex-col gap-2">
            <div id="icon-admin" class="w-7 h-7 rounded-md bg-gray-100 flex items-center justify-center text-gray-500 transition-colors">
              <svg fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="14" xmlns="http://www.w3.org/2000/svg"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"></path></svg>
            </div>
            <div>
              <div class="font-semibold text-gray-900 text-xs">Super Admin</div>
              <div class="text-[10px] text-gray-500">Full system access</div>
            </div>
          </div>
        </label>

        <label id="btn-manager" onclick="selectRole('manager')" class="cursor-pointer relative rounded-xl border-2 border-[#0284c7] bg-blue-50/30 p-3 transition-colors">
          <div id="dot-manager" class="absolute right-3 top-3">
            <div class="h-3 w-3 rounded-full border-2 border-[#0284c7] flex items-center justify-center">
              <div class="h-1.5 w-1.5 rounded-full bg-[#0284c7]"></div>
            </div>
          </div>
          <div class="flex flex-col gap-2">
            <div id="icon-manager" class="w-7 h-7 rounded-md bg-[#0284c7] flex items-center justify-center text-white transition-colors">
              <svg fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="14" xmlns="http://www.w3.org/2000/svg"><path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"></path><path d="m3 9 2.45-4.9A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.8 1.1L21 9"></path><path d="M12 3v6"></path></svg>
            </div>
            <div>
              <div class="font-semibold text-gray-900 text-xs">Store Manager</div>
              <div class="text-[10px] text-gray-600">Store-level access</div>
            </div>
          </div>
        </label>
      </div>

      <form id="authForm" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-gray-900 mb-1" for="email">Email address</label>
          <input autocomplete="email" class="block w-full rounded-lg border-gray-200 py-2.5 px-3 text-gray-900 shadow-sm focus:border-[#0284c7] focus:ring-[#0284c7] text-sm placeholder-gray-400" id="email" name="email" required="" type="email" value="store5@nexus.com"/>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-900 mb-1" for="password">Password</label>
          <div class="relative">
            <input autocomplete="current-password" class="block w-full rounded-lg border-gray-200 py-2.5 px-3 text-gray-900 shadow-sm focus:border-[#0284c7] focus:ring-[#0284c7] text-sm placeholder-gray-400 pr-10" id="password" name="password" required="" type="password" value="password"/>
          </div>
        </div>
        <button id="loginBtn" class="flex w-full justify-center rounded-lg bg-[#004b8d] px-3 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 transition-colors mt-6" type="submit">
          Sign in to Portal
        </button>
      </form>

      <div class="mt-6 rounded-lg border border-yellow-200 bg-yellow-50/50 p-3">
        <h3 class="text-xs font-semibold text-yellow-800 mb-1.5">Demo credentials</h3>
        <div class="space-y-1 text-[11px] text-yellow-700">
          <p><span class="font-medium">Super Admin:</span> superadmin@nexus.com / password</p>
          <p><span class="font-medium">Store Manager:</span> store5@nexus.com / password</p>
        </div>
      </div>
    </div>
  </div>
  </main>

<script>
  function selectRole(role) {
    const emailInput = document.getElementById('email');
    const btnAdmin = document.getElementById('btn-admin');
    const btnManager = document.getElementById('btn-manager');
    const dotAdmin = document.getElementById('dot-admin');
    const dotManager = document.getElementById('dot-manager');
    const iconAdmin = document.getElementById('icon-admin');
    const iconManager = document.getElementById('icon-manager');
    const loginBtn = document.getElementById('loginBtn');

    btnAdmin.className = "cursor-pointer relative rounded-xl border border-gray-200 bg-white p-3 hover:border-gray-300 transition-colors";
    btnManager.className = "cursor-pointer relative rounded-xl border border-gray-200 bg-white p-3 hover:border-gray-300 transition-colors";
    dotAdmin.classList.add('hidden');
    dotManager.classList.add('hidden');
    iconAdmin.className = "w-7 h-7 rounded-md bg-gray-100 flex items-center justify-center text-gray-500 transition-colors";
    iconManager.className = "w-7 h-7 rounded-md bg-gray-100 flex items-center justify-center text-gray-500 transition-colors";

    if (role === 'admin') {
      emailInput.value = 'superadmin@nexus.com';
      loginBtn.innerHTML = 'Sign in as Super Admin';
      btnAdmin.className = "cursor-pointer relative rounded-xl border-2 border-[#0284c7] bg-blue-50/30 p-3 transition-colors";
      dotAdmin.classList.remove('hidden');
      iconAdmin.className = "w-7 h-7 rounded-md bg-[#0284c7] flex items-center justify-center text-white transition-colors";
    } else {
      emailInput.value = 'store5@nexus.com';
      loginBtn.innerHTML = 'Sign in as Store Manager';
      btnManager.className = "cursor-pointer relative rounded-xl border-2 border-[#0284c7] bg-blue-50/30 p-3 transition-colors";
      dotManager.classList.remove('hidden');
      iconManager.className = "w-7 h-7 rounded-md bg-[#0284c7] flex items-center justify-center text-white transition-colors";
    }
  }

  document.getElementById('authForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const alertBox = document.getElementById('alertBox');
    const loginBtn = document.getElementById('loginBtn');
    const originalBtnText = loginBtn.innerHTML;

    loginBtn.innerHTML = 'Authenticating...';
    loginBtn.disabled = true;
    alertBox.classList.add('hidden');

    try {
      const response = await fetch('/api/login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify({ email: email, password: password })
      });

      const result = await response.json();

      if (response.ok && result.status === 'success') {
        alertBox.className = 'mb-4 p-3 rounded-lg text-sm font-semibold bg-green-100 text-green-800 block';
        alertBox.innerHTML = `Welcome back, ${result.data.name}! Redirecting...`;
        
        // --- JALUR BYPASS KHUSUS UNTUK MANAJER SEMENTARA DB DIPERBAIKI ---
        let userRole = result.data.role;
        
        // Paksa menjadi manager jika emailnya mengandung kata 'store'
        if (email.includes('store')) {
            userRole = 'manager'; 
        }

        // Simpan sesi ke localStorage
        localStorage.setItem('userRole', userRole);
        
        // Simpan Store ID
        if(result.data.store_id) {
            localStorage.setItem('storeId', result.data.store_id);
        } else if (userRole === 'manager') {
            // Simulasi Store ID jika DB kosong, tapi role manager
            localStorage.setItem('storeId', '4'); 
        } else {
            localStorage.removeItem('storeId');
        }
        
        // Eksekusi Pengalihan
        setTimeout(() => { 
          if (userRole === 'manager') {
            window.location.href = '/my-store';
          } else {
            window.location.href = '/dashboard'; 
          }
        }, 1500);
        
      } else {
        alertBox.className = 'mb-4 p-3 rounded-lg text-sm font-semibold bg-red-100 text-red-800 block';
        alertBox.innerHTML = result.message || 'Login failed. Check your credentials.';
      }
    } catch (error) {
      alertBox.className = 'mb-4 p-3 rounded-lg text-sm font-semibold bg-red-100 text-red-800 block';
      alertBox.innerHTML = 'Cannot connect to Server. Ensure backend is running!';
    } finally {
      loginBtn.innerHTML = originalBtnText;
      loginBtn.disabled = false;
    }
  });
</script>

</body>
</html>