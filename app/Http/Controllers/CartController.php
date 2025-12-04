<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\UserOrderCount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Notifications\NewOrderNotification;
class CartController extends Controller
{
     
    public function index()
    {
        $cart = Cart::firstOrCreate(
            ['user_id' => Auth::id()]
        );
    
        $items = $cart->items()->with('product.store')->get();
    
       
        $subtotal = $items->sum(function($item){
            return $item->price * $item->quantity;
        });
    
        $stores = $items->pluck('product.store')->unique('id');
    
       
        $delivery_fee = $stores->sum('delivery_price');
    
        
        $userOrderCount = UserOrderCount::firstOrCreate(
            ['user_id' => Auth::id()]
        );
    
        $discount = 0.05 * $userOrderCount->order_count * $subtotal; 
        $discount = min($discount, $subtotal * 0.2); 
    
        $total = $subtotal + $delivery_fee - $discount;
    
        return view('cart.index', compact('items', 'subtotal', 'delivery_fee', 'discount', 'total', 'stores'));
    }
    
      
      
public function add(Request $request, $productId)
{
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'يجب تسجيل الدخول أولاً لإضافة منتجات إلى السلة.');
    }

    $product = Product::findOrFail($productId);
    $requestedQty = max(1, (int)$request->input('quantity', 1));

    if ($product->quantity < $requestedQty) {
        return redirect()->back()->with('error', 'الكمية المطلوبة غير متوفرة في المخزون.');
    }

    $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

    $item = $cart->items()->where('product_id', $product->id)->first();

    if ($item) {
        if ($product->quantity < $item->quantity + $requestedQty) {
            return redirect()->back()->with('error', 'لا توجد كمية كافية لزيادة عدد الوحدات.');
        }
        $item->quantity += $requestedQty;
        $item->save();
    } else {
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity'   => $requestedQty,
            'price'      => $product->price,
        ]);
    }

    
    $product->quantity -= $requestedQty;
    $product->save();

    
    $cart_count = $cart->items()->sum('quantity');
    session()->put('cart_count', $cart_count);

    return redirect()->back()->with('success', 'تمت إضافة المنتج إلى السلة بنجاح ✅');
}

     
      public function update(Request $request, $itemId)
      {
          $item = CartItem::whereHas('cart', function($q){
              $q->where('user_id', Auth::id());
          })->findOrFail($itemId);
      
          $newQty = max(1, (int)$request->input('quantity', 1));
          $product = $item->product;
      
          $difference = $newQty - $item->quantity;
      
          if ($difference > 0) {
              
              if ($product->quantity < $difference) {
                  return redirect()->back()->with('error', 'Not enough stock available to increase quantity.');
              }
              $product->quantity -= $difference;
          } else {
              
              $product->quantity += abs($difference);
          }
      
          $product->save();
          $item->quantity = $newQty;
          $item->save();
      
          return redirect()->back()->with('success', 'Cart updated.');
      }
      
  
    
    
      public function remove($itemId)
{
    $item = CartItem::whereHas('cart', function($q){
        $q->where('user_id', Auth::id());
    })->findOrFail($itemId);

    $product = $item->product;

   
    $product->quantity += $item->quantity;
    $product->save();

    $item->delete();

    return redirect()->back()->with('success', 'Product removed from cart.');
}

  
      
      public function checkout(Request $request)
      {

          
    $request->validate([
        'address' => 'required|string|max:255',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ], [
        'address.required' => 'يجب إدخال عنوان التوصيل أولاً.',
        'latitude.required' => 'يجب تحديد موقعك على الخريطة.',
        'longitude.required' => 'يجب تحديد موقعك على الخريطة.',
    ]);
          $cart = Cart::where('user_id', Auth::id())->firstOrFail();
          $items = $cart->items()->with('product.store')->get();
      
          if ($items->isEmpty()) {
              return redirect()->back()->with('error', 'Cart is empty.');
          }
      
          DB::transaction(function() use ($items, $cart,$request) {
              $subtotal = $items->sum(function($item){
                  return $item->price * $item->quantity;
              });
      
              
              $store = $items->first()->product->store;
              $delivery_fee = $store->delivery_price;
      
              
              $userOrderCount = UserOrderCount::firstOrCreate(['user_id' => Auth::id()]);
              $discount = 0.05 * $userOrderCount->order_count * $subtotal;
              $discount = min($discount, $subtotal * 0.2); 
      
              $total = $subtotal + $delivery_fee - $discount;
      
              
              $order = Order::create([
                  'user_id' => Auth::id(),
                  'store_id' => $store->id,
                  'subtotal' => $subtotal,
                  'delivery_price' => $delivery_fee,
                  'discount' => $discount,
                  'total' => $total,
                  'address' => $request->address,
                  'latitude' => $request->latitude,
                  'longitude' => $request->longitude,
              ]);

              
            
              foreach ($items as $item) {
                  OrderItem::create([
                      'order_id' => $order->id,
                      'product_id' => $item->product_id,
                      'quantity' => $item->quantity,
                      'price' => $item->price,
                  ]);
              }
      
             
              $userOrderCount->order_count += 1;
              $userOrderCount->save();
      
              
              $cart->items()->delete();
      
              
              $admin = User::where('role', 'admin')->first();
              if ($admin) {
                  $admin->notify(new \App\Notifications\NewOrderNotification($order));
              }
          });
      
          return redirect()->route('cart.index')->with('success', 'تم تأكيد وارسال طلبك بنجاح  يمكنك استعراض طلبك ومراقبة حالته .');
      }
      
  }
