<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use App\Models\MaterialDispatchItem;
use App\Models\MaterialStock;
use App\Models\MaterialStockMovement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MaterialStockController extends Controller
{
    public const DEFAULT_CATEGORIES = [
        'Pipes & Sections',
        'Roofing Sheets',
        'Fasteners & Hardware',
        'Paint & Primers',
        'Tools & Machinery',
        'Fabric & Tensile',
        'Consumables',
        'bold',
        'Other',
    ];

    public const UNITS = [
        'Nos',
        'Kg',
        'Sq.ft',
        'Meter',
        'Box',
        'Bundle',
        'Bag',
        'ltr',
        'Set',
        'Roll',
        'Ton',
    ];

    public function index(Request $request)
    {
        $allStocks = MaterialStock::orderBy('item_name')->get();

        $totalItemsCount = $allStocks->count();
        $outOfStockCount = $allStocks->filter(fn ($item) => (float) $item->current_stock <= 0)->count();
        $lowStockCount = $allStocks->filter(function ($item) {
            return (float) $item->current_stock > 0
                && (float) $item->min_stock_level > 0
                && (float) $item->current_stock <= (float) $item->min_stock_level;
        })->count();
        $inStockCount = $totalItemsCount - $outOfStockCount - $lowStockCount;

        $todayMovementsCount = MaterialStockMovement::whereDate(
            'movement_date',
            Carbon::today('Asia/Kolkata')->toDateString()
        )->count();

        $query = MaterialStock::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $statusFilter = $request->get('status', 'all');
        if ($statusFilter === 'out_of_stock') {
            $query->where('current_stock', '<=', 0);
        } elseif ($statusFilter === 'low_stock') {
            $query->where('current_stock', '>', 0)
                ->where('min_stock_level', '>', 0)
                ->whereColumn('current_stock', '<=', 'min_stock_level');
        } elseif ($statusFilter === 'in_stock') {
            $query->where('current_stock', '>', 0)
                ->where(function ($q) {
                    $q->where('min_stock_level', '<=', 0)
                        ->orWhereColumn('current_stock', '>', 'min_stock_level');
                });
        }

        $stocks = $query->orderBy('item_name')->get();

        $existingCategories = MaterialStock::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category')
            ->toArray();

        $categories = array_values(array_unique(array_merge(self::DEFAULT_CATEGORIES, $existingCategories)));
        $units = self::UNITS;

        $recentMovements = MaterialStockMovement::with(['stock', 'customer'])
            ->orderBy('movement_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(15)
            ->get();

        return view('Reception.materialstock', compact(
            'stocks',
            'allStocks',
            'categories',
            'units',
            'totalItemsCount',
            'inStockCount',
            'lowStockCount',
            'outOfStockCount',
            'todayMovementsCount',
            'recentMovements'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'item_code' => 'nullable|string|max:50|unique:material_stocks,item_code',
            'category' => 'nullable|string|max:100',
            'unit' => 'required|string|max:50',
            'opening_stock' => 'nullable|numeric|min:0',
            'min_stock_level' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $itemName = trim($request->item_name);
        $unit = trim($request->unit);

        $duplicate = MaterialStock::whereRaw('LOWER(TRIM(item_name)) = ?', [mb_strtolower($itemName)])
            ->whereRaw('LOWER(TRIM(unit)) = ?', [mb_strtolower($unit)])
            ->first();

        if ($duplicate) {
            return back()
                ->withInput()
                ->with('error', "'{$duplicate->item_name}' ({$duplicate->unit}) already exists in stock. Use Stock In / Adjust to update its quantity.");
        }

        $userName = Auth::user()->name ?? session('username') ?? 'Receptionist';
        $openingStock = (float) ($request->opening_stock ?? 0);

        DB::transaction(function () use ($request, $itemName, $unit, $openingStock, $userName) {
            $stock = MaterialStock::create([
                'item_code' => $request->filled('item_code') ? strtoupper(trim($request->item_code)) : null,
                'item_name' => $itemName,
                'category' => $request->filled('category') ? trim($request->category) : 'Other',
                'unit' => $unit,
                'current_stock' => $openingStock,
                'min_stock_level' => (float) ($request->min_stock_level ?? 0),
                'location' => $request->filled('location') ? trim($request->location) : 'Central Warehouse',
                'description' => $request->description,
                'created_by' => $userName,
            ]);

            if (empty($stock->item_code)) {
                $stock->item_code = 'STK-' . str_pad((string) $stock->id, 4, '0', STR_PAD_LEFT);
                $stock->save();
            }

            if ($openingStock > 0) {
                MaterialStockMovement::create([
                    'material_stock_id' => $stock->id,
                    'movement_type' => 'in',
                    'quantity' => $openingStock,
                    'previous_stock' => 0,
                    'new_stock' => $openingStock,
                    'reference_type' => 'opening',
                    'reference_id' => $stock->id,
                    'remarks' => 'Opening warehouse stock entry',
                    'movement_date' => Carbon::today('Asia/Kolkata')->toDateString(),
                    'user_name' => $userName,
                ]);
            }
        });

        return redirect()
            ->route('reception.stock')
            ->with('success', "Material '{$itemName}' added to warehouse stock.");
    }

    public function adjust(Request $request, $id)
    {
        $request->validate([
            'movement_type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|numeric|min:0',
            'movement_date' => 'required|date',
            'remarks' => 'nullable|string|max:500',
        ]);

        $type = $request->movement_type;
        $qty = (float) $request->quantity;

        if (in_array($type, ['in', 'out'], true) && $qty <= 0) {
            return back()->with('error', 'Quantity must be greater than 0 for Stock In or Stock Out.');
        }

        $userName = Auth::user()->name ?? session('username') ?? 'Receptionist';

        try {
            $stockName = '';

            DB::transaction(function () use ($request, $id, $type, $qty, $userName, &$stockName) {
                $stock = MaterialStock::where('id', $id)->lockForUpdate()->firstOrFail();
                $stockName = $stock->item_name;
                $previous = (float) $stock->current_stock;

                if ($type === 'in') {
                    $new = $previous + $qty;
                    $loggedQty = $qty;
                    $defaultRemark = 'Manual Stock Inward';
                } elseif ($type === 'out') {
                    if ($qty > $previous) {
                        throw new \Exception("Insufficient stock for '{$stock->item_name}'. Available: {$previous} {$stock->unit}, Requested: {$qty} {$stock->unit}.");
                    }
                    $new = $previous - $qty;
                    $loggedQty = $qty;
                    $defaultRemark = 'Manual Stock Deduction';
                } else {
                    $new = $qty;
                    $loggedQty = abs($new - $previous);
                    $defaultRemark = "Physical stock adjustment ({$previous} -> {$new} {$stock->unit})";
                }

                $stock->current_stock = $new;
                $stock->save();

                MaterialStockMovement::create([
                    'material_stock_id' => $stock->id,
                    'movement_type' => $type,
                    'quantity' => $loggedQty,
                    'previous_stock' => $previous,
                    'new_stock' => $new,
                    'reference_type' => $type === 'adjustment' ? 'adjustment' : 'manual',
                    'reference_id' => $stock->id,
                    'remarks' => $request->filled('remarks') ? trim($request->remarks) : $defaultRemark,
                    'movement_date' => $request->movement_date,
                    'user_name' => $userName,
                ]);
            });

            return redirect()
                ->route('reception.stock')
                ->with('success', "Stock updated successfully for '{$stockName}'.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $stock = MaterialStock::findOrFail($id);

        $request->validate([
            'item_name' => 'required|string|max:255',
            'item_code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('material_stocks', 'item_code')->ignore($stock->id),
            ],
            'category' => 'nullable|string|max:100',
            'unit' => 'required|string|max:50',
            'min_stock_level' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $itemName = trim($request->item_name);
        $unit = trim($request->unit);

        $duplicate = MaterialStock::where('id', '!=', $stock->id)
            ->whereRaw('LOWER(TRIM(item_name)) = ?', [mb_strtolower($itemName)])
            ->whereRaw('LOWER(TRIM(unit)) = ?', [mb_strtolower($unit)])
            ->first();

        if ($duplicate) {
            return back()->with('error', "Another stock item named '{$duplicate->item_name}' ({$duplicate->unit}) already exists.");
        }

        $stock->update([
            'item_code' => $request->filled('item_code') ? strtoupper(trim($request->item_code)) : $stock->item_code,
            'item_name' => $itemName,
            'category' => $request->filled('category') ? trim($request->category) : 'Other',
            'unit' => $unit,
            'min_stock_level' => (float) ($request->min_stock_level ?? 0),
            'location' => $request->filled('location') ? trim($request->location) : 'Central Warehouse',
            'description' => $request->description,
        ]);

        return redirect()
            ->route('reception.stock')
            ->with('success', "Material details updated for '{$stock->item_name}'.");
    }

    public function destroy($id)
    {
        $stock = MaterialStock::findOrFail($id);
        $name = $stock->item_name;

        DB::transaction(function () use ($stock) {
            MaterialDispatchItem::where('material_stock_id', $stock->id)
                ->update(['material_stock_id' => null]);

            $stock->delete();
        });

        return redirect()
            ->route('reception.stock')
            ->with('success', "Material '{$name}' removed from stock.");
    }

    public function history($id)
    {
        $stock = MaterialStock::findOrFail($id);

        $movements = MaterialStockMovement::with('customer')
            ->where('material_stock_id', $id)
            ->orderBy('movement_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(50)
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'movement_type' => $m->movement_type,
                    'quantity' => (float) $m->quantity,
                    'previous_stock' => (float) $m->previous_stock,
                    'new_stock' => (float) $m->new_stock,
                    'reference_type' => $m->reference_type,
                    'reference_id' => $m->reference_id,
                    'customer_name' => $m->customer ? $m->customer->client_name : null,
                    'remarks' => $m->remarks,
                    'movement_date' => $m->movement_date ? $m->movement_date->format('d M, Y') : '',
                    'user_name' => $m->user_name,
                ];
            });

        return response()->json([
            'stock' => [
                'id' => $stock->id,
                'item_code' => $stock->item_code,
                'item_name' => $stock->item_name,
                'unit' => $stock->unit,
                'current_stock' => (float) $stock->current_stock,
                'min_stock_level' => (float) $stock->min_stock_level,
                'location' => $stock->location,
            ],
            'movements' => $movements,
        ]);
    }
}
