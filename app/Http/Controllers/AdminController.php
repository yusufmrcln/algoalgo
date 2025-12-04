<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Menu;
use App\Models\Category;
// Employee model and management removed
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalMenus = Menu::count();
        $activeKasir = User::where('role', 'kasir')->where('status', 'active')->count();
        $totalCategories = Category::count();
        
        return view('admin.dashboard', compact('totalUsers', 'totalMenus', 'activeKasir', 'totalCategories'));
    }

    /**
     * Manage Users - List all users
     */
    public function userList(Request $request)
    {
        $q = $request->query('q');
        $users = User::when($q, function ($query, $q) {
            $query->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
        })->orderBy('created_at', 'desc')
          ->paginate(15)
          ->appends($request->only('q'));

        return view('admin.users.index', compact('users'));
    }

    /**
     * Create new user form
     */
    public function userCreate()
    {
        return view('admin.users.create');
    }

    /**
     * Store new user
     */
    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,kasir',
            'phone' => 'nullable|string|max:20',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = 'active';

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat!');
    }

    /**
     * Edit user form
     */
    public function userEdit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function userUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,kasir',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diubah!');
    }

    /**
     * Delete user
     */
    public function userDestroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }

    /**
     * Manage Menus - List all menus
     */
    public function menuList(Request $request)
    {
        $q = $request->query('q');
        $menus = Menu::with('category')
            ->when($q, function ($query, $q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhereHas('category', function ($qcat) use ($q) {
                          $qcat->where('name', 'like', "%{$q}%");
                      });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->only('q'));

        $categories = Category::all();
        return view('admin.menus.index', compact('menus', 'categories'));
    }

    /**
     * Create menu form
     */
    public function menuCreate()
    {
        $categories = Category::all();
        return view('admin.menus.create', compact('categories'));
    }

    /**
     * Store new menu
     */
    public function menuStore(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('menus', 'public');
            $validated['image_path'] = $path;
        }

        $validated['is_active'] = true;
        $validated['discount'] = $validated['discount'] ?? 0;
        Menu::create($validated);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dibuat!');
    }

    /**
     * Edit menu form
     */
    public function menuEdit(Menu $menu)
    {
        $categories = Category::all();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    /**
     * Update menu
     */
    public function menuUpdate(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            if ($menu->image_path) {
                Storage::disk('public')->delete($menu->image_path);
            }
            $path = $request->file('image_path')->store('menus', 'public');
            $validated['image_path'] = $path;
        }

        $validated['updated_by_admin_at'] = now();
        $menu->update($validated);

        // Prepare JSON-friendly payload for AJAX
        if ($request->wantsJson() || $request->expectsJson()) {
            $menu->load('category');
            $menuData = [
                'id' => $menu->id,
                'name' => $menu->name,
                'category_id' => $menu->category_id,
                'category_name' => $menu->category?->name,
                'price' => (float) $menu->price,
                'discount' => (float) $menu->discount,
                'description' => $menu->description,
                'is_active' => (bool) $menu->is_active,
                'image_url' => $menu->image_path ? asset('storage/' . $menu->image_path) : null,
            ];

            return response()->json(['success' => true, 'menu' => $menuData]);
        }

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diubah!');
    }

    /**
     * Delete menu
     */
    public function menuDestroy(Request $request, Menu $menu)
    {
        try {
            DB::transaction(function () use ($menu) {
                if ($menu->image_path) {
                    Storage::disk('public')->delete($menu->image_path);
                }

                // If there's an order_details pivot table referencing menus, remove those rows first
                if (Schema::hasTable('order_details')) {
                    DB::table('order_details')->where('menu_id', $menu->id)->delete();
                }

                $menu->delete();
            });
        } catch (\Exception $e) {
            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->route('admin.menus.index')->with('error', 'Gagal menghapus menu: ' . $e->getMessage());
        }

        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json(['success' => true, 'id' => $menu->id]);
        }

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus!');
    }

    /**
     * Toggle menu active status
     */
    public function menuToggleStatus(Menu $menu)
    {
        $menu->update(['is_active' => !$menu->is_active]);
        return redirect()->route('admin.menus.index')->with('success', 'Status menu berhasil diubah!');
    }

    /**
     * Bulk actions for menus (activate, deactivate, delete)
     */
    public function menuBulk(Request $request)
    {
        $data = $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:menus,id',
        ]);

        $menus = Menu::whereIn('id', $data['ids'])->get();

        if ($data['action'] === 'activate') {
            Menu::whereIn('id', $data['ids'])->update(['is_active' => true, 'updated_by_admin_at' => now()]);
        } elseif ($data['action'] === 'deactivate') {
            Menu::whereIn('id', $data['ids'])->update(['is_active' => false, 'updated_by_admin_at' => now()]);
        } elseif ($data['action'] === 'delete') {
            foreach ($menus as $m) {
                if ($m->image_path) {
                    Storage::disk('public')->delete($m->image_path);
                }
                $m->delete();
            }
        }

        return redirect()->route('admin.menus.index')->with('success', 'Bulk action berhasil dijalankan.');
    }

    /**
     * Reports & Analytics
     */
    public function reports()
    {
        // Top 10 most ordered menus (from order_details pivot table)
        $topMenus = Menu::with('category')
            ->withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->take(10)
            ->get();

        // If no orders yet, keep a sensible default order but ensure orders_count exists
        if ($topMenus->isEmpty() || $topMenus->first()->orders_count === 0) {
            $topMenus = Menu::with('category')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(function ($menu) {
                    $menu->orders_count = 0;
                    return $menu;
                });
        }

        // Recent user logins
        $recentLogins = User::orderBy('last_login_at', 'desc')
            ->take(10)
            ->get();

        // Category distribution
        $categoryDistribution = Category::withCount('menus')
            ->get();

        // Menu analysis
        $menuAnalysis = Menu::with('category')
            ->orderBy('created_at', 'desc')
            ->get();

        // System stats
        $totalUsers = User::count();
        $totalMenus = Menu::count();
        $activeMenus = Menu::where('is_active', true)->count();
        $inactiveMenus = Menu::where('is_active', false)->count();
        $activeUsers = User::where('status', 'active')->count();
        $inactiveUsers = User::where('status', 'inactive')->count();

        // Revenue & today's orders
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();
        $todaysOrders = Order::whereBetween('created_at', [$todayStart, $todayEnd])->get();
        $todaysOrdersCount = $todaysOrders->count();
        $todaysRevenue = $todaysOrders->sum(function ($order) {
            if (isset($order->final_total)) {
                return (float) $order->final_total;
            }
            return $order->calculateFinalTotal();
        });

        // Sales by day (last 14 days)
        $days = 14;
        $salesByDay = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->startOfDay();
            $dateEnd = (clone $date)->endOfDay();
            $orders = Order::whereBetween('created_at', [$date, $dateEnd])->get();
            $total = $orders->sum(function ($order) {
                if (isset($order->final_total)) {
                    return (float) $order->final_total;
                }
                return $order->calculateFinalTotal();
            });
            $salesByDay[] = [
                'label' => $date->format('Y-m-d'),
                'total' => (float) $total,
                'orders' => $orders->count(),
            ];
        }

        return view('admin.reports', compact(
            'topMenus',
            'recentLogins',
            'categoryDistribution',
            'menuAnalysis',
            'totalUsers',
            'totalMenus',
            'activeMenus',
            'inactiveMenus',
            'activeUsers',
            'inactiveUsers',
            'todaysOrdersCount',
            'todaysRevenue'
            , 'salesByDay'
        ));
    }

    /**
     * Export sales (daily aggregated) CSV
     */
    public function exportSalesCsv()
    {
        $days = 14;
        $rows = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->startOfDay();
            $dateEnd = (clone $date)->endOfDay();
            $orders = Order::whereBetween('created_at', [$date, $dateEnd])->get();
            $total = $orders->sum(function ($order) {
                if (isset($order->final_total)) {
                    return (float) $order->final_total;
                }
                return $order->calculateFinalTotal();
            });
            $rows[] = [
                'date' => $date->format('Y-m-d'),
                'orders' => $orders->count(),
                'revenue' => $total,
            ];
        }

        $filename = 'sales_' . now()->format('Ymd_His') . '.csv';
        $handle = fopen('php://memory', 'r+');
        fputcsv($handle, ['date', 'orders', 'revenue']);
        foreach ($rows as $row) {
            fputcsv($handle, [$row['date'], $row['orders'], $row['revenue']]);
        }
        rewind($handle);
        $contents = stream_get_contents($handle);
        fclose($handle);

        return response($contents, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Finance report (reuse kasir revenue logic for admin)
     */
    public function finance(Request $request)
    {
        $view = $request->view ?? 'daily';
        $now = now();

        $completedOrders = Order::with('menus')
            ->where('status', 'completed')
            ->whereYear('created_at', $now->year)
            ->get();

        if ($view === 'daily') {
            $dailyData = $completedOrders
                ->filter(fn($order) => $order->created_at->month === $now->month)
                ->groupBy(fn($order) => $order->created_at->format('Y-m-d'))
                ->map(function ($dayOrders, $date) {
                    $totalOrders = $dayOrders->count();
                    $totalItems = $dayOrders->sum(fn($order) => $order->menus->sum('pivot.quantity'));
                    $totalRevenue = $dayOrders->sum('total_price');

                    return [
                        'date' => $date,
                        'total_orders' => $totalOrders,
                        'total_items' => $totalItems,
                        'total_revenue' => $totalRevenue,
                        'subtotal' => $totalRevenue,
                    ];
                })
                ->sortBy('date')
                ->values();

            $revenues = $dailyData;

            $stats = [
                'total_revenue' => $revenues->sum('total_revenue'),
                'total_orders' => $revenues->sum('total_orders'),
                'avg_order' => $revenues->sum('total_orders') > 0 ? round($revenues->sum('total_revenue') / $revenues->sum('total_orders')) : 0,
            ];
        } else {
            $monthlyData = $completedOrders
                ->groupBy(fn($order) => $order->created_at->format('Y-m'))
                ->map(function ($monthOrders, $monthKey) {
                    $totalOrders = $monthOrders->count();
                    $totalItems = $monthOrders->sum(fn($order) => $order->menus->sum('pivot.quantity'));
                    $totalRevenue = $monthOrders->sum('total_price');

                    return [
                        'year' => Carbon::parse($monthKey)->year,
                        'month' => Carbon::parse($monthKey)->month,
                        'date' => $monthKey . '-01',
                        'total_orders' => $totalOrders,
                        'total_items' => $totalItems,
                        'total_revenue' => $totalRevenue,
                        'subtotal' => $totalRevenue,
                        'discount' => 0,
                    ];
                })
                ->sortBy(fn($item) => $item['year'] . '-' . str_pad($item['month'], 2, '0', STR_PAD_LEFT))
                ->values();

            $revenues = $monthlyData;

            $stats = [
                'total_revenue' => $revenues->sum('total_revenue'),
                'total_orders' => $revenues->sum('total_orders'),
                'total_discount' => $revenues->sum('discount'),
                'avg_order' => $revenues->sum('total_orders') > 0 ? round($revenues->sum('total_revenue') / $revenues->sum('total_orders')) : 0,
            ];
        }

        $topMenus = $completedOrders
            ->flatMap(fn($order) => $order->menus->map(fn($menu) => ['menu' => $menu, 'quantity' => $menu->pivot->quantity, 'price' => $menu->pivot->price]))
            ->groupBy('menu.id')
            ->map(function ($items, $menuId) {
                $menu = $items->first()['menu'];
                $totalQuantity = $items->sum('quantity');
                $totalRevenue = $items->sum(fn($item) => $item['quantity'] * $item['price']);
                return [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'total_quantity' => $totalQuantity,
                    'total_revenue' => $totalRevenue,
                ];
            })
            ->sortByDesc('total_quantity')
            ->take(5)
            ->values();

        $paymentMethods = $completedOrders
            ->groupBy('payment_method')
            ->map(function ($methodOrders, $paymentMethod) {
                return [
                    'payment_method' => $paymentMethod,
                    'total_orders' => $methodOrders->count(),
                    'total_revenue' => $methodOrders->sum('total_price'),
                ];
            })
            ->values();

        return view('admin.finance', compact('revenues', 'stats', 'topMenus', 'paymentMethods', 'view'));
    }

    // Employees management removed
    
}
