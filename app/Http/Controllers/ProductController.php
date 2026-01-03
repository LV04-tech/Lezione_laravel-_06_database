<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
   public function store(Request $request){

    //   dd($request->all());
    // andiamo a recuperare i dati del form 

    $name= $request->name;
    // $name= $request->input('name');  in tutti e due versioni e corretta la sintassi scritta

    $description = $request->description;
    $price = $request->price;
     
    //METODO SALVARE DATI DB 1
    //creo un nuovo oggetto di classe Product 
      $product= new Product();
    
    //   valorizzando i campi dell'oggetto $product
      $product->name = $name;
      $product->description = $description;
      $product->price = $price;
      
    //   dd($product);
      //qui sto salvando il mio prodotto in db
      $product->save();

      //METODO SALVARE DATI DB 2
     // MASS ASSIGNMENT
    //  questo metodo ci permette di fre un salvattaggio senza usare il metodo 1
    Product::create([
        'name' => $name,
        'description' => $description,
        'price' => $price,

    ]);

      return redirect()->back();
}

    public function index(){
        //sto richiedendo al mio db tutti gli elementi all'interno della tabella products
        $product=Product::all();
        return view ('product.index',['product'=> $products]);
}


}
