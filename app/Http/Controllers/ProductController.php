<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = [
            [
                'id' => 1,
                'product_name' => 'Matcha Coffee',
                'price' => '50.00',
                'category_id' => '1101'
            ],
            [
                'id' => 2,
                'product_name' => 'Chocolate Chips',
                'price' => '60.00',
                'category_id' => '1102'
            ],
        ];
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
