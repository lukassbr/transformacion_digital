<?php
namespace App\Http\Controllers\CRM;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\ContactNote;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index(){ $customers = Customer::paginate(20); return view('crm.customers.index', compact('customers')); }
    public function create(){ return view('crm.customers.create'); }
    public function store(Request $r){
        $r->validate(['name'=>'required']);
        Customer::create($r->only(['name','email','phone','address','rut']));
        return redirect()->route('crm.customers.index')->with('success','Cliente creado');
    }
    public function show(Customer $customer){
        $notes = $customer->notes()->latest()->get();
        return view('crm.customers.show', compact('customer','notes'));
    }
    public function addNote(Request $r, Customer $customer){
        $r->validate(['note'=>'required']);
        ContactNote::create(['customer_id'=>$customer->id,'user_id'=>Auth::id(),'note'=>$r->note]);
        return back()->with('success','Nota agregada');
    }
}
