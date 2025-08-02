<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTableRequest;
use App\Models\Table;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TableController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:manager|cashier');
    }

    /**
     * Display a listing of tables.
     */
    public function index(): View
    {
        $tables = Table::orderBy('name')->paginate(15);
        return view('tables.index', compact('tables'));
    }

    /**
     * Show the form for creating a new table.
     */
    public function create(): View
    {
        return view('tables.create');
    }

    /**
     * Store a newly created table in storage.
     */
    public function store(StoreTableRequest $request): RedirectResponse
    {
        Table::create($request->validated());

        return redirect()
            ->route('tables.index')
            ->with('success', 'Table created successfully.');
    }

    /**
     * Show the form for editing the specified table.
     */
    public function edit(Table $table): View
    {
        return view('tables.edit', compact('table'));
    }

    /**
     * Update the specified table in storage.
     */
    public function update(StoreTableRequest $request, Table $table): RedirectResponse
    {
        $table->update($request->validated());

        return redirect()
            ->route('tables.index')
            ->with('success', 'Table updated successfully.');
    }

    /**
     * Remove the specified table from storage.
     */
    public function destroy(Table $table): RedirectResponse
    {
        $table->delete();

        return redirect()
            ->route('tables.index')
            ->with('success', 'Table deleted successfully.');
    }
}
