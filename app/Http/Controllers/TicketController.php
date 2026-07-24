<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Ticket;
use App\Models\RutaTicket;
use App\Models\Rol;
use App\Models\User;

class TicketController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        if (!$user->esAlumno()) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $tickets = Ticket::where('id_usuario_creador', $user->id)
            ->with(['rutas.destino', 'atenciones'])
            ->orderBy('fecha_creacion', 'desc')
            ->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if (!$user->esAlumno()) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $motivos = [
            'Solicitud académica',
            'Consulta administrativa',
            'Reclamo',
            'Solicitud de documentos',
            'Problema con calificaciones',
            'Otro',
        ];

        return view('tickets.create', compact('motivos'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->esAlumno()) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $request->validate([
            'motivo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'archivo' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png',
        ]);

        $archivo = null;
        if ($request->hasFile('archivo')) {
            $archivo = $request->file('archivo')->store('tickets', 'public');
        }

        $ticket = Ticket::create([
            'id_usuario_creador' => $user->id,
            'motivo' => $request->motivo,
            'descripcion' => $request->descripcion,
            'archivo' => $archivo,
            'estado' => 'borrador',
            'fecha_creacion' => now(),
        ]);

        if ($request->has('enviar')) {
            return $this->enviar($ticket->id_ticket);
        }

        return redirect()->route('tickets.index')->with('success', 'Ticket guardado como borrador.');
    }

    public function show($id)
    {
        $user = Auth::user();
        $ticket = Ticket::with(['creador', 'rutas.origen', 'rutas.destino', 'atenciones.usuario'])
            ->findOrFail($id);

        if ($user->esAlumno() && $ticket->id_usuario_creador !== $user->id) {
            abort(403, 'No tienes permiso para ver este ticket.');
        }

        return view('tickets.show', compact('ticket'));
    }

    public function edit($id)
    {
        $user = Auth::user();
        $ticket = Ticket::findOrFail($id);

        if (!$user->esAlumno() || $ticket->id_usuario_creador !== $user->id) {
            abort(403, 'No tienes permiso para editar este ticket.');
        }

        if (!$ticket->puedeModificar()) {
            return redirect()->route('tickets.index')
                ->with('error', 'No puedes modificar un ticket que ya ha sido enviado.');
        }

        $motivos = [
            'Solicitud académica',
            'Consulta administrativa',
            'Reclamo',
            'Solicitud de documentos',
            'Problema con calificaciones',
            'Otro',
        ];

        return view('tickets.edit', compact('ticket', 'motivos'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $ticket = Ticket::findOrFail($id);

        if (!$user->esAlumno() || $ticket->id_usuario_creador !== $user->id) {
            abort(403, 'No tienes permiso para editar este ticket.');
        }

        if (!$ticket->puedeModificar()) {
            return redirect()->route('tickets.index')
                ->with('error', 'No puedes modificar un ticket que ya ha sido enviado.');
        }

        $request->validate([
            'motivo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'archivo' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png',
        ]);

        $archivo = $ticket->archivo;
        if ($request->hasFile('archivo')) {
            if ($archivo) {
                Storage::disk('public')->delete($archivo);
            }
            $archivo = $request->file('archivo')->store('tickets', 'public');
        }

        $ticket->update([
            'motivo' => $request->motivo,
            'descripcion' => $request->descripcion,
            'archivo' => $archivo,
        ]);

        if ($request->has('enviar')) {
            return $this->enviar($ticket->id_ticket);
        }

        return redirect()->route('tickets.index')->with('success', 'Ticket actualizado.');
    }

    public function enviar($id)
    {
        $user = Auth::user();
        $ticket = Ticket::findOrFail($id);

        if (!$user->esAlumno() || $ticket->id_usuario_creador !== $user->id) {
            abort(403, 'No tienes permiso para enviar este ticket.');
        }

        if ($ticket->estado !== 'borrador') {
            return redirect()->route('tickets.index')
                ->with('error', 'Este ticket ya ha sido enviado.');
        }

        $admin = User::whereHas('rol', function($query) {
            $query->where('nombre', 'Administrador');
        })->first();
        
        if (!$admin) {
            // Si no hay admin, buscar cualquier trabajador o admin
            $admin = User::whereHas('rol', function($query) {
                $query->whereIn('nombre', ['Administrador', 'Trabajador']);
            })->first();
        }

        if (!$admin) {
            return redirect()->route('tickets.index')
                ->with('error', 'No se encontró un administrador para asignar el ticket.');
        }

        $ticket->update([
            'estado' => 'enviado',
            'fecha_ultimo_movimiento' => now(),
        ]);

        RutaTicket::create([
            'id_ticket' => $ticket->id_ticket,
            'usuario_origen' => $user->id,
            'usuario_destino' => $admin->id,
            'accion' => 'atender',
            'fecha' => now(),
        ]);

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket enviado correctamente.');
    }

    public function downloadArchivo($id)
    {
        $user = Auth::user();
        $ticket = Ticket::findOrFail($id);

        if ($user->esAlumno() && $ticket->id_usuario_creador !== $user->id) {
            abort(403, 'No tienes permiso para descargar este archivo.');
        }

        if (!$ticket->archivo) {
            abort(404, 'El archivo no existe.');
        }

        return Storage::disk('public')->download($ticket->archivo);
    }
}
