<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = Faq::orderBy('id', 'asc')->get();

        return response()->json([
            'status' => 200,
            'faqs' => $faqs,
        ]);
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
        $faqs = new Faq($request->all());
        $faqs->save();

        return response()->json([
            'message' => 'پرسش و پاسخ جدید ثبت شد',
            'faqs'  => $faqs,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Faq $faq)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Faq $faq)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faq $faq)
    {
        $faq->fill($request->only(['question', 'response']));
        $faq->save();

        return response()->json([
            'message' => 'پرسش و پاسخ ویرایش شد',
            'faq'  => $faq,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();
        
        return response()->json([
            'status' => 200,
            'faq' => $faq,
        ]);
    }
}
