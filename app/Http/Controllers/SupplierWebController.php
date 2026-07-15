<?php
namespace App\Http\Controllers;
use App\Models\{Admin,Category,Supplier}; use Illuminate\Http\Request;
class SupplierWebController extends Controller {
 private function data(array $extra=[]){return array_merge(['admin'=>Admin::with('profileImage')->find(session('admin_id'))],$extra);}
 public function index(Request $r){$suppliers=Supplier::with('category')->when($r->search,fn($q,$s)=>$q->where('supplier_name','like',"%$s%"))->paginate(9)->withQueryString();return view('suppliers.index',$this->data(compact('suppliers')+['categories'=>Category::all()]));}
 public function create(){return view('suppliers.form',$this->data(['supplier'=>new Supplier,'categories'=>Category::all()]));}
 public function show(Supplier $supplier){$supplier->load(['category','products']);return view('suppliers.show',$this->data(compact('supplier')));}
 public function store(Request $r){Supplier::create($this->validated($r));return redirect()->route('suppliers.index')->with('success','Supplier added successfully.');}
 public function edit(Supplier $supplier){return view('suppliers.form',$this->data(compact('supplier')+['categories'=>Category::all()]));}
 public function update(Request $r,Supplier $supplier){$supplier->update($this->validated($r));return redirect()->route('suppliers.index')->with('success','Supplier updated successfully.');}
 public function destroy(Supplier $supplier){if($supplier->products()->exists())return back()->with('error','This supplier is assigned to products and cannot be deleted.');$supplier->delete();return back()->with('success','Supplier deleted.');}
 private function validated(Request $r){return $r->validate(['supplier_name'=>'required|max:50','supplier_phone'=>'required|max:20','supplier_email'=>'required|email|max:150','category_id'=>'required|exists:tbl_categories,category_id','supplier_img'=>'nullable|max:255']);}
}
