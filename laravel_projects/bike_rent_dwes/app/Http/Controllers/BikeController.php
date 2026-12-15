<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BikeController extends Controller
{
    public function create(): View
    {
        return view('admin.bikes.create', ['bike' => new Bike()]);
    }

    public function store(Request $request)
    {
        Bike::create($request->validate($this->bikeValidationRules()));

        return redirect()->route('admin.panel')
            ->with('success', 'Bicicleta creada correctamente.');
    }

    public function edit(Bike $bike): View
    {
        return view('admin.bikes.edit', compact('bike'));
    }

    public function update(Request $request, Bike $bike)
    {
        $bike->update($request->validate($this->bikeValidationRules($bike)));

        return redirect()->route('admin.panel')
            ->with('success', 'Bicicleta actualizada correctamente.');
    }

    public function destroy(Bike $bike)
    {
        if ($bike->bookings()->exists()) {
            return redirect()->route('admin.panel')
                ->with('error', 'No se puede eliminar una bicicleta con reservas asociadas. Puedes marcarla como retirada.');
        }

        $bike->delete();

        return redirect()->route('admin.panel')
            ->with('success', 'Bicicleta eliminada correctamente.');
    }

    public function index()
    {
        $bikes = Bike::query()
            ->where('status', '!=', 'retired')
            ->orderBy('id')
            ->get();

        return view('bikes.index', compact('bikes'));
    }

    public function show(Bike $bike)
    {
        return view('bikes.show', compact('bike'));
    }

    private function bikeValidationRules(?Bike $bike = null): array
    {
        $serialNumber = Rule::unique('bikes', 'serial_number');

        if ($bike !== null) {
            $serialNumber->ignore($bike->id);
        }

        return [
            'serial_number' => [
                'required',
                'string',
                'max:255',
                $serialNumber,
            ],
            'model' => ['required', 'string', 'max:255'],
            'price_per_hour' => ['required', 'numeric', 'between:0.01,9999.99'],
            'status' => ['required', Rule::in(['available', 'maintenance', 'retired'])],
        ];
    }
}