<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use App\Models\customers;
use App\Models\MaterialDispatch;
use App\Models\MaterialDispatchItem;
use App\Models\MaterialItem;
use App\Models\MaterialStock;
use App\Models\MaterialStockMovement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaterialItemController extends Controller
{
    public function index()
    {
        $customers = customers::whereIn('status', [
            'Yet to Start',
            'Progress'
        ])
            ->orderBy('client_name')
            ->get();

        $recentDispatches = MaterialDispatch::with([
            'customer',
            'items'
        ])
            ->orderBy('dispatch_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(6)
            ->get();

        $todayDispatchesCount = MaterialDispatch::whereDate('dispatch_date', Carbon::today())->count();
        $totalDispatchesCount = MaterialDispatch::count();
        $totalFreightSum = (float) (MaterialDispatch::sum('transport_charge') ?? 0);
        $stockItems = MaterialStock::orderBy('item_name')->get();

        return view('Reception.materialitems', compact(
            'customers',
            'recentDispatches',
            'todayDispatchesCount',
            'totalDispatchesCount',
            'totalFreightSum',
            'stockItems'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'from_location' => 'required',
            'to_location' => 'required',
            'transport_type' => 'required',
            'dispatch_date' => 'required',
            'item.*' => 'required',
            'quantity.*' => 'required',
            'unit.*' => 'required',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $userName = Auth::user()->name ?? session('username') ?? 'Receptionist';

                $dispatch = MaterialDispatch::create([
                    'customer_id' => $request->customer_id,
                    'person_name' => $request->person_name,
                    'from_location' => $request->from_location,
                    'to_location' => $request->to_location,
                    'transport_type' => $request->transport_type,
                    'vehicle_no' => $request->vehicle_no,
                    'transport_charge' => $request->transport_charge ?? 0,
                    'dispatch_date' => $request->dispatch_date,
                    'user_name' => $userName,
                ]);

                foreach ($request->item as $key => $item) {
                    if (!empty($item)) {
                        $qty = (float) $request->quantity[$key];
                        $stockId = $request->material_stock_id[$key] ?? null;

                        if (!empty($stockId)) {
                            $stock = MaterialStock::where('id', $stockId)->lockForUpdate()->firstOrFail();
                            if ($qty > (float) $stock->current_stock) {
                                throw new \Exception("Insufficient warehouse stock for '{$stock->item_name}'. Available: {$stock->current_stock} {$stock->unit}, Requested: {$qty} {$stock->unit}.");
                            }

                            $previousStock = (float) $stock->current_stock;
                            $newStock = $previousStock - $qty;
                            $stock->current_stock = $newStock;
                            $stock->save();

                            MaterialStockMovement::create([
                                'material_stock_id' => $stock->id,
                                'movement_type' => 'out',
                                'quantity' => $qty,
                                'previous_stock' => $previousStock,
                                'new_stock' => $newStock,
                                'reference_type' => 'dispatch',
                                'reference_id' => $dispatch->id,
                                'customer_id' => $dispatch->customer_id,
                                'remarks' => 'Dispatched to ' . $dispatch->to_location,
                                'movement_date' => $dispatch->dispatch_date,
                                'user_name' => $userName,
                            ]);
                        }

                        MaterialDispatchItem::create([
                            'dispatch_id' => $dispatch->id,
                            'material_stock_id' => !empty($stockId) ? $stockId : null,
                            'item' => $item,
                            'quantity' => $qty,
                            'unit' => $request->unit[$key],
                            'description' => $request->description[$key] ?? null,
                        ]);
                    }
                }
            });

            return redirect()->route('receptionmaterialitems')->with('success', 'Outward Material Dispatch Challan generated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
