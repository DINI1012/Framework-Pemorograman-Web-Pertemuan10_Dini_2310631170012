<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
            // Membuat query builder dari model Product
            $query = Product::query();

            // --- FITUR SEARCH ---
            if ($request->has('search') && $request->search != '') {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'like', '%' . $search . '%')
                        ->orWhere('information', 'like', '%' . $search . '%');
                    });
                }

            // --- FITUR SORTING ---
            $sortBy = $request->get('sort_by', 'id'); // default: id
            $direction = $request->get('direction', 'asc'); // default: asc

            // Validasi kolom yang bisa di-sort
            $allowedSorts = ['unit', 'type', 'information', 'qty', 'producer'];
            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $direction);
            }
            try {
                Product::create($validasi_data);
                return redirect()->route('product-index')->with('success', 'Product created successfully.');
            } catch (\Exception $e) {

            // Gunakan query yang sudah difilter
            $data = $query->paginate(5);
        return view('master-data.product-master.index-product', compact('data'));
            }
        }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master-data.product-master.create-product');   
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validasi input data
        $validasi_data = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|string|max:100',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:0',
            'producer' => 'nullable|string|max:255',
        ]);

        // Proses simpan data ke dalam database
        Product::create($validasi_data);

        return redirect()->back()->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.detail-product', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.edit-product', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'producer' => 'nullable|string|max:255',
        ]);
        $product = Product::findOrFail($id);
        $product->update([
            'product_name' => $request->product_name,
            'unit' => $request->unit,
            'type' => $request->type,
            'information' => $request->information,
            'qty' => $request->qty,
            'producer' => $request->producer,   
        ]);
        try {
            $product = Product::findOrFail($id);
            $product->update($request->all());
            return redirect()->route('product-index')->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
        return redirect()->back()->with('success', 'Product updated successfully.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            return redirect()->back()->with('success', 'Product deleted successfully.');
        }
        return redirect()->back()->with('error', 'Product not found.');

        // $delete = Product::where('type','kue')->delete();

        // if($delete){
        //     return redirect()->route('product-index')->with('success', 'Product deleted successfully.');
        // } else {
        //     return redirect()->route('product-index')->with('error', 'Product not found.');
        // }


        // $product = Product::find($id);
        // if ($product) {
        //     $product->delete();
        //     return redirect()->route('product-index')->with('success', 'Product deleted successfully.');
        // }
        // return redirect()->route('product-index')->with('error', 'Product not found.');
    }
}
