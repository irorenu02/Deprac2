<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipmentRequest;
use App\Models\Equipment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the current user's equipment.
     */
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'category' => (string) $request->input('category', ''),
            'availability_status' => (string) $request->input('availability_status', ''),
        ];

        $query = Equipment::query()->forUser((int) Auth::id());

        if ($filters['search'] !== '') {
            $query->search($filters['search']);
        }

        if (in_array($filters['category'], Equipment::CATEGORIES, true)) {
            $query->where('category', $filters['category']);
        }

        if (in_array($filters['availability_status'], Equipment::STATUSES, true)) {
            $query->where('availability_status', $filters['availability_status']);
        }

        $equipment = $query->latest()->paginate(10)->withQueryString();

        return view('equipment.index', [
            'equipment' => $equipment,
            'filters' => $filters,
            'categories' => Equipment::CATEGORIES,
            'statuses' => Equipment::STATUSES,
        ]);
    }

    /**
     * Show the form for creating a new piece of equipment.
     */
    public function create(): View
    {
        return view('equipment.create', [
            'categories' => Equipment::CATEGORIES,
            'statuses' => Equipment::STATUSES,
        ]);
    }

    /**
     * Store a newly created piece of equipment in storage.
     */
    public function store(EquipmentRequest $request): RedirectResponse
    {
        Equipment::create([
            ...$request->validated(),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('equipment.index')
            ->with('status', 'Equipment added successfully.');
    }

    /**
     * Display the specified piece of equipment.
     */
    public function show(string $id): View
    {
        return view('equipment.show', [
            'equipment' => $this->findEquipment($id),
        ]);
    }

    /**
     * Show the form for editing the specified piece of equipment.
     */
    public function edit(string $id): View
    {
        return view('equipment.edit', [
            'equipment' => $this->findEquipment($id),
            'categories' => Equipment::CATEGORIES,
            'statuses' => Equipment::STATUSES,
        ]);
    }

    /**
     * Update the specified piece of equipment in storage.
     */
    public function update(EquipmentRequest $request, string $id): RedirectResponse
    {
        $equipment = $this->findEquipment($id);
        $equipment->update($request->validated());

        return redirect()->route('equipment.index')
            ->with('status', 'Equipment updated successfully.');
    }

    /**
     * Remove the specified piece of equipment from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $this->findEquipment($id)->delete();

        return redirect()->route('equipment.index')
            ->with('status', 'Equipment deleted successfully.');
    }

    /**
     * Only allow users to access their own equipment.
     */
    private function findEquipment(string $id): Equipment
    {
        return Equipment::query()
            ->forUser((int) Auth::id())
            ->findOrFail($id);
    }
}
