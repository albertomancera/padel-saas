<?php

use App\Models\Pista;
use App\Models\Reserva; // Añadimos el modelo Reserva
use Livewire\Component;
use Illuminate\Support\Facades\Auth; // Añadimos la herramienta de Sesiones

new class extends Component {
    
    public function iniciarReserva($pista_id)
    {
        // 1. Comprobamos si el usuario ha iniciado sesión
        if (!Auth::check()) {
            session()->flash('error', 'Debes iniciar sesión para poder reservar.');
            return;
        }

        $usuario = Auth::user();
        $pista = Pista::find($pista_id);

        // 2. Creamos la reserva REAL en la base de datos
        // (De momento la ponemos para mañana a las 18:00 como ejemplo)
        $dia_partido = now()->addDay()->format('Y-m-d'); // Ej: "2026-06-27"
        $hora_inicio_partido = '18:00:00';
        $hora_fin_partido = '20:00:00';

        $reserva = Reserva::create([
            'pista_id' => $pista->id,
            'user_id' => $usuario->id,
            'fecha' => $dia_partido,              // Guardamos el día
            'hora_inicio' => $hora_inicio_partido, // Guardamos la hora de inicio
            'hora_fin' => $hora_fin_partido,       // Guardamos la hora de fin
            'precio_total' => $pista->precio_hora * 2,
            'estado_pago' => 'pendiente'
        ]);

        // 3. Apuntamos al usuario a la reserva en la tabla pivote (reserva_user)
        $reserva->asistentes()->attach($usuario->id);
        session()->flash('mensaje', '¡Reserva confirmada con éxito a tu nombre! Revisa tu panel.');
    }

    public function with()
    {
        return [
            'pistas' => Pista::with('club')->where('estado', 'operativa')->get()
        ];
    }
}; ?>

<div class="max-w-7xl mx-auto p-6">
    <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Pistas Disponibles</h2>

    @if (session()->has('mensaje'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p>{{ session('mensaje') }}</p>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($pistas as $pista)
            <div class="bg-white rounded-xl shadow-md overflow-hidden border-t-4 transition hover:shadow-lg" 
                 style="border-color: {{ $pista->club->color_principal }}">
                
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">
                                {{ $pista->club->nombre }}
                            </p>
                            <h3 class="mt-1 text-xl font-bold text-gray-900">
                                {{ $pista->nombre }}
                            </h3>
                        </div>
                        <div class="w-10 h-10 rounded-full" style="background-color: {{ $pista->club->color_principal }}"></div>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-2xl font-extrabold text-gray-900">
                            {{ $pista->precio_hora }}€ <span class="text-sm font-medium text-gray-500">/hora</span>
                        </span>
                    </div>

                    <button wire:click="iniciarReserva({{ $pista->id }})" 
                            class="mt-6 w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-900 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900">
                        Reservar ahora
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>