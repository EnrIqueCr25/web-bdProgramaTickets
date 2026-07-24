<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Ticket;
use App\Models\RutaTicket;
use App\Models\AtencionTicket;
use App\Models\User;

class BandejaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        if ($user->esAlumno()) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Obtener tickets asignados al usuario actual
        if ($user->esAdministrador()) {
            // Administrador ve tickets enviados sin asignar y tickets asignados a él
            $ticketsEnviados = Ticket::where('estado', 'enviado')
                ->whereDoesntHave('rutas')
                ->pluck('id_ticket');
            
            $ticketsAsignadosAEl = RutaTicket::where('usuario_destino', $user->id)
                ->select('id_ticket')
                ->distinct()
                ->pluck('id_ticket');
            
            $todosLosTickets = $ticketsEnviados->merge($ticketsAsignadosAEl)->unique();
            
            $ticketsAsignados = Ticket::whereIn('id_ticket', $todosLosTickets)
                ->with(['creador', 'rutas.destino'])
                ->orderBy('fecha_ultimo_movimiento', 'desc')
                ->get();
        } else {
            // Trabajador ve solo tickets donde es el destino en alguna ruta
            $ticketsIds = RutaTicket::where('usuario_destino', $user->id)
                ->select('id_ticket')
                ->distinct()
                ->pluck('id_ticket');
            
            $ticketsAsignados = Ticket::whereIn('id_ticket', $ticketsIds)
                ->with(['creador', 'rutas.destino'])
                ->orderBy('fecha_ultimo_movimiento', 'desc')
                ->get();
        }

        return view('bandeja.index', compact('ticketsAsignados'));
    }

    public function atender($id)
    {
        $user = Auth::user();
        $ticket = Ticket::with(['creador', 'rutas', 'atenciones'])->findOrFail($id);

        if ($user->esAlumno()) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Verificar que el ticket esté asignado al usuario
        if (!$user->esAdministrador()) {
            $ultimaRuta = RutaTicket::where('id_ticket', $id)
                ->orderBy('fecha', 'desc')
                ->first();
            
            if (!$ultimaRuta || $ultimaRuta->usuario_destino != $user->id) {
                abort(403, 'No tienes permiso para atender este ticket.');
            }
        }

        return view('bandeja.atender', compact('ticket'));
    }

    public function guardarAtencion(Request $request, $id)
    {
        $user = Auth::user();
        $ticket = Ticket::findOrFail($id);

        if ($user->esAlumno()) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $request->validate([
            'descripcion_atencion' => 'required|string',
            'archivo_adjunto' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png',
        ]);

        $archivo = null;
        if ($request->hasFile('archivo_adjunto')) {
            $archivo = $request->file('archivo_adjunto')->store('atenciones', 'public');
        }

        AtencionTicket::create([
            'id_ticket' => $ticket->id_ticket,
            'usuario_atendio' => $user->id,
            'descripcion_atencion' => $request->descripcion_atencion,
            'archivo_adjunto' => $archivo,
            'fecha_atencion' => now(),
        ]);

        $ticket->update([
            'estado' => 'atendido',
            'fecha_ultimo_movimiento' => now(),
        ]);

        return redirect()->route('bandeja.index')
            ->with('success', 'Atención registrada correctamente.');
    }

    public function enviar($id)
    {
        $user = Auth::user();
        $ticket = Ticket::findOrFail($id);

        if ($user->esAlumno()) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $usuarios = User::where('id', '!=', $user->id)
            ->whereHas('rol', function($query) {
                $query->whereIn('nombre', ['Trabajador', 'Administrador']);
            })
            ->with('rol')
            ->get();

        return view('bandeja.enviar', compact('ticket', 'usuarios'));
    }

    public function guardarEnvio(Request $request, $id)
    {
        $user = Auth::user();
        $ticket = Ticket::findOrFail($id);

        if ($user->esAlumno()) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $request->validate([
            'usuario_destino' => 'required|exists:users,id',
            'accion' => 'required|in:atender,conocimiento,visto_bueno',
        ]);

        if ($request->usuario_destino == $user->id) {
            return back()->withErrors(['usuario_destino' => 'No puedes enviar el ticket a ti mismo.']);
        }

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

        return redirect()->route('bandeja.index')
            ->with('success', 'Ticket enviado correctamente.');
    }

    public function downloadArchivo($id)
    {
        $user = Auth::user();
        $atencion = AtencionTicket::findOrFail($id);

        if ($user->esAlumno() && $atencion->ticket->id_usuario_creador !== $user->id) {
            abort(403, 'No tienes permiso para descargar este archivo.');
        }

        if (!$atencion->archivo_adjunto) {
            abort(404, 'El archivo no existe.');
        }

        return Storage::disk('public')->download($atencion->archivo_adjunto);
    }
}
