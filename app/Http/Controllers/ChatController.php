<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function contacto(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('visitante');
        }

        $activeTab = $request->get('tab', 'administrador');
        $query = $request->get('q', '');
        $terapeutaId = $request->get('terapeuta_id');

        // Si se especifica un terapeuta_id, cambiar el tab a terapeuta
        if ($terapeutaId) {
            $activeTab = 'terapeuta';
        }

        // Obtener administradores
        $administradoresQuery = User::where('role', UserRole::ADMIN);
        if (! empty($query)) {
            $administradoresQuery->where('name', 'like', "%{$query}%");
        }
        $administradores = $administradoresQuery->orderBy('name')->get();

        // Obtener terapeutas (empleados)
        $terapeutasQuery = User::where('role', UserRole::EMPLOYEE);
        if (! empty($query)) {
            $terapeutasQuery->where('name', 'like', "%{$query}%");
        }
        $terapeutas = $terapeutasQuery->orderBy('name')->get();

        return view('visitante.contacto', [
            'activeTab' => $activeTab,
            'administradores' => $administradores,
            'terapeutas' => $terapeutas,
            'query' => $query,
            'selectedTerapeutaId' => $terapeutaId,
        ]);
    }

    public function contactoTerapeuta(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('terapeuta');
        }

        $activeTab = $request->get('tab', 'visitante');
        $query = $request->get('q', '');

        // Obtener el employee del terapeuta
        $employee = $user->employee;
        $employeeId = $employee ? $employee->id : null;

        // Obtener nombres de pacientes ligados a este terapeuta para comparar con visitantes
        $pacientesLigadosNombres = collect();
        if ($employeeId) {
            $pacientesLigadosNombres = \App\Models\Patient::where('responsible_employee_id', $employeeId)
                ->get()
                ->map(function ($paciente) {
                    return [
                        'name' => strtolower(trim($paciente->name ?? '')),
                        'full_name' => strtolower(trim($paciente->full_name ?? '')),
                    ];
                });
        }

        // Obtener visitantes - solo los que le hayan enviado un mensaje anteriormente
        $visitantes = collect();
        if ($activeTab === 'visitante') {
            // Obtener IDs de visitantes que tienen conversaciones con este terapeuta
            $visitantesConMensajes = Conversation::where('especialista_id', $user->id)
                ->whereHas('visitante', function ($q) {
                    $q->where('role', UserRole::USER);
                })
                ->with('visitante')
                ->get()
                ->map(function ($conversation) {
                    return $conversation->visitante;
                })
                ->filter() // Filtrar nulos
                ->unique('id')
                ->filter(); // Filtrar de nuevo para asegurar que no haya nulos

            // Si hay búsqueda, filtrar por nombre
            if (! empty($query)) {
                $visitantes = $visitantesConMensajes->filter(function ($visitante) use ($query) {
                    return $visitante && stripos($visitante->name ?? '', $query) !== false;
                })->values();
            } else {
                $visitantes = $visitantesConMensajes->values();
            }

            // Ordenar por nombre (asegurándose de que el nombre existe)
            $visitantes = $visitantes->sortBy(function ($visitante) {
                return $visitante->name ?? '';
            })->values();
        }

        // Obtener terapeutas - mostrar todos
        $terapeutas = collect();
        if ($activeTab === 'terapeuta') {
            $terapeutasQuery = User::where('role', UserRole::EMPLOYEE)
                ->where('id', '!=', $user->id); // Excluir al terapeuta actual

            // Si hay búsqueda, filtrar por nombre
            if (! empty($query)) {
                $terapeutasQuery->where('name', 'like', "%{$query}%");
            }

            $terapeutas = $terapeutasQuery->orderBy('name')->get();
        }

        // Obtener administradores - mostrar todos
        $administradores = collect();
        if ($activeTab === 'administrador') {
            $administradoresQuery = User::where('role', UserRole::ADMIN);

            // Si hay búsqueda, filtrar por nombre
            if (! empty($query)) {
                $administradoresQuery->where('name', 'like', "%{$query}%");
            }

            $administradores = $administradoresQuery->orderBy('name')->get();
        }

        return view('terapeuta.contacto', [
            'activeTab' => $activeTab,
            'visitantes' => $visitantes,
            'administradores' => $administradores,
            'terapeutas' => $terapeutas,
            'pacientesLigadosNombres' => $pacientesLigadosNombres,
            'query' => $query,
        ]);
    }

    public function index(Request $request): View
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            if ($user->isUser()) {
                return redirect()->route('visitante');
            } elseif ($user->isEmployee()) {
                return redirect()->route('terapeuta');
            }
            abort(403, 'No autorizado');
        }

        // Si es visitante
        if ($user->isUser()) {
            $conversations = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }])
                ->where('visitante_id', $user->id)
                ->orderBy('last_message_at', 'desc')
                ->get();

            return view('visitante.chat', [
                'conversations' => $conversations,
            ]);
        }

        // Si es terapeuta
        if ($user->isEmployee()) {
            // Conversaciones donde el terapeuta es el especialista (con visitantes)
            $conversationsWithVisitors = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'visitante', 'especialista'])
                ->where('especialista_id', $user->id)
                ->whereHas('visitante', function ($q) {
                    $q->where('role', UserRole::USER);
                })
                ->orderBy('last_message_at', 'desc')
                ->get();

            // Conversaciones donde el terapeuta está como "visitante" pero el otro es admin
            // (usamos visitante_id para el terapeuta y especialista_id para el admin)
            $conversationsWithAdmins = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'visitante', 'especialista'])
                ->where('visitante_id', $user->id)
                ->whereHas('especialista', function ($q) {
                    $q->where('role', UserRole::ADMIN);
                })
                ->orderBy('last_message_at', 'desc')
                ->get();

            // Conversaciones donde el terapeuta está como "visitante" pero el otro es terapeuta
            $conversationsWithTerapeutas = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'visitante', 'especialista'])
                ->where('visitante_id', $user->id)
                ->whereHas('especialista', function ($q) {
                    $q->where('role', UserRole::EMPLOYEE);
                })
                ->orderBy('last_message_at', 'desc')
                ->get();

            // Combinar y ordenar todas las conversaciones
            $allConversations = $conversationsWithVisitors
                ->concat($conversationsWithAdmins)
                ->concat($conversationsWithTerapeutas)
                ->unique('id') // Eliminar conversaciones duplicadas por ID
                ->sortByDesc('last_message_at')
                ->values();

            return view('terapeuta.chat', [
                'conversations' => $allConversations,
            ]);
        }

        abort(403, 'No autorizado');
    }

    public function show(Request $request, int $id): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            if ($user->isUser()) {
                return redirect()->route('visitante');
            } elseif ($user->isEmployee()) {
                return redirect()->route('terapeuta');
            }
            abort(403, 'No autorizado');
        }

        // Si es visitante
        if ($user->isUser()) {
            $conversation = Conversation::with(['messages', 'visitante', 'especialista'])
                ->where('id', $id)
                ->where('visitante_id', $user->id)
                ->firstOrFail();

            // Marcar mensajes como leídos
            $conversation->messages()
                ->where('receiver_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $conversations = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'visitante', 'especialista'])
                ->where('visitante_id', $user->id)
                ->orderBy('last_message_at', 'desc')
                ->get();

            return view('visitante.chat', [
                'conversations' => $conversations,
                'activeConversation' => $conversation,
            ]);
        }

        // Si es terapeuta
        if ($user->isEmployee()) {
            $conversation = Conversation::with(['messages', 'visitante', 'especialista'])
                ->where('id', $id)
                ->where(function ($q) use ($user) {
                    $q->where('especialista_id', $user->id) // Conversaciones con visitantes
                        ->orWhere(function ($q2) use ($user) {
                            $q2->where('visitante_id', $user->id) // Conversaciones con admins o terapeutas
                                ->whereHas('especialista', function ($q3) {
                                    $q3->whereIn('role', [UserRole::ADMIN, UserRole::EMPLOYEE]);
                                });
                        });
                })
                ->firstOrFail();

            // Marcar mensajes como leídos
            $conversation->messages()
                ->where('receiver_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            // Si es AJAX, retornar solo el área de chat (vista parcial)
            // Verificar si el request tiene un parámetro 'partial' o si viene de carga dinámica
            $onlyChatArea = $request->get('partial') === '1' || $isAjax;

            if ($onlyChatArea) {
                // Retornar solo el área de chat para cargar en contacto-main-right
                return view('terapeuta.partials.chat-area', [
                    'activeConversation' => $conversation,
                ]);
            }

            // Si no es AJAX o partial, retornar vista completa (fallback)
            // Obtener todas las conversaciones del terapeuta
            $conversationsWithVisitors = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'visitante', 'especialista'])
                ->where('especialista_id', $user->id)
                ->whereHas('visitante', function ($q) {
                    $q->where('role', UserRole::USER);
                })
                ->orderBy('last_message_at', 'desc')
                ->get();

            $conversationsWithAdmins = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'visitante', 'especialista'])
                ->where('visitante_id', $user->id)
                ->whereHas('especialista', function ($q) {
                    $q->where('role', UserRole::ADMIN);
                })
                ->orderBy('last_message_at', 'desc')
                ->get();

            $conversationsWithTerapeutas = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'visitante', 'especialista'])
                ->where('visitante_id', $user->id)
                ->whereHas('especialista', function ($q) {
                    $q->where('role', UserRole::EMPLOYEE);
                })
                ->orderBy('last_message_at', 'desc')
                ->get();

            $allConversations = $conversationsWithVisitors
                ->concat($conversationsWithAdmins)
                ->concat($conversationsWithTerapeutas)
                ->unique('id')
                ->sortByDesc('last_message_at')
                ->values();

            return view('terapeuta.chat', [
                'conversations' => $allConversations,
                'activeConversation' => $conversation,
            ]);
        }

        abort(403, 'No autorizado');
    }

    public function create(int $especialistaId): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'No autorizado');
        }

        $especialista = User::where('id', $especialistaId)
            ->where('role', UserRole::EMPLOYEE)
            ->firstOrFail();

        // Buscar o crear conversación
        $conversation = Conversation::firstOrCreate(
            [
                'visitante_id' => $user->id,
                'especialista_id' => $especialista->id,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        return redirect()->route('chat.show', $conversation->id);
    }

    public function createTerapeuta(Request $request, int $userId): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403, 'No autorizado');
        }

        $otherUser = User::findOrFail($userId);

        // Si el otro usuario es visitante, crear conversación normal
        if ($otherUser->isUser()) {
            $conversation = Conversation::firstOrCreate(
                [
                    'visitante_id' => $otherUser->id,
                    'especialista_id' => $user->id,
                ],
                [
                    'last_message_at' => now(),
                ]
            );
        }
        // Si el otro usuario es admin, buscar conversación en ambas direcciones primero
        elseif ($otherUser->isAdministrator()) {
            $conversation = Conversation::where(function ($q) use ($user, $otherUser) {
                $q->where(function ($q2) use ($user, $otherUser) {
                    $q2->where('visitante_id', $user->id)
                        ->where('especialista_id', $otherUser->id);
                })
                    ->orWhere(function ($q3) use ($user, $otherUser) {
                        $q3->where('visitante_id', $otherUser->id)
                            ->where('especialista_id', $user->id);
                    });
            })->first();

            // Si no existe, crear una nueva (usando el terapeuta actual como visitante)
            if (! $conversation) {
                $conversation = Conversation::create([
                    'visitante_id' => $user->id,
                    'especialista_id' => $otherUser->id,
                    'last_message_at' => now(),
                ]);
            }
        }
        // Si el otro usuario es terapeuta, buscar conversación en ambas direcciones primero
        elseif ($otherUser->isEmployee()) {
            $conversation = Conversation::where(function ($q) use ($user, $otherUser) {
                $q->where(function ($q2) use ($user, $otherUser) {
                    $q2->where('visitante_id', $user->id)
                        ->where('especialista_id', $otherUser->id);
                })
                    ->orWhere(function ($q3) use ($user, $otherUser) {
                        $q3->where('visitante_id', $otherUser->id)
                            ->where('especialista_id', $user->id);
                    });
            })->first();

            // Si no existe, crear una nueva (usando el terapeuta actual como visitante)
            if (! $conversation) {
                $conversation = Conversation::create([
                    'visitante_id' => $user->id,
                    'especialista_id' => $otherUser->id,
                    'last_message_at' => now(),
                ]);
            }
        } else {
            abort(403, 'No autorizado');
        }

        // Si es AJAX, redirigir a la vista de chat
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if ($isAjax) {
            return redirect()->route('terapeuta.mensajes.show', ['id' => $conversation->id, 'ajax' => '1']);
        }

        return redirect()->route('terapeuta.mensajes.show', $conversation->id);
    }

    public function store(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message' => 'required|string|max:5000|min:1',
        ]);

        // Validar que el usuario tenga acceso a la conversación
        if ($user->isUser()) {
            $conversation = Conversation::where('id', $request->conversation_id)
                ->where('visitante_id', $user->id)
                ->firstOrFail();
            $receiverId = $conversation->especialista_id;
        } elseif ($user->isEmployee()) {
            $conversation = Conversation::where('id', $request->conversation_id)
                ->where(function ($q) use ($user) {
                    $q->where('especialista_id', $user->id) // Conversaciones con visitantes
                        ->orWhere(function ($q2) use ($user) {
                            $q2->where('visitante_id', $user->id) // Conversaciones con admins o terapeutas
                                ->whereHas('especialista', function ($q3) {
                                    $q3->whereIn('role', [UserRole::ADMIN, UserRole::EMPLOYEE]);
                                });
                        });
                })
                ->firstOrFail();

            // Determinar el receptor
            if ($conversation->especialista_id === $user->id) {
                // El terapeuta es el especialista, el receptor es el visitante
                $receiverId = $conversation->visitante_id;
            } else {
                // El terapeuta es el "visitante", el receptor es el admin o terapeuta (especialista)
                $receiverId = $conversation->especialista_id;
            }
        } elseif ($user->isAdministrator()) {
            $conversation = Conversation::where('id', $request->conversation_id)
                ->where(function ($q) use ($user) {
                    $q->where('especialista_id', $user->id) // Conversaciones donde admin es especialista
                        ->orWhere(function ($q2) use ($user) {
                            $q2->where('visitante_id', $user->id) // Conversaciones donde admin es visitante (con terapeutas)
                                ->whereHas('especialista', function ($q3) {
                                    $q3->where('role', UserRole::EMPLOYEE);
                                });
                        });
                })
                ->firstOrFail();

            // Determinar el receptor
            if ($conversation->especialista_id === $user->id) {
                // El admin es el especialista, el receptor es el visitante o terapeuta
                $receiverId = $conversation->visitante_id;
            } else {
                // El admin es el "visitante", el receptor es el terapeuta (especialista)
                $receiverId = $conversation->especialista_id;
            }
        } else {
            abort(403, 'No autorizado');
        }

        // Sanitizar mensaje antes de guardar
        $messageContent = trim($request->message);

        // Prevenir mensajes duplicados: verificar si se envió el mismo mensaje en los últimos 2 segundos
        $recentDuplicate = Message::where('conversation_id', $conversation->id)
            ->where('sender_id', $user->id)
            ->where('message', $messageContent)
            ->where('created_at', '>=', now()->subSeconds(2))
            ->first();

        if ($recentDuplicate) {
            // Si existe un duplicado reciente, devolver ese mensaje en lugar de crear uno nuevo
            $recentDuplicate->load(['sender', 'receiver', 'conversation']);

            // Convertir a la zona horaria de la aplicación
            $localTime = $recentDuplicate->created_at->setTimezone(config('app.timezone'));

            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $recentDuplicate->id,
                    'message' => $recentDuplicate->message,
                    'sender_id' => $recentDuplicate->sender_id,
                    'receiver_id' => $recentDuplicate->receiver_id,
                    'created_at' => $recentDuplicate->created_at->format('Y-m-d H:i:s'),
                    'created_at_formatted' => $localTime->format('H:i'),
                    'read_at' => $recentDuplicate->read_at?->format('Y-m-d H:i:s'),
                ],
            ]);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'receiver_id' => $receiverId,
            'message' => $messageContent,
        ]);

        // Actualizar solo last_message_at (eliminar duplicación en conversation_data)
        $conversation->update([
            'last_message_at' => now(),
        ]);

        $message->load(['sender', 'receiver', 'conversation']);

        // Convertir a la zona horaria de la aplicación
        $localTime = $message->created_at->setTimezone(config('app.timezone'));

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'message' => $message->message,
                'sender_id' => $message->sender_id,
                'receiver_id' => $message->receiver_id,
                'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                'created_at_formatted' => $localTime->format('H:i'),
                'read_at' => $message->read_at?->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    public function getOrCreateConversationFromContactTerapeuta(Request $request, int $userId): JsonResponse
    {
        try {
            $user = Auth::user();

            if (! $user || ! $user->isEmployee()) {
                abort(403, 'No autorizado');
            }

            $otherUser = User::findOrFail($userId);

            // Crear o obtener conversación según el tipo de usuario
            if ($otherUser->isUser()) {
                // Si el otro usuario es visitante, crear conversación normal
                $conversation = Conversation::firstOrCreate(
                    [
                        'visitante_id' => $otherUser->id,
                        'especialista_id' => $user->id,
                    ],
                    [
                        'last_message_at' => now(),
                    ]
                );
            } elseif ($otherUser->isAdministrator()) {
                // Si el otro usuario es admin, buscar conversación en ambas direcciones primero
                $conversation = Conversation::where(function ($q) use ($user, $otherUser) {
                    $q->where(function ($q2) use ($user, $otherUser) {
                        $q2->where('visitante_id', $user->id)
                            ->where('especialista_id', $otherUser->id);
                    })
                        ->orWhere(function ($q3) use ($user, $otherUser) {
                            $q3->where('visitante_id', $otherUser->id)
                                ->where('especialista_id', $user->id);
                        });
                })->first();

                // Si no existe, crear una nueva (usando el terapeuta actual como visitante)
                if (! $conversation) {
                    $conversation = Conversation::create([
                        'visitante_id' => $user->id,
                        'especialista_id' => $otherUser->id,
                        'last_message_at' => now(),
                    ]);
                }
            } elseif ($otherUser->isEmployee()) {
                // Si el otro usuario es terapeuta, buscar conversación en ambas direcciones primero
                $conversation = Conversation::where(function ($q) use ($user, $otherUser) {
                    $q->where(function ($q2) use ($user, $otherUser) {
                        $q2->where('visitante_id', $user->id)
                            ->where('especialista_id', $otherUser->id);
                    })
                        ->orWhere(function ($q3) use ($user, $otherUser) {
                            $q3->where('visitante_id', $otherUser->id)
                                ->where('especialista_id', $user->id);
                        });
                })->first();

                // Si no existe, crear una nueva (usando el terapeuta actual como visitante)
                if (! $conversation) {
                    $conversation = Conversation::create([
                        'visitante_id' => $user->id,
                        'especialista_id' => $otherUser->id,
                        'last_message_at' => now(),
                    ]);
                }
            } else {
                abort(403, 'No autorizado');
            }

            // Cargar mensajes
            try {
                $messages = $conversation->messages()
                    ->orderBy('created_at', 'asc')
                    ->with(['sender', 'receiver'])
                    ->get();
            } catch (\Exception $e) {
                \Log::error('Error loading messages: '.$e->getMessage(), [
                    'exception' => $e,
                    'conversation_id' => $conversation->id,
                ]);
                $messages = collect();
            }

            // Marcar mensajes recibidos como leídos
            try {
                $conversation->messages()
                    ->where('receiver_id', $user->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            } catch (\Exception $e) {
                \Log::warning('Error marking messages as read: '.$e->getMessage());
            }

            return response()->json([
                'success' => true,
                'conversation' => [
                    'id' => $conversation->id,
                    'other_user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'profile_photo_url' => $otherUser->profile_photo_url ?? null,
                        'role' => $otherUser->role?->value ?? null,
                    ],
                ],
                'messages' => $messages->map(function ($message) use ($user) {
                    // Convertir a la zona horaria de la aplicación
                    $localTime = $message->created_at->setTimezone(config('app.timezone'));

                    return [
                        'id' => $message->id,
                        'message' => $message->message,
                        'sender_id' => $message->sender_id,
                        'receiver_id' => $message->receiver_id,
                        'is_sent' => $message->sender_id === $user->id,
                        'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                        'created_at_formatted' => $localTime->format('H:i'),
                        'read_at' => $message->read_at?->format('Y-m-d H:i:s'),
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getOrCreateConversationFromContactTerapeuta: '.$e->getMessage(), [
                'exception' => $e,
                'user_id' => Auth::id(),
                'target_user_id' => $userId,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al cargar la conversación',
            ], 500);
        }
    }

    public function getMessages(int $conversationId): JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'No autorizado');
        }

        $conversation = Conversation::where('id', $conversationId)
            ->where('visitante_id', $user->id)
            ->firstOrFail();

        $messages = $conversation->messages()
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json(['messages' => $messages]);
    }

    public function markAsRead(int $conversationId): JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'No autorizado');
        }

        $conversation = Conversation::where('id', $conversationId)
            ->where('visitante_id', $user->id)
            ->firstOrFail();

        $conversation->messages()
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function indexAdmin(Request $request): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('administrador');
        }

        $activeTab = $request->get('tab', 'terapeutas');

        // Conversaciones donde el admin es el especialista (con visitantes y terapeutas)
        $conversationsAsEspecialista = Conversation::with(['messages' => function ($query) {
            $query->latest()->limit(1);
        }, 'visitante', 'especialista'])
            ->where('especialista_id', $user->id)
            ->orderBy('last_message_at', 'desc')
            ->get();

        // Conversaciones donde el admin está como "visitante" pero el otro es terapeuta
        $conversationsAsVisitante = Conversation::with(['messages' => function ($query) {
            $query->latest()->limit(1);
        }, 'visitante', 'especialista'])
            ->where('visitante_id', $user->id)
            ->whereHas('especialista', function ($q) {
                $q->where('role', UserRole::EMPLOYEE);
            })
            ->orderBy('last_message_at', 'desc')
            ->get();

        // Combinar y ordenar todas las conversaciones
        $allConversations = $conversationsAsEspecialista->concat($conversationsAsVisitante)
            ->sortByDesc('last_message_at')
            ->values();

        // Obtener todos los usuarios según el tab
        $allUsers = collect();
        $usersWithConversations = collect();

        if ($activeTab === 'terapeutas') {
            // Filtrar conversaciones de terapeutas
            $allConversations = $allConversations->filter(function ($conv) {
                $otherUser = $conv->especialista_id === auth()->id()
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser && $otherUser->isEmployee();
            })->values();

            // Obtener todos los terapeutas
            $allUsers = User::where('role', UserRole::EMPLOYEE)
                ->orderBy('name')
                ->get();

            // Obtener IDs de usuarios que tienen conversaciones
            $usersWithConversations = $allConversations->map(function ($conv) {
                $otherUser = $conv->especialista_id === auth()->id()
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser ? $otherUser->id : null;
            })->filter()->unique();
        } elseif ($activeTab === 'usuarios') {
            // Filtrar conversaciones de usuarios
            $allConversations = $allConversations->filter(function ($conv) {
                $otherUser = $conv->especialista_id === auth()->id()
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser && $otherUser->isUser();
            })->values();

            // Obtener todos los usuarios (visitantes)
            $allUsers = User::where('role', UserRole::USER)
                ->orderBy('name')
                ->get();

            // Obtener IDs de usuarios que tienen conversaciones
            $usersWithConversations = $allConversations->map(function ($conv) {
                $otherUser = $conv->especialista_id === auth()->id()
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser ? $otherUser->id : null;
            })->filter()->unique();
        } elseif ($activeTab === 'administradores') {
            // Conversaciones donde el admin está como "visitante" y el otro es admin
            $conversationsWithAdmins = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'visitante', 'especialista'])
                ->where(function ($q) use ($user) {
                    $q->where('visitante_id', $user->id)
                        ->whereHas('especialista', function ($q2) {
                            $q2->where('role', UserRole::ADMIN);
                        })
                        ->orWhere(function ($q3) use ($user) {
                            $q3->where('especialista_id', $user->id)
                                ->whereHas('visitante', function ($q4) {
                                    $q4->where('role', UserRole::ADMIN);
                                });
                        });
                })
                ->orderBy('last_message_at', 'desc')
                ->get();

            $allConversations = $conversationsWithAdmins->sortByDesc('last_message_at')->values();

            // Obtener todos los administradores (excluyendo al actual)
            $allUsers = User::where('role', UserRole::ADMIN)
                ->where('id', '!=', $user->id)
                ->orderBy('name')
                ->get();

            // Obtener IDs de usuarios que tienen conversaciones
            $usersWithConversations = $allConversations->map(function ($conv) use ($user) {
                $otherUser = $conv->especialista_id === $user->id
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser ? $otherUser->id : null;
            })->filter()->unique();
        }

        return view('admin.chat', [
            'conversations' => $allConversations,
            'allUsers' => $allUsers,
            'usersWithConversations' => $usersWithConversations,
            'activeTab' => $activeTab,
            'activeConversation' => null,
        ]);
    }

    public function contactoAdmin(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('administrador');
        }

        $activeTab = $request->get('tab', 'terapeutas');
        $query = $request->get('q', '');

        // Obtener terapeutas (mostrar todos si no hay búsqueda)
        $terapeutasQuery = User::where('role', UserRole::EMPLOYEE);
        if (! empty($query)) {
            $terapeutasQuery->where('name', 'like', "%{$query}%");
        }
        $terapeutas = $terapeutasQuery->orderBy('name')->get();

        // Obtener visitantes (mostrar todos si no hay búsqueda)
        $visitantesQuery = User::where('role', UserRole::USER);
        if (! empty($query)) {
            $visitantesQuery->where('name', 'like', "%{$query}%");
        }
        $visitantes = $visitantesQuery->orderBy('name')->get();

        // Obtener administradores (mostrar todos si no hay búsqueda)
        $administradoresQuery = User::where('role', UserRole::ADMIN)
            ->where('id', '!=', $user->id); // Excluir al admin actual
        if (! empty($query)) {
            $administradoresQuery->where('name', 'like', "%{$query}%");
        }
        $administradores = $administradoresQuery->orderBy('name')->get();

        return view('admin.contacto', [
            'activeTab' => $activeTab,
            'terapeutas' => $terapeutas,
            'visitantes' => $visitantes,
            'administradores' => $administradores,
            'query' => $query,
        ]);
    }

    public function showAdmin(Request $request, int $id): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('administrador');
        }

        $conversation = Conversation::with(['messages' => function ($query) {
            $query->orderBy('created_at', 'asc');
        }, 'visitante', 'especialista'])
            ->where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('especialista_id', $user->id) // Conversaciones donde admin es especialista
                    ->orWhere(function ($q2) use ($user) {
                        $q2->where('visitante_id', $user->id) // Conversaciones donde admin es visitante
                            ->where(function ($q3) {
                                $q3->whereHas('especialista', function ($q4) {
                                    $q4->where('role', UserRole::EMPLOYEE);
                                })
                                    ->orWhereHas('especialista', function ($q5) {
                                        $q5->where('role', UserRole::ADMIN);
                                    });
                            });
                    });
            })
            ->first();

        if (! $conversation) {
            abort(404, 'Conversación no encontrada');
        }

        // Marcar mensajes como leídos
        $conversation->messages()
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // Obtener todas las conversaciones del admin
        $conversationsAsEspecialista = Conversation::with(['messages' => function ($query) {
            $query->latest()->limit(1);
        }, 'visitante', 'especialista'])
            ->where('especialista_id', $user->id)
            ->orderBy('last_message_at', 'desc')
            ->get();

        $conversationsAsVisitante = Conversation::with(['messages' => function ($query) {
            $query->latest()->limit(1);
        }, 'visitante', 'especialista'])
            ->where('visitante_id', $user->id)
            ->where(function ($q) {
                $q->whereHas('especialista', function ($q2) {
                    $q2->where('role', UserRole::EMPLOYEE);
                })
                    ->orWhereHas('especialista', function ($q3) {
                        $q3->where('role', UserRole::ADMIN);
                    });
            })
            ->orderBy('last_message_at', 'desc')
            ->get();

        $allConversations = $conversationsAsEspecialista->concat($conversationsAsVisitante)
            ->sortByDesc('last_message_at')
            ->values();

        // Determinar el tab activo basado en el otro usuario de la conversación activa
        $activeTab = 'terapeutas';
        if (isset($conversation)) {
            $otherUser = $conversation->especialista_id === $user->id
                ? $conversation->visitante
                : $conversation->especialista;

            if ($otherUser && $otherUser->isUser()) {
                $activeTab = 'usuarios';
            } elseif ($otherUser && $otherUser->isAdministrator()) {
                $activeTab = 'administradores';
            }
        }

        // Obtener todos los usuarios según el tab activo
        $allUsers = collect();
        $usersWithConversations = collect();

        // Siempre obtener usuarios según el tab activo, incluso si no hay conversaciones
        if ($activeTab === 'terapeutas') {
            // Filtrar conversaciones de terapeutas
            $allConversations = $allConversations->filter(function ($conv) {
                $otherUser = $conv->especialista_id === auth()->id()
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser && $otherUser->isEmployee();
            })->values();

            // Obtener todos los terapeutas
            $allUsers = User::where('role', UserRole::EMPLOYEE)
                ->orderBy('name')
                ->get();

            // Obtener IDs de usuarios que tienen conversaciones
            $usersWithConversations = $allConversations->map(function ($conv) {
                $otherUser = $conv->especialista_id === auth()->id()
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser ? $otherUser->id : null;
            })->filter()->unique();
        } elseif ($activeTab === 'usuarios') {
            // Filtrar conversaciones de usuarios
            $allConversations = $allConversations->filter(function ($conv) {
                $otherUser = $conv->especialista_id === auth()->id()
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser && $otherUser->isUser();
            })->values();

            // Obtener todos los usuarios (visitantes)
            $allUsers = User::where('role', UserRole::USER)
                ->orderBy('name')
                ->get();

            // Obtener IDs de usuarios que tienen conversaciones
            $usersWithConversations = $allConversations->map(function ($conv) {
                $otherUser = $conv->especialista_id === auth()->id()
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser ? $otherUser->id : null;
            })->filter()->unique();
        } elseif ($activeTab === 'administradores') {
            // Conversaciones donde el admin está como "visitante" y el otro es admin
            $conversationsWithAdmins = Conversation::with(['messages' => function ($query) {
                $query->latest()->limit(1);
            }, 'visitante', 'especialista'])
                ->where(function ($q) use ($user) {
                    $q->where('visitante_id', $user->id)
                        ->whereHas('especialista', function ($q2) {
                            $q2->where('role', UserRole::ADMIN);
                        })
                        ->orWhere(function ($q3) use ($user) {
                            $q3->where('especialista_id', $user->id)
                                ->whereHas('visitante', function ($q4) {
                                    $q4->where('role', UserRole::ADMIN);
                                });
                        });
                })
                ->orderBy('last_message_at', 'desc')
                ->get();

            $allConversations = $conversationsWithAdmins->sortByDesc('last_message_at')->values();

            // Obtener todos los administradores (excluyendo al actual)
            $allUsers = User::where('role', UserRole::ADMIN)
                ->where('id', '!=', $user->id)
                ->orderBy('name')
                ->get();

            // Obtener IDs de usuarios que tienen conversaciones
            $usersWithConversations = $allConversations->map(function ($conv) use ($user) {
                $otherUser = $conv->especialista_id === $user->id
                    ? $conv->visitante
                    : $conv->especialista;

                return $otherUser ? $otherUser->id : null;
            })->filter()->unique();
        }

        // Asegurar que $allUsers siempre tenga usuarios si no se obtuvo en ningún bloque
        if ($allUsers->isEmpty()) {
            // Si por alguna razón no se obtuvo, obtener según el tab activo
            if ($activeTab === 'terapeutas') {
                $allUsers = User::where('role', UserRole::EMPLOYEE)
                    ->orderBy('name')
                    ->get();
            } elseif ($activeTab === 'usuarios') {
                $allUsers = User::where('role', UserRole::USER)
                    ->orderBy('name')
                    ->get();
            } elseif ($activeTab === 'administradores') {
                $allUsers = User::where('role', UserRole::ADMIN)
                    ->where('id', '!=', $user->id)
                    ->orderBy('name')
                    ->get();
            }
        }

        return view('admin.chat', [
            'conversations' => $allConversations,
            'allUsers' => $allUsers,
            'usersWithConversations' => $usersWithConversations,
            'activeConversation' => $conversation,
            'activeTab' => $activeTab,
        ]);
    }

    public function createAdmin(Request $request, int $userId): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $otherUser = User::findOrFail($userId);

        // Si el otro usuario es visitante, crear conversación donde admin es especialista
        if ($otherUser->isUser()) {
            $conversation = Conversation::firstOrCreate(
                [
                    'visitante_id' => $otherUser->id,
                    'especialista_id' => $user->id,
                ],
                [
                    'last_message_at' => now(),
                ]
            );
        }
        // Si el otro usuario es terapeuta, buscar conversación en ambas direcciones primero
        elseif ($otherUser->isEmployee()) {
            $conversation = Conversation::where(function ($q) use ($user, $otherUser) {
                $q->where(function ($q2) use ($user, $otherUser) {
                    $q2->where('visitante_id', $user->id)
                        ->where('especialista_id', $otherUser->id);
                })
                    ->orWhere(function ($q3) use ($user, $otherUser) {
                        $q3->where('visitante_id', $otherUser->id)
                            ->where('especialista_id', $user->id);
                    });
            })->first();

            // Si no existe, crear una nueva (usando el admin actual como visitante)
            if (! $conversation) {
                $conversation = Conversation::create([
                    'visitante_id' => $user->id,
                    'especialista_id' => $otherUser->id,
                    'last_message_at' => now(),
                ]);
            }
        } else {
            abort(403, 'No autorizado');
        }

        // Si es AJAX, redirigir a la vista de chat
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if ($isAjax) {
            return redirect()->route('admin.mensajes.show', $conversation->id)->with('ajax', '1');
        }

        return redirect()->route('admin.mensajes.show', $conversation->id);
    }

    public function getNewMessages(Request $request, int $conversationId): JsonResponse
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        $lastMessageId = $request->get('last_message_id');

        // Validar acceso a la conversación
        $conversation = Conversation::where('id', $conversationId)
            ->where(function ($q) use ($user) {
                if ($user->isUser()) {
                    $q->where('visitante_id', $user->id);
                } elseif ($user->isEmployee()) {
                    $q->where(function ($q2) use ($user) {
                        $q2->where('especialista_id', $user->id) // Conversaciones con visitantes
                            ->orWhere(function ($q3) use ($user) {
                                $q3->where('visitante_id', $user->id)
                                    ->whereHas('especialista', function ($q4) {
                                        $q4->whereIn('role', [UserRole::ADMIN, UserRole::EMPLOYEE]);
                                    });
                            });
                    });
                } elseif ($user->isAdministrator()) {
                    $q->where(function ($q2) use ($user) {
                        $q2->where('especialista_id', $user->id)
                            ->orWhere(function ($q3) use ($user) {
                                $q3->where('visitante_id', $user->id)
                                    ->whereHas('especialista', function ($q4) {
                                        $q4->where('role', UserRole::EMPLOYEE);
                                    });
                            });
                    });
                } else {
                    $q->whereRaw('1 = 0'); // No acceso
                }
            })
            ->firstOrFail();

        $query = $conversation->messages()->orderBy('created_at', 'asc');

        if ($lastMessageId) {
            $query->where('id', '>', $lastMessageId);
        }

        $newMessages = $query->with(['sender', 'receiver'])->get();

        // Marcar mensajes recibidos como leídos
        if ($newMessages->isNotEmpty()) {
            $conversation->messages()
                ->where('receiver_id', $user->id)
                ->whereNull('read_at')
                ->whereIn('id', $newMessages->pluck('id'))
                ->update(['read_at' => now()]);
        }

        return response()->json([
            'messages' => $newMessages->map(function ($message) {
                // Convertir a la zona horaria de la aplicación
                $localTime = $message->created_at->setTimezone(config('app.timezone'));

                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'sender_id' => $message->sender_id,
                    'receiver_id' => $message->receiver_id,
                    'created_at_formatted' => $localTime->format('H:i'),
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                ];
            }),
            'last_message_id' => $newMessages->isNotEmpty() ? $newMessages->last()->id : $lastMessageId,
        ]);
    }

    public function getOrCreateConversationFromContact(Request $request, int $userId): JsonResponse
    {
        try {
            $user = Auth::user();

            if (! $user || ! $user->isUser()) {
                abort(403, 'No autorizado');
            }

            $otherUser = User::findOrFail($userId);

            // Validar que el usuario sea admin o terapeuta
            if (! $otherUser->isAdministrator() && ! $otherUser->isEmployee()) {
                abort(403, 'No autorizado');
            }

            // Crear o obtener conversación
            $conversation = Conversation::firstOrCreate(
                [
                    'visitante_id' => $user->id,
                    'especialista_id' => $otherUser->id,
                ],
                [
                    'last_message_at' => now(),
                ]
            );

            // Cargar mensajes
            try {
                $messages = $conversation->messages()
                    ->orderBy('created_at', 'asc')
                    ->with(['sender', 'receiver'])
                    ->get();
            } catch (\Exception $e) {
                \Log::error('Error loading messages: '.$e->getMessage(), [
                    'exception' => $e,
                    'conversation_id' => $conversation->id,
                ]);
                $messages = collect();
            }

            // Marcar mensajes recibidos como leídos
            try {
                $conversation->messages()
                    ->where('receiver_id', $user->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            } catch (\Exception $e) {
                \Log::warning('Error marking messages as read: '.$e->getMessage());
            }

            return response()->json([
                'success' => true,
                'conversation' => [
                    'id' => $conversation->id,
                    'other_user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'profile_photo_url' => $otherUser->profile_photo_url ?? null,
                        'role' => $otherUser->role?->value ?? null,
                    ],
                ],
                'messages' => $messages->map(function ($message) use ($user) {
                    // Convertir a la zona horaria de la aplicación
                    $localTime = $message->created_at->setTimezone(config('app.timezone'));

                    return [
                        'id' => $message->id,
                        'message' => $message->message,
                        'sender_id' => $message->sender_id,
                        'receiver_id' => $message->receiver_id,
                        'is_sent' => $message->sender_id === $user->id,
                        'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                        'created_at_formatted' => $localTime->format('H:i'),
                        'read_at' => $message->read_at?->format('Y-m-d H:i:s'),
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getOrCreateConversationFromContact: '.$e->getMessage(), [
                'exception' => $e,
                'user_id' => Auth::id(),
                'target_user_id' => $userId,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Error al cargar la conversación',
                'message' => config('app.debug') ? $e->getMessage() : 'Error interno del servidor',
            ], 500);
        }
    }

    public function getOrCreateConversationFromContactAdmin(Request $request, int $userId): JsonResponse
    {
        try {
            $user = Auth::user();

            if (! $user || ! $user->isAdministrator()) {
                abort(403, 'No autorizado');
            }

            $otherUser = User::findOrFail($userId);

            // Validar que el usuario sea terapeuta, visitante o administrador
            if (! $otherUser->isEmployee() && ! $otherUser->isUser() && ! $otherUser->isAdministrator()) {
                abort(403, 'No autorizado');
            }

            // No permitir que un admin chatee consigo mismo
            if ($otherUser->id === $user->id) {
                abort(403, 'No puedes chatear contigo mismo');
            }

            // Si el otro usuario es visitante, crear conversación donde admin es especialista
            if ($otherUser->isUser()) {
                $conversation = Conversation::firstOrCreate(
                    [
                        'visitante_id' => $otherUser->id,
                        'especialista_id' => $user->id,
                    ],
                    [
                        'last_message_at' => now(),
                    ]
                );
            }
            // Si el otro usuario es terapeuta, buscar conversación en ambas direcciones primero
            elseif ($otherUser->isEmployee()) {
                $conversation = Conversation::where(function ($q) use ($user, $otherUser) {
                    $q->where(function ($q2) use ($user, $otherUser) {
                        $q2->where('visitante_id', $user->id)
                            ->where('especialista_id', $otherUser->id);
                    })
                        ->orWhere(function ($q3) use ($user, $otherUser) {
                            $q3->where('visitante_id', $otherUser->id)
                                ->where('especialista_id', $user->id);
                        });
                })->first();

                // Si no existe, crear una nueva (usando el admin actual como visitante)
                if (! $conversation) {
                    $conversation = Conversation::create([
                        'visitante_id' => $user->id,
                        'especialista_id' => $otherUser->id,
                        'last_message_at' => now(),
                    ]);
                }
            }
            // Si el otro usuario es administrador, buscar conversación existente en ambas direcciones
            elseif ($otherUser->isAdministrator()) {
                // Buscar conversación existente en cualquier dirección
                $conversation = Conversation::where(function ($q) use ($user, $otherUser) {
                    $q->where(function ($q2) use ($user, $otherUser) {
                        $q2->where('visitante_id', $user->id)
                            ->where('especialista_id', $otherUser->id);
                    })
                        ->orWhere(function ($q3) use ($user, $otherUser) {
                            $q3->where('visitante_id', $otherUser->id)
                                ->where('especialista_id', $user->id);
                        });
                })->first();

                // Si no existe, crear una nueva (usando el admin actual como visitante)
                if (! $conversation) {
                    $conversation = Conversation::create([
                        'visitante_id' => $user->id,
                        'especialista_id' => $otherUser->id,
                        'last_message_at' => now(),
                    ]);
                }
            }

            // Cargar mensajes
            try {
                $messages = $conversation->messages()
                    ->orderBy('created_at', 'asc')
                    ->with(['sender', 'receiver'])
                    ->get();
            } catch (\Exception $e) {
                \Log::error('Error loading messages: '.$e->getMessage(), [
                    'exception' => $e,
                    'conversation_id' => $conversation->id,
                ]);
                $messages = collect();
            }

            // Marcar mensajes recibidos como leídos
            try {
                $conversation->messages()
                    ->where('receiver_id', $user->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            } catch (\Exception $e) {
                \Log::warning('Error marking messages as read: '.$e->getMessage());
            }

            return response()->json([
                'success' => true,
                'conversation' => [
                    'id' => $conversation->id,
                    'other_user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'profile_photo_url' => $otherUser->profile_photo_url ?? null,
                        'role' => $otherUser->role?->value ?? null,
                    ],
                ],
                'messages' => $messages->map(function ($message) use ($user) {
                    // Convertir a la zona horaria de la aplicación
                    $localTime = $message->created_at->setTimezone(config('app.timezone'));

                    return [
                        'id' => $message->id,
                        'message' => $message->message,
                        'sender_id' => $message->sender_id,
                        'receiver_id' => $message->receiver_id,
                        'is_sent' => $message->sender_id === $user->id,
                        'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                        'created_at_formatted' => $localTime->format('H:i'),
                        'read_at' => $message->read_at?->format('Y-m-d H:i:s'),
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getOrCreateConversationFromContactAdmin: '.$e->getMessage(), [
                'exception' => $e,
                'user_id' => Auth::id(),
                'target_user_id' => $userId,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Error al cargar la conversación',
                'message' => config('app.debug') ? $e->getMessage() : 'Error interno del servidor',
            ], 500);
        }
    }

    public function manageAdmin(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('administrador');
        }

        // Obtener todas las conversaciones con sus mensajes y usuarios
        $conversations = Conversation::with(['messages', 'visitante', 'especialista'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        // Preparar datos para la vista - mostrar cada conversación individualmente
        $conversationsData = $conversations->map(function ($conversation) {
            $visitante = $conversation->visitante;
            $especialista = $conversation->especialista;
            $messageCount = $conversation->messages->count();

            // Mostrar la conversación desde la perspectiva del visitante
            // (mostrar ambos usuarios pero con el visitante como usuario principal)
            if ($visitante && $especialista) {
                return [
                    'user' => $visitante,
                    'user_role' => $visitante->role?->label() ?? 'Usuario',
                    'conversation_id' => $conversation->id,
                    'message_count' => $messageCount,
                    'other_user' => $especialista,
                    'other_user_role' => $especialista->role?->label() ?? 'Usuario',
                ];
            }

            return null;
        })->filter()->values();

        return view('admin.manage-messages', [
            'conversationsData' => $conversationsData,
        ]);
    }

    public function destroyConversation(Request $request, int $id): JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado',
            ], 403);
        }

        try {
            $conversation = Conversation::findOrFail($id);

            // Eliminar todos los mensajes de la conversación
            $conversation->messages()->delete();

            // Eliminar la conversación
            $conversation->delete();

            return response()->json([
                'success' => true,
                'message' => 'Conversación eliminada correctamente.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al eliminar conversación: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la conversación. Por favor, intenta de nuevo.',
            ], 500);
        }
    }
}
