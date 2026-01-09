<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DeliveryAgentController extends Controller
{
    public function index(Request $request)
    {
        $query = DeliveryAgent::withCount('orders')->latest();
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('company', 'LIKE', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status == 'active');
        }
        
        // Filter by country
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }
        
        $agents = $query->paginate(20);
        $countries = DeliveryAgent::distinct('country')->pluck('country');
        
        return view('admin.delivery-agents.index', compact('agents', 'countries'));
    }
    
    public function create()
    {
        return view('admin.delivery-agents.create');
    }
    
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:delivery_agents,email',
            'phone' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'company' => 'nullable|string|max:255',
            'vehicle_type' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
            'availability_zones' => 'nullable|string',
            'status' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $agent = DeliveryAgent::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'country' => $request->country,
                'company' => $request->company,
                'vehicle_type' => $request->vehicle_type,
                'vehicle_number' => $request->vehicle_number,
                'availability_zones' => $this->parseAvailabilityZones($request->availability_zones),
                'status' => $request->boolean('status', true),
                'rating' => 0,
                'total_deliveries' => 0,
            ]);
            
            return redirect()->route('admin.delivery-agents.index')
                ->with('success', 'Delivery agent created successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating delivery agent: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function show(DeliveryAgent $agent)
    {
        $agent->load(['orders' => function($query) {
            $query->orderBy('created_at', 'desc')->limit(10);
        }]);
        
        $stats = $agent->getPerformanceStats();
        
        return view('admin.delivery-agents.show', compact('agent', 'stats'));
    }
    
    public function edit(DeliveryAgent $agent)
    {
        return view('admin.delivery-agents.edit', compact('agent'));
    }
    
    public function update(Request $request, DeliveryAgent $agent)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:delivery_agents,email,' . $agent->id,
            'phone' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'company' => 'nullable|string|max:255',
            'vehicle_type' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
            'availability_zones' => 'nullable|string',
            'status' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $agent->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'country' => $request->country,
                'company' => $request->company,
                'vehicle_type' => $request->vehicle_type,
                'vehicle_number' => $request->vehicle_number,
                'availability_zones' => $this->parseAvailabilityZones($request->availability_zones),
                'status' => $request->boolean('status', true),
            ]);
            
            return redirect()->route('admin.delivery-agents.index')
                ->with('success', 'Delivery agent updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating delivery agent: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function destroy(DeliveryAgent $agent)
    {
        try {
            // Check if agent has assigned orders
            if ($agent->orders()->exists()) {
                return redirect()->back()
                    ->with('error', 'Cannot delete delivery agent that has assigned orders. Please reassign orders first.');
            }
            
            $agent->delete();
            
            return redirect()->route('admin.delivery-agents.index')
                ->with('success', 'Delivery agent deleted successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting delivery agent: ' . $e->getMessage());
        }
    }
    
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'agents' => 'required|array',
            'agents.*' => 'exists:delivery_agents,id',
        ]);
        
        $count = 0;
        
        switch ($request->action) {
            case 'activate':
                DeliveryAgent::whereIn('id', $request->agents)->update(['status' => true]);
                $count = count($request->agents);
                $message = "{$count} delivery agents activated successfully!";
                break;
                
            case 'deactivate':
                DeliveryAgent::whereIn('id', $request->agents)->update(['status' => false]);
                $count = count($request->agents);
                $message = "{$count} delivery agents deactivated successfully!";
                break;
                
            case 'delete':
                $agents = DeliveryAgent::whereIn('id', $request->agents)
                    ->whereDoesntHave('orders')
                    ->get();
                
                foreach ($agents as $agent) {
                    $agent->delete();
                    $count++;
                }
                
                $message = "{$count} delivery agents deleted successfully!";
                break;
        }
        
        return redirect()->back()->with('success', $message);
    }
    
    public function updateRating(Request $request, DeliveryAgent $agent)
    {
        $request->validate([
            'rating' => 'required|numeric|min:0|max:5',
        ]);
        
        try {
            $agent->updateRating($request->rating);
            
            return response()->json([
                'success' => true,
                'message' => 'Rating updated successfully!',
                'new_rating' => $agent->rating,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    
    private function parseAvailabilityZones($zones)
    {
        if (empty($zones)) {
            return null;
        }
        
        $parsed = array_map('trim', explode(',', $zones));
        return json_encode(array_filter($parsed));
    }
}