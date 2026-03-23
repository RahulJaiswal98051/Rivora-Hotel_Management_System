<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf; 


class TableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tables = Table::all();
        return view('admin.tables.index', compact('tables'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tables.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'T_number' => 'required|integer|unique:tables',
        ]);

        $table = Table::create([
            'T_number' => $request->T_number,
            'qr_code' => '', // Generates below
        ]);

        $table->update(['qr_code' => route('table.menu', $table->id)]);

        return redirect()->route('tables.index')->with('success', 'Table created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Table $table)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Table $table)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Table $table)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Table $table)
    {
        $table->delete();
        return redirect()->route('tables.index')->with('success', 'Table deleted successfully.');
    }

    /**
     * Scan QR: Identify table, set session, redirect to menu
     */
    public function scanQR(Table $table)
    {
        // Store table number in session
        session()->put('table_number', $table->T_number);

        return redirect()->route('menu.index')->with('success', 'Welcome to Table ' . $table->T_number . '. You can now order.');
    }

    /**
     * Display QR Code in browser for printing
     */
    public function viewQR(Table $table)
    {
        $url = route('table.menu', $table->id);
        return view('admin.tables.qr', compact('table', 'url'));
    }

    public function generateQR(Table $table)
    {
        // Use named route to get the correct dynamic URL
        $url = route('table.menu', $table->id);
        
        // Generate QR code as PNG and base64 encode it for DomPDF
        $qrImage = base64_encode(QrCode::format('png')->size(250)->generate($url));

        $pdf = Pdf::loadView('admin.tables.qr-pdf', compact('table', 'url', 'qrImage'));
        
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Table_' . $table->T_number . '_QR.pdf');
    }

}
