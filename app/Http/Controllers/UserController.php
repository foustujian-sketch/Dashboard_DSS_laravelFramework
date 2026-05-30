<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. Ambil Semua Data User (Read)
public function index()
    {
        try {
            $users = DB::table('users')->orderBy('id', 'desc')->get();
            
            // Hitung KPI secara dinamis
            $totalUsers = $users->count();
            $adminCount = $users->where('role', 'admin')->count();
            $superAdminCount = $users->where('role', 'superadmin')->count();
            
            // Hitung toko yang sudah punya admin (asumsi total 45 toko dari Walmart)
            $assignedStores = $users->where('role', 'admin')->pluck('store_id')->unique()->filter()->count();
            $unassignedStores = 45 - $assignedStores;

            return response()->json([
                'status' => 'success', 
                'data' => $users,
                'kpis' => [
                    'total' => $totalUsers,
                    'admins' => $adminCount,
                    'unassigned' => $unassignedStores > 0 ? $unassignedStores : 0,
                    'superadmins' => $superAdminCount
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // 2. Simpan User Baru (Create)
    public function store(Request $request)
    {
        try {
            DB::table('users')->insert([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password), // Enkripsi password
                'role' => $request->role,
                'store_id' => $request->role === 'admin' ? $request->store_id : null,
            ]);
            return response()->json(['status' => 'success', 'message' => 'User created successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // 3. Perbarui User (Update)
    public function update(Request $request, $id)
    {
        try {
            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'store_id' => $request->role === 'admin' ? $request->store_id : null,
            ];

            // Jika password diisi, ikut perbarui passwordnya
            if (!empty($request->password)) {
                $updateData['password'] = Hash::make($request->password);
            }

            DB::table('users')->where('id', $id)->update($updateData);
            return response()->json(['status' => 'success', 'message' => 'User updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // 4. Hapus User (Delete)
    public function destroy($id)
    {
        try {
            DB::table('users')->where('id', $id)->delete();
            return response()->json(['status' => 'success', 'message' => 'User deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}