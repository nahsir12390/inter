<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\SettingService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $settingService;
    protected $cart;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
        $this->cart = new Cart();
    }

    public function index()
    {
        $cartItems = $this->cart->items();
        $subtotal = $this->cart->total();
        
        // Calculate tax and shipping (shipping is 0 for international as per your requirement)
        $taxRate = $this->settingService->taxRate();
        $taxAmount = $this->settingService->calculateTax($subtotal);
        $shippingAmount = 0; // No shipping included as per your requirement
        $total = $subtotal + $taxAmount + $shippingAmount;
        
        return view('frontend.cart.index', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'taxAmount' => $taxAmount,
            'taxRate' => $taxRate,
            'shippingAmount' => $shippingAmount,
            'total' => $total,
            'currencySymbol' => $this->settingService->currencySymbol(),
        ]);
    }

     public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        try {
            $product = Product::findOrFail($request->product_id);
            
            // Check if variant exists and is active
            $variant = null;
            if ($request->variant_id) {
                $variant = ProductVariant::where('id', $request->variant_id)
                    ->where('product_id', $product->id)
                    ->where('is_active', true)
                    ->firstOrFail();
            }
            
            // Check stock
            if ($variant) {
                if ($variant->quantity < $request->quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient stock for selected variant.'
                    ]);
                }
            } elseif ($product->track_quantity && $product->quantity < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock for this product.'
                ]);
            }
            
            // Get attributes if any
            $attributes = [];
            if ($request->has('attributes')) {
                $attributes = $request->attributes;
            }
            
            $item = $this->cart->add(
                $request->product_id,
                $request->quantity,
                $attributes,
                $request->variant_id
            );
            
            $cartCount = $this->cart->count();
            $cartTotal = $this->cart->total();
            
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart!',
                'cart_count' => $cartCount,
                'cart_total' => $this->settingService->formatPrice($cartTotal),
                'item' => $item
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            $item = $this->cart->getItem($request->key);
            
            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item not found in cart.'
                ]);
            }
            
            // Check stock
            $maxQuantity = $this->cart->getMaxQuantity($item);
            if ($request->quantity > $maxQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only ' . $maxQuantity . ' items available.'
                ]);
            }
            
            $updatedItem = $this->cart->update($request->key, $request->quantity);
            
            if (!$updatedItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update cart item.'
                ]);
            }
            
            $cartCount = $this->cart->count();
            $cartTotal = $this->cart->total();
            $itemTotal = $updatedItem['price'] * $updatedItem['quantity'];
            
            return response()->json([
        'success' => true,
        'message' => 'Cart updated successfully!',
        'cart_count' => $cartCount,
        'cart_total' => $this->settingService->formatPrice($cartTotal),
        'item_total' => $this->settingService->formatPrice($itemTotal), // This is important
        'item' => $updatedItem
    ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function remove(Request $request)
    {
        $request->validate([
            'key' => 'required'
        ]);

        try {
            $this->cart->remove($request->key);
            
            $cartCount = $this->cart->count();
            $cartTotal = $this->cart->total();
            
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart.',
                'cart_count' => $cartCount,
                'cart_total' => $this->settingService->formatPrice($cartTotal)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function clear()
    {
        $this->cart->clear();
        
        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully.',
            'cart_count' => 0,
            'cart_total' => $this->settingService->formatPrice(0)
        ]);
    }

    public function getCartCount()
    {
     return response()->json([
        'count' => $this->cart->count(),
        'total' => $this->settingService->formatPrice($this->cart->total())
    ]);
    }

    public function getCartSummary()
    {
        $cartItems = $this->cart->items();
        $subtotal = $this->cart->total();
        $taxAmount = $this->settingService->calculateTax($subtotal);
        $shippingAmount = 0; // No shipping
        $total = $subtotal + $taxAmount + $shippingAmount;
        
        return response()->json([
            'items' => $cartItems,
            'summary' => [
                'subtotal' => $this->settingService->formatPrice($subtotal),
                'tax' => $this->settingService->formatPrice($taxAmount),
                'tax_rate' => $this->settingService->taxRate(),
                'shipping' => $this->settingService->formatPrice($shippingAmount),
                'total' => $this->settingService->formatPrice($total),
            ],
            'count' => $this->cart->count()
        ]);
    }
}