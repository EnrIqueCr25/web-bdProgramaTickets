<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\User;
use App\Models\RutaTicket;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        if (!$user->esAdministrador()) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $tickets = Ticket::with(['creador', 'rutas.destino'])
            ->orderBy('fecha_creacion', 'desc')
            ->get();

        $estadisticas = [
            'total' => Ticket::count(),
            'borrador' => Ticket::where('estado', 'borrador')->count(),
            'enviado' => Ticket::where('estado', 'enviado')->count(),
            'en_proceso' => Ticket::where('estado', 'en_proceso')->count(),
            'atendido' => Ticket::where('estado', 'atendido')->count(),
            'cerrado' => Ticket::where('estado', 'cerrado')->count(),
        ];

        return view('admin.dashboard', compact('tickets', 'estadisticas'));
    }

    public function asignar($id)
    {
        $user = Auth::user();
        
        if (!$user->esAdministrador()) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $ticket = Ticket::with(['creador', 'rutas'])->findOrFail($id);
        
        $usuarios = User::whereHas('rol', function($query) {
            $query->whereIn('nombre', ['Trabajador', 'Administrador']);
        })->with('rol')->get();

        return view('admin.asignar', compact('ticket', 'usuarios'));
    }

    public function guardarAsignacion(Request $request, $id)
    {
        $user = Auth::user();
        
        if (!$user->esAdministrador()) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $request->validate([
            'usuario_destino' => 'required|exists:users,id',
            'accion' => 'required|in:atender,conocimiento,visto_bueno',
        ]);

        $ticket = Ticket::findOrFail($id);

        RutaTicket::create([
            'id_ticket' => $ticket->id_ticket,
            'usuario_origen' => $user->id,
            'usuario_destino' => $request->usuario_destino,
            'accion' => $request->accion,
            'fecha' => now(),
        ]);

        $ticket->update([
            'estado' => 'en_proceso',
            'fecha_ultimo_movimiento' => now(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Ticket asignado correctamente.');
    }

    public function cambiarEstado(Request $request, $id)
    {
        $user = Auth::user();
        
        if (!$user->esAdministrador()) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $request->validate([
            'estado' => 'required|in:cerrado,aprobado,rechazado,anulado',
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'estado' => $request->estado,
            'fecha_ultimo_movimiento' => now(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Estado del ticket actualizado correctamente.');
    }
}
