<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    // lista inventario (admin)
    public function index(){
        $products = Product::paginate(20);
        return view('admin.inventory.index', compact('products'));
    }

    // formulario ajuste
    public function adjustForm($id){
        $product = Product::findOrFail($id);
        return view('admin.inventory.adjust', compact('product'));
    }

    // procesar ajuste
    public function adjust(Request $r,$id){
        $p = Product::findOrFail($id);
        $r->validate(['type'=>'required|in:entrada,salida,ajuste','quantity'=>'required|integer|min:1','reason'=>'nullable|string']);
        $qty = (int)$r->quantity;
        if($r->type === 'entrada') $p->increment('stock',$qty);
        elseif($r->type === 'salida') $p->decrement('stock',$qty);
        else $p->update(['stock'=>$qty]); // ajuste directo puede reemplazar stock

        StockMovement::create([
            'product_id'=>$p->id,
            'type'=>$r->type,
            'quantity'=>$qty,
            'reason'=>$r->reason,
            'user_id'=>Auth::id()
        ]);

        return redirect()->route('admin.inventory.index')->with('success','Stock actualizado');
    }
}
