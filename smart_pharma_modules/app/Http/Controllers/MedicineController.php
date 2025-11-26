<?php
namespace App\\Http\\Controllers;
use App\\Models\\Medicine;
use Illuminate\\Http\\Request;

class MedicineController extends Controller {
    public function searchForm(){ return view('medicine.search'); }
    public function search(Request $r){
        $r->validate(['query'=>'required']);
        $med = Medicine::where('name','LIKE',"%{$r->query}%")
                ->orWhere('salt','LIKE',"%{$r->query}%")
                ->get();
        return view('medicine.search',compact('med'));
    }
}
?>