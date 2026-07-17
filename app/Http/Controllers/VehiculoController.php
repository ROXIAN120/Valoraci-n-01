<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtener todos los vehiculos de la base de datos
        $vehiculos = Vehiculo::all();
        // Retornar la vista index de blade con los datos
        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retornar la vista con el formulario para crear
        return view('vehiculos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos que vienen del formulario
        $request->validate([
            'placa' => 'required|max:20|unique:vehiculos',
            'marca' => 'required|max:50',
            'modelo' => 'required|max:50',
            'anio' => 'required|integer',
            'color' => 'required|max:30',
        ]);

        // Crear el registro en la base de datos
        Vehiculo::create($request->all());

        // Redireccionar al index con un mensaje de exito
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehiculo $vehiculo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehiculo $vehiculo)
    {
        // Retornar la vista de editar pasando los datos del vehiculo seleccionado
        return view('vehiculos.edit', compact('vehiculo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehiculo $vehiculo)
    {
        // Validar los datos
        $request->validate([
            'placa' => 'required|max:20|unique:vehiculos,placa,' . $vehiculo->id,
            'marca' => 'required|max:50',
            'modelo' => 'required|max:50',
            'anio' => 'required|integer',
            'color' => 'required|max:30',
        ]);

        // Actualizar el vehiculo
        $vehiculo->update($request->all());

        // Redireccionar
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehiculo $vehiculo)
    {
        // Eliminar el vehiculo
        $vehiculo->delete();

        // Redireccionar
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado exitosamente.');
    }
}
