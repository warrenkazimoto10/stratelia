<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Services\TimeEntryService;
use App\Services\TimeEntryExportService;
use App\Services\ExportService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TimeEntryController extends Controller
{
    protected $timeEntryService;
    protected $timeEntryExportService;
    protected $exportService;

    public function __construct(TimeEntryService $timeEntryService, TimeEntryExportService $timeEntryExportService, ExportService $exportService)
    {
        $this->middleware('auth');
        $this->timeEntryService = $timeEntryService;
        $this->timeEntryExportService = $timeEntryExportService;
        $this->exportService = $exportService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->with('element')
            ->orderBy('date', 'desc')
            ->orderBy('heure_debut', 'asc');

        // Filtre par date
        if ($request->filled('date_start') && $request->filled('date_end')) {
            $query->whereBetween('date', [$request->date_start, $request->date_end]);
        } elseif ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        // Filtre par description
        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        // Filtre par élément
        if ($request->filled('element_type') && $request->filled('element_id')) {
            $query->where('element_type', $request->element_type)
                ->where('element_id', $request->element_id);
        }

        $entries = $query->paginate(20);

        // Calculer les totaux
        $totalsToday = $this->timeEntryService->calculateTotalsForDate($user, Carbon::today());
        $totalsWeek = $this->timeEntryService->calculateTotalsForWeek($user, Carbon::today());
        $totalsMonth = $this->timeEntryService->calculateTotalsForMonth($user, Carbon::today());

        // Récupérer les éléments pour le filtre
        $piliers = Pilier::where('owner_id', $user->id)->get();
        $objectifsStrategiques = ObjectifStrategique::where('owner_id', $user->id)->get();
        $objectifsSpecifiques = ObjectifSpecifique::where('owner_id', $user->id)->get();

        return view('time-entries.index', compact(
            'entries',
            'totalsToday',
            'totalsWeek',
            'totalsMonth',
            'piliers',
            'objectifsStrategiques',
            'objectifsSpecifiques'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $date = $request->filled('date') ? Carbon::parse($request->date) : Carbon::today();
        
        // Récupérer les paramètres heure_debut et heure_fin si fournis
        $heureDebut = $request->filled('heure_debut') ? $request->heure_debut : null;
        $heureFin = $request->filled('heure_fin') ? $request->heure_fin : null;

        // Détection mobile
        $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $request->header('User-Agent', '')) === 1;

        // Récupérer les éléments pour le select
        // Si admin général, voir tous les éléments, sinon seulement ceux assignés
        if ($user->isAdminGeneral()) {
            // Admin : voir tous les éléments
            $piliers = Pilier::all();
            $objectifsStrategiques = ObjectifStrategique::all();
            $objectifsSpecifiques = ObjectifSpecifique::all();
        } else {
            // Utilisateur normal : uniquement ceux dont il est propriétaire
            $piliers = Pilier::where('owner_id', $user->id)->get();
            
            // Objectifs stratégiques : uniquement ceux dont l'utilisateur est propriétaire
            $objectifsStrategiques = ObjectifStrategique::where('owner_id', $user->id)->get();
            
            // Objectifs spécifiques : ceux dont l'utilisateur est propriétaire OU ceux liés aux OS dont il est propriétaire
            $objectifsSpecifiques = ObjectifSpecifique::where(function($query) use ($user) {
                $query->where('owner_id', $user->id)
                      ->orWhereHas('objectifStrategique', function($q) use ($user) {
                          $q->where('owner_id', $user->id);
                      });
            })->get();
        }
        
        // Déterminer quels types d'éléments sont disponibles
        $hasPiliers = $piliers->count() > 0;
        $hasObjectifsStrategiques = $objectifsStrategiques->count() > 0;
        $hasObjectifsSpecifiques = $objectifsSpecifiques->count() > 0;

        // Si mobile et paramètre wizard, utiliser la vue wizard
        if ($isMobile && $request->get('wizard', false)) {
            return view('time-entries.create-mobile', compact('date', 'piliers', 'objectifsStrategiques', 'objectifsSpecifiques', 'heureDebut', 'heureFin', 'hasPiliers', 'hasObjectifsStrategiques', 'hasObjectifsSpecifiques'));
        }

        return view('time-entries.create', compact('date', 'piliers', 'objectifsStrategiques', 'objectifsSpecifiques', 'isMobile', 'heureDebut', 'heureFin', 'hasPiliers', 'hasObjectifsStrategiques', 'hasObjectifsSpecifiques'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'description' => 'required|string|max:500',
            'element_type' => 'nullable|in:pilier,objectif_strategique,objectif_specifique',
            'element_id' => 'nullable|required_with:element_type',
            'activity_kind' => 'nullable|in:administrative,support_filiale',
            'is_recurring' => 'boolean',
            'recurring_pattern' => 'nullable|array',
            'recurring_end_date' => 'nullable|date|after_or_equal:date',
        ], [
            'date.required' => 'La date est obligatoire.',
            'date.date' => 'La date doit être une date valide.',
            'heure_debut.required' => 'L\'heure de début est obligatoire.',
            'heure_debut.date_format' => 'L\'heure de début doit être au format HH:mm.',
            'heure_fin.required' => 'L\'heure de fin est obligatoire.',
            'heure_fin.date_format' => 'L\'heure de fin doit être au format HH:mm.',
            'heure_fin.after' => 'L\'heure de fin doit être supérieure à l\'heure de début.',
            'description.required' => 'La description est obligatoire.',
            'description.string' => 'La description doit être du texte.',
            'description.max' => 'La description ne peut pas dépasser 500 caractères.',
            'element_type.in' => 'Le type d\'élément sélectionné n\'est pas valide.',
            'element_id.required_with' => 'Vous devez sélectionner un élément lorsque vous choisissez un type d\'élément.',
            'activity_kind.in' => 'Le type d\'activité sélectionné n\'est pas valide.',
            'recurring_end_date.date' => 'La date de fin de récurrence doit être une date valide.',
            'recurring_end_date.after_or_equal' => 'La date de fin de récurrence doit être postérieure ou égale à la date de début.',
        ]);

        // Calculer la durée à partir des heures
        if (!empty($validated['heure_debut']) && !empty($validated['heure_fin'])) {
            // Normaliser au format H:i:s
            $heureDebut = strlen($validated['heure_debut']) == 5 ? $validated['heure_debut'] . ':00' : $validated['heure_debut'];
            $heureFin = strlen($validated['heure_fin']) == 5 ? $validated['heure_fin'] . ':00' : $validated['heure_fin'];
            $start = Carbon::parse($validated['date'] . ' ' . $heureDebut);
            $end = Carbon::parse($validated['date'] . ' ' . $heureFin);
            $validated['duree_heures'] = $start->diffInHours($end, true);
            // Normaliser les heures pour la base de données
            $validated['heure_debut'] = $heureDebut;
            $validated['heure_fin'] = $heureFin;
        }

        // Créer l'entrée temporaire pour vérifier les chevauchements
        $tempEntry = new TimeEntry($validated);
        $tempEntry->user_id = $user->id;
        $tempEntry->date = Carbon::parse($validated['date']);

        $overlapCheck = $this->timeEntryService->checkTimeOverlap($tempEntry, $user);

        // Si chevauchement détecté, retourner avec avertissement (mais permettre quand même)
        if ($overlapCheck['has_overlap'] && !$request->has('ignore_overlap')) {
            // Si requête AJAX, retourner JSON avec avertissement
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'overlap_warning' => true,
                    'message' => 'Cette activité chevauche avec ' . $overlapCheck['count'] . ' autre(s) activité(s).',
                    'count' => $overlapCheck['count'],
                    'overlapping_entries' => $overlapCheck['overlapping_entries']->map(function($entry) {
                        return [
                            'id' => $entry->id,
                            'date' => $entry->date->format('Y-m-d'),
                            'heure_debut' => $entry->heure_debut_formatted,
                            'heure_fin' => $entry->heure_fin_formatted,
                            'description' => $entry->description,
                        ];
                    })
                ], 422);
            }
            
            return back()->with('overlap_warning', [
                'count' => $overlapCheck['count'],
                'entries' => $overlapCheck['overlapping_entries'],
            ])->withInput();
        }

        try {
            $timeEntry = $this->timeEntryService->createTimeEntry($validated, $user);

            // Si requête AJAX, retourner JSON
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Activité créée avec succès !',
                    'time_entry' => [
                        'id' => $timeEntry->id,
                        'date' => $timeEntry->date->format('Y-m-d'),
                        'heure_debut' => $timeEntry->heure_debut_formatted,
                        'heure_fin' => $timeEntry->heure_fin_formatted,
                        'description' => $timeEntry->description,
                    ]
                ]);
            }

            // Déterminer la page de redirection
            $redirectUrl = $request->input('redirect_to');
            
            // Si pas de paramètre redirect_to, utiliser le referer HTTP
            if (!$redirectUrl) {
                $referer = $request->header('referer');
                // Ne pas rediriger vers la page de création elle-même
                if ($referer && strpos($referer, '/create') === false) {
                    $redirectUrl = $referer;
                }
            }
            
            // Si toujours pas d'URL valide, rediriger vers index
            if (!$redirectUrl || strpos($redirectUrl, '/create') !== false) {
                $redirectUrl = route('time-entries.index');
            }
            
            return redirect($redirectUrl)->with('success', 'Activité créée avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur création time entry', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            // Si requête AJAX, retourner JSON avec erreur
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la création.',
                    'error' => $e->getMessage()
                ], 422);
            }

            return back()->withErrors(['error' => 'Une erreur est survenue lors de la création.'])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TimeEntry $timeEntry)
    {
        $user = Auth::user();

        // Vérifier les permissions
        if ($timeEntry->user_id !== $user->id && !$user->isAdminGeneral()) {
            abort(403);
        }

        return view('time-entries.show', compact('timeEntry'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TimeEntry $timeEntry)
    {
        try {
            $user = Auth::user();

            // Vérifier les permissions
            if ($timeEntry->user_id !== $user->id && !$user->isAdminGeneral()) {
                if (request()->expectsJson() || request()->ajax()) {
                    return response()->json(['error' => 'Accès refusé'], 403);
                }
                abort(403);
            }

            // Vérifier la limite de 7 jours
            if (!$timeEntry->canEdit()) {
                $errorMessage = 'Vous ne pouvez modifier que les activités des 7 derniers jours.';
                if (request()->expectsJson() || request()->ajax()) {
                    return response()->json(['error' => $errorMessage], 403);
                }
                return back()->with('error', $errorMessage);
            }

            // Récupérer les éléments pour le select
            // Si admin général, voir tous les éléments, sinon seulement ceux assignés
            if ($user->isAdminGeneral()) {
                // Admin : voir tous les éléments
                $piliers = Pilier::all();
                $objectifsStrategiques = ObjectifStrategique::all();
                $objectifsSpecifiques = ObjectifSpecifique::all();
            } else {
                // Utilisateur normal : uniquement ceux dont il est propriétaire
                $piliers = Pilier::where('owner_id', $user->id)->get();
                
                // Objectifs stratégiques : uniquement ceux dont l'utilisateur est propriétaire
                $objectifsStrategiques = ObjectifStrategique::where('owner_id', $user->id)->get();
                
                // Objectifs spécifiques : ceux dont l'utilisateur est propriétaire OU ceux liés aux OS dont il est propriétaire
                $objectifsSpecifiques = ObjectifSpecifique::where(function($query) use ($user) {
                    $query->where('owner_id', $user->id)
                          ->orWhereHas('objectifStrategique', function($q) use ($user) {
                              $q->where('owner_id', $user->id);
                          });
                })->get();
            }
            
            // Déterminer quels types d'éléments sont disponibles
            $hasPiliers = $piliers->count() > 0;
            $hasObjectifsStrategiques = $objectifsStrategiques->count() > 0;
            $hasObjectifsSpecifiques = $objectifsSpecifiques->count() > 0;

            // Formater les heures de manière sécurisée
            $heureDebut = '';
            if ($timeEntry->heure_debut) {
                try {
                    if (is_string($timeEntry->heure_debut)) {
                        // Si c'est une string, extraire H:i
                        $heureDebut = substr($timeEntry->heure_debut, 0, 5);
                    } else {
                        // Si c'est un objet Carbon/DateTime
                        $heureDebut = Carbon::parse($timeEntry->heure_debut)->format('H:i');
                    }
                } catch (\Exception $e) {
                    Log::warning('Erreur formatage heure_debut', [
                        'timeEntry_id' => $timeEntry->id,
                        'heure_debut' => $timeEntry->heure_debut,
                        'error' => $e->getMessage()
                    ]);
                    $heureDebut = '';
                }
            }

            $heureFin = '';
            if ($timeEntry->heure_fin) {
                try {
                    if (is_string($timeEntry->heure_fin)) {
                        // Si c'est une string, extraire H:i
                        $heureFin = substr($timeEntry->heure_fin, 0, 5);
                    } else {
                        // Si c'est un objet Carbon/DateTime
                        $heureFin = Carbon::parse($timeEntry->heure_fin)->format('H:i');
                    }
                } catch (\Exception $e) {
                    Log::warning('Erreur formatage heure_fin', [
                        'timeEntry_id' => $timeEntry->id,
                        'heure_fin' => $timeEntry->heure_fin,
                        'error' => $e->getMessage()
                    ]);
                    $heureFin = '';
                }
            }

            // Formater la date de manière sécurisée
            $dateFormatted = '';
            if ($timeEntry->date) {
                try {
                    if ($timeEntry->date instanceof Carbon) {
                        $dateFormatted = $timeEntry->date->format('Y-m-d');
                    } else {
                        $dateFormatted = Carbon::parse($timeEntry->date)->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    Log::warning('Erreur formatage date', [
                        'timeEntry_id' => $timeEntry->id,
                        'date' => $timeEntry->date,
                        'error' => $e->getMessage()
                    ]);
                    $dateFormatted = $timeEntry->date ? (string)$timeEntry->date : '';
                }
            }

            // Si requête AJAX, retourner JSON
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'timeEntry' => [
                        'id' => $timeEntry->id,
                        'date' => $dateFormatted,
                        'heure_debut' => $heureDebut,
                        'heure_fin' => $heureFin,
                        'description' => $timeEntry->description ?? '',
                        'element_type' => $timeEntry->element_type ?? null,
                        'element_id' => $timeEntry->element_id ?? null,
                    ],
                    'piliers' => $piliers->map(function($p) {
                        return ['id' => $p->id, 'code' => $p->code ?? '', 'libelle' => $p->libelle ?? ''];
                    })->values(),
                    'objectifsStrategiques' => $objectifsStrategiques->map(function($os) {
                        return ['id' => $os->id, 'code' => $os->code ?? '', 'libelle' => $os->libelle ?? ''];
                    })->values(),
                    'objectifsSpecifiques' => $objectifsSpecifiques->map(function($osp) {
                        return ['id' => $osp->id, 'code' => $osp->code ?? '', 'libelle' => $osp->libelle ?? ''];
                    })->values(),
                ]);
            }

            return view('time-entries.edit', compact('timeEntry', 'piliers', 'objectifsStrategiques', 'objectifsSpecifiques', 'hasPiliers', 'hasObjectifsStrategiques', 'hasObjectifsSpecifiques'));
        } catch (\Exception $e) {
            Log::error('Erreur dans TimeEntryController::edit', [
                'timeEntry_id' => $timeEntry->id ?? null,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'error' => 'Erreur serveur lors du chargement des données',
                    'message' => config('app.debug') ? $e->getMessage() : 'Une erreur est survenue lors du chargement des données.'
                ], 500);
            }

            throw $e;
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TimeEntry $timeEntry)
    {
        $user = Auth::user();

        // Vérifier les permissions
        if ($timeEntry->user_id !== $user->id && !$user->isAdminGeneral()) {
            abort(403);
        }

        // Vérifier la limite de 7 jours
        if (!$timeEntry->canEdit()) {
            return back()->with('error', 'Vous ne pouvez modifier que les activités des 7 derniers jours.');
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'description' => 'required|string|max:500',
            'element_type' => 'nullable|in:pilier,objectif_strategique,objectif_specifique',
            'element_id' => 'nullable|required_with:element_type',
            'activity_kind' => 'nullable|in:administrative,support_filiale',
        ], [
            'date.required' => 'La date est obligatoire.',
            'date.date' => 'La date doit être une date valide.',
            'heure_debut.required' => 'L\'heure de début est obligatoire.',
            'heure_debut.date_format' => 'L\'heure de début doit être au format HH:mm.',
            'heure_fin.required' => 'L\'heure de fin est obligatoire.',
            'heure_fin.date_format' => 'L\'heure de fin doit être au format HH:mm.',
            'heure_fin.after' => 'L\'heure de fin doit être supérieure à l\'heure de début.',
            'description.required' => 'La description est obligatoire.',
            'description.string' => 'La description doit être du texte.',
            'description.max' => 'La description ne peut pas dépasser 500 caractères.',
            'element_type.in' => 'Le type d\'élément sélectionné n\'est pas valide.',
            'element_id.required_with' => 'Vous devez sélectionner un élément lorsque vous choisissez un type d\'élément.',
            'activity_kind.in' => 'Le type d\'activité sélectionné n\'est pas valide.',
        ]);

        // Si plage horaire, calculer la durée
        if (!empty($validated['heure_debut']) && !empty($validated['heure_fin'])) {
            // Normaliser au format H:i:s
            $heureDebut = strlen($validated['heure_debut']) == 5 ? $validated['heure_debut'] . ':00' : $validated['heure_debut'];
            $heureFin = strlen($validated['heure_fin']) == 5 ? $validated['heure_fin'] . ':00' : $validated['heure_fin'];
            $start = Carbon::parse($validated['date'] . ' ' . $heureDebut);
            $end = Carbon::parse($validated['date'] . ' ' . $heureFin);
            $validated['duree_heures'] = $start->diffInHours($end, true);
            // Normaliser les heures pour la base de données
            $validated['heure_debut'] = $heureDebut;
            $validated['heure_fin'] = $heureFin;
        }

        // Vérifier les chevauchements (en excluant l'entrée actuelle)
        $tempEntry = $timeEntry->replicate();
        $tempEntry->fill($validated);
        $overlapCheck = $this->timeEntryService->checkTimeOverlap($tempEntry, $user);

        // Si chevauchement détecté, retourner avec avertissement
        if ($overlapCheck['has_overlap'] && !$request->has('ignore_overlap')) {
            return back()->with('overlap_warning', [
                'count' => $overlapCheck['count'],
                'entries' => $overlapCheck['overlapping_entries'],
            ])->withInput();
        }

        try {
            $timeEntry->update($validated);

            // Déterminer la page de redirection
            $redirectUrl = $request->input('redirect_to');
            
            // Si pas de paramètre redirect_to, utiliser le referer HTTP
            if (!$redirectUrl) {
                $referer = $request->header('referer');
                // Ne pas rediriger vers la page d'édition elle-même
                if ($referer && strpos($referer, '/edit') === false) {
                    $redirectUrl = $referer;
                }
            }
            
            // Si toujours pas d'URL valide, rediriger vers index
            if (!$redirectUrl || strpos($redirectUrl, '/edit') !== false) {
                $redirectUrl = route('time-entries.index');
            }
            
            return redirect($redirectUrl)->with('success', 'Activité modifiée avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur modification time entry', [
                'time_entry_id' => $timeEntry->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Une erreur est survenue lors de la modification.'])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TimeEntry $timeEntry)
    {
        $user = Auth::user();

        // Vérifier les permissions
        if ($timeEntry->user_id !== $user->id && !$user->isAdminGeneral()) {
            abort(403);
        }

        // Vérifier la limite de 7 jours
        if (!$timeEntry->canDelete()) {
            return back()->with('error', 'Vous ne pouvez supprimer que les activités des 7 derniers jours.');
        }

        try {
            $timeEntry->delete();

            return redirect()->route('time-entries.index')
                ->with('success', 'Activité supprimée avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur suppression time entry', [
                'time_entry_id' => $timeEntry->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Une erreur est survenue lors de la suppression.']);
        }
    }

    /**
     * Vue calendrier
     */
    public function calendar(Request $request)
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser->isAdminGeneral();
        
        // Pour les admins, permettre de sélectionner un utilisateur
        $selectedUserId = $request->get('user_id');
        if ($isAdmin && $selectedUserId) {
            $user = User::findOrFail($selectedUserId);
        } else {
            $user = $currentUser;
        }
        
        $view = $request->get('view', 'month'); // month ou week
        $date = $request->filled('date') ? Carbon::parse($request->date) : Carbon::today();

        // Récupérer les entrées pour le mois/semaine
        $startDate = $view == 'month' ? $date->copy()->startOfMonth() : $date->copy()->startOfWeek(Carbon::MONDAY);
        $endDate = $view == 'month' ? $date->copy()->endOfMonth() : $date->copy()->endOfWeek(Carbon::SUNDAY);

        $entries = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->with('element')
            ->orderBy('date', 'asc')
            ->orderBy('heure_debut', 'asc')
            ->get()
            ->groupBy(function($entry) {
                return $entry->date->format('Y-m-d');
            });

        // Pour les admins, récupérer la liste des utilisateurs
        $users = $isAdmin ? User::orderBy('name')->get() : collect();

        return view('time-entries.calendar', compact('user', 'currentUser', 'isAdmin', 'users', 'view', 'date', 'entries', 'startDate', 'endDate', 'selectedUserId'));
    }

    /**
     * API pour récupérer les données du calendrier
     */
    public function getCalendarData(Request $request)
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser->isAdminGeneral();
        
        // Pour les admins, permettre de sélectionner un utilisateur
        $selectedUserId = $request->get('user_id');
        if ($isAdmin && $selectedUserId) {
            $user = User::findOrFail($selectedUserId);
        } else {
            $user = $currentUser;
        }
        
        $startDate = Carbon::parse($request->get('start', Carbon::today()->startOfMonth()));
        $endDate = Carbon::parse($request->get('end', Carbon::today()->endOfMonth()));

        $entries = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->with('element')
            ->orderBy('date', 'asc')
            ->orderBy('heure_debut', 'asc')
            ->get();

        $formattedEntries = $entries->map(function ($entry) {
            return [
                'id' => $entry->id,
                'date' => $entry->date->format('Y-m-d'),
                'heure_debut' => $entry->heure_debut_formatted,
                'heure_fin' => $entry->heure_fin_formatted,
                'time_range' => $entry->time_range,
                'duration' => $entry->getDurationInHours(),
                'description' => $entry->description,
                'element_type' => $entry->element_type,
                'element_id' => $entry->element_id,
                'element_name' => $entry->element ? ($entry->element->code ?? '') . ' - ' . ($entry->element->libelle ?? '') : null,
            ];
        });

        return response()->json([
            'entries' => $formattedEntries,
            'totals' => [
                'day' => $this->timeEntryService->calculateTotalsForDate($user, $startDate),
                'week' => $this->timeEntryService->calculateTotalsForWeek($user, $startDate),
                'month' => $this->timeEntryService->calculateTotalsForMonth($user, $startDate),
            ],
        ]);
    }

    /**
     * API pour vérifier les chevauchements
     */
    public function checkOverlap(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i',
            'time_entry_id' => 'nullable|integer', // Pour exclure lors de l'édition
        ]);

        $tempEntry = new TimeEntry();
        $tempEntry->user_id = $user->id;
        $tempEntry->date = Carbon::parse($validated['date']);
        $tempEntry->heure_debut = $validated['heure_debut'] . ':00'; // Ajouter les secondes pour le format TIME
        $tempEntry->heure_fin = $validated['heure_fin'] . ':00';
        if (isset($validated['time_entry_id'])) {
            $tempEntry->id = $validated['time_entry_id'];
        }

        $overlapCheck = $this->timeEntryService->checkTimeOverlap($tempEntry, $user);

        return response()->json($overlapCheck);
    }

    /**
     * API pour calculer les totaux
     */
    public function totals(Request $request)
    {
        $user = Auth::user();
        $date = $request->filled('date') ? Carbon::parse($request->date) : Carbon::today();

        $totals = [
            'day' => $this->timeEntryService->calculateTotalsForDate($user, $date),
            'week' => $this->timeEntryService->calculateTotalsForWeek($user, $date),
            'month' => $this->timeEntryService->calculateTotalsForMonth($user, $date),
        ];

        return response()->json($totals);
    }

    /**
     * Export PDF
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $startDate = $request->filled('start') ? Carbon::parse($request->start) : ($request->filled('date_start') ? Carbon::parse($request->date_start) : Carbon::today()->startOfMonth());
        $endDate = $request->filled('end') ? Carbon::parse($request->end) : ($request->filled('date_end') ? Carbon::parse($request->date_end) : Carbon::today()->endOfMonth());

        return $this->exportService->generateTimeEntryPdf($user->id, $startDate, $endDate);
    }

    /**
     * Export Excel
     */
    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $startDate = $request->filled('start') ? Carbon::parse($request->start) : ($request->filled('date_start') ? Carbon::parse($request->date_start) : Carbon::today()->startOfMonth());
        $endDate = $request->filled('end') ? Carbon::parse($request->end) : ($request->filled('date_end') ? Carbon::parse($request->date_end) : Carbon::today()->endOfMonth());

        return $this->exportService->generateTimeEntryExcel($user->id, $startDate, $endDate);
    }

    /**
     * Déplacer une activité (drag & drop)
     */
    public function move(Request $request, TimeEntry $timeEntry)
    {
        $user = Auth::user();

        // Vérifier les permissions
        if ($timeEntry->user_id !== $user->id && !$user->isAdminGeneral()) {
            return response()->json(['success' => false, 'message' => 'Accès refusé.'], 403);
        }

        // Vérifier la limite de 7 jours
        if (!$timeEntry->canEdit()) {
            return response()->json(['success' => false, 'message' => 'Vous ne pouvez modifier que les activités des 7 derniers jours.'], 403);
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
        ], [
            'date.required' => 'La date est obligatoire.',
            'date.date' => 'La date doit être une date valide.',
            'heure_debut.required' => 'L\'heure de début est obligatoire.',
            'heure_debut.date_format' => 'L\'heure de début doit être au format HH:mm.',
            'heure_fin.required' => 'L\'heure de fin est obligatoire.',
            'heure_fin.date_format' => 'L\'heure de fin doit être au format HH:mm.',
            'heure_fin.after' => 'L\'heure de fin doit être supérieure à l\'heure de début.',
        ]);

        try {
            // Normaliser les heures
            $heureDebut = strlen($validated['heure_debut']) == 5 ? $validated['heure_debut'] . ':00' : $validated['heure_debut'];
            $heureFin = strlen($validated['heure_fin']) == 5 ? $validated['heure_fin'] . ':00' : $validated['heure_fin'];
            
            // Calculer la durée
            $start = Carbon::parse($validated['date'] . ' ' . $heureDebut);
            $end = Carbon::parse($validated['date'] . ' ' . $heureFin);
            $dureeHeures = $start->diffInHours($end, true);

            // Vérifier les chevauchements
            $tempEntry = $timeEntry->replicate();
            $tempEntry->date = Carbon::parse($validated['date']);
            $tempEntry->heure_debut = $heureDebut;
            $tempEntry->heure_fin = $heureFin;
            $tempEntry->duree_heures = $dureeHeures;

            $overlapCheck = $this->timeEntryService->checkTimeOverlap($tempEntry, $user);

            if ($overlapCheck['has_overlap'] && !$request->has('ignore_overlap')) {
                return response()->json([
                    'success' => false,
                    'overlap_warning' => true,
                    'message' => 'Cette activité chevauche avec ' . $overlapCheck['count'] . ' autre(s) activité(s).',
                    'count' => $overlapCheck['count'],
                ], 422);
            }

            // Mettre à jour l'activité
            $timeEntry->update([
                'date' => Carbon::parse($validated['date']),
                'heure_debut' => $heureDebut,
                'heure_fin' => $heureFin,
                'duree_heures' => $dureeHeures,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Activité déplacée avec succès !',
                'time_entry' => [
                    'id' => $timeEntry->id,
                    'date' => $timeEntry->date->format('Y-m-d'),
                    'heure_debut' => $timeEntry->heure_debut_formatted,
                    'heure_fin' => $timeEntry->heure_fin_formatted,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur déplacement time entry', [
                'time_entry_id' => $timeEntry->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du déplacement.',
            ], 500);
        }
    }

    /**
     * Redimensionner une activité (drag resize)
     */
    public function resize(Request $request, TimeEntry $timeEntry)
    {
        $user = Auth::user();

        // Vérifier les permissions
        if ($timeEntry->user_id !== $user->id && !$user->isAdminGeneral()) {
            return response()->json(['success' => false, 'message' => 'Accès refusé.'], 403);
        }

        // Vérifier la limite de 7 jours
        if (!$timeEntry->canEdit()) {
            return response()->json(['success' => false, 'message' => 'Vous ne pouvez modifier que les activités des 7 derniers jours.'], 403);
        }

        $validated = $request->validate([
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
        ], [
            'heure_debut.required' => 'L\'heure de début est obligatoire.',
            'heure_debut.date_format' => 'L\'heure de début doit être au format HH:mm.',
            'heure_fin.required' => 'L\'heure de fin est obligatoire.',
            'heure_fin.date_format' => 'L\'heure de fin doit être au format HH:mm.',
            'heure_fin.after' => 'L\'heure de fin doit être supérieure à l\'heure de début.',
        ]);

        try {
            // Normaliser les heures
            $heureDebut = strlen($validated['heure_debut']) == 5 ? $validated['heure_debut'] . ':00' : $validated['heure_debut'];
            $heureFin = strlen($validated['heure_fin']) == 5 ? $validated['heure_fin'] . ':00' : $validated['heure_fin'];
            
            // Calculer la durée
            $start = Carbon::parse($timeEntry->date->format('Y-m-d') . ' ' . $heureDebut);
            $end = Carbon::parse($timeEntry->date->format('Y-m-d') . ' ' . $heureFin);
            $dureeHeures = $start->diffInHours($end, true);

            // Vérifier les chevauchements
            $tempEntry = $timeEntry->replicate();
            $tempEntry->heure_debut = $heureDebut;
            $tempEntry->heure_fin = $heureFin;
            $tempEntry->duree_heures = $dureeHeures;

            $overlapCheck = $this->timeEntryService->checkTimeOverlap($tempEntry, $user);

            if ($overlapCheck['has_overlap'] && !$request->has('ignore_overlap')) {
                return response()->json([
                    'success' => false,
                    'overlap_warning' => true,
                    'message' => 'Cette activité chevauche avec ' . $overlapCheck['count'] . ' autre(s) activité(s).',
                    'count' => $overlapCheck['count'],
                ], 422);
            }

            // Mettre à jour l'activité
            $timeEntry->update([
                'heure_debut' => $heureDebut,
                'heure_fin' => $heureFin,
                'duree_heures' => $dureeHeures,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Activité redimensionnée avec succès !',
                'time_entry' => [
                    'id' => $timeEntry->id,
                    'heure_debut' => $timeEntry->heure_debut_formatted,
                    'heure_fin' => $timeEntry->heure_fin_formatted,
                    'duration' => $timeEntry->getDurationInHours(),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur redimensionnement time entry', [
                'time_entry_id' => $timeEntry->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du redimensionnement.',
            ], 500);
        }
    }

    /**
     * Dupliquer une activité
     */
    public function duplicate(Request $request, TimeEntry $timeEntry)
    {
        $user = Auth::user();

        // Vérifier les permissions
        if ($timeEntry->user_id !== $user->id && !$user->isAdminGeneral()) {
            return response()->json(['success' => false, 'message' => 'Accès refusé.'], 403);
        }

        $validated = $request->validate([
            'date' => 'nullable|date',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i',
        ], [
            'date.date' => 'La date doit être une date valide.',
            'heure_debut.date_format' => 'L\'heure de début doit être au format HH:mm.',
            'heure_fin.date_format' => 'L\'heure de fin doit être au format HH:mm.',
        ]);

        try {
            $newDate = $validated['date'] ? Carbon::parse($validated['date']) : $timeEntry->date;
            $heureDebut = $validated['heure_debut'] 
                ? (strlen($validated['heure_debut']) == 5 ? $validated['heure_debut'] . ':00' : $validated['heure_debut'])
                : $timeEntry->heure_debut;
            $heureFin = $validated['heure_fin']
                ? (strlen($validated['heure_fin']) == 5 ? $validated['heure_fin'] . ':00' : $validated['heure_fin'])
                : $timeEntry->heure_fin;

            // Calculer la durée
            $start = Carbon::parse($newDate->format('Y-m-d') . ' ' . $heureDebut);
            $end = Carbon::parse($newDate->format('Y-m-d') . ' ' . $heureFin);
            $dureeHeures = $start->diffInHours($end, true);

            // Créer la nouvelle activité
            $newEntry = TimeEntry::create([
                'user_id' => $user->id,
                'date' => $newDate,
                'heure_debut' => $heureDebut,
                'heure_fin' => $heureFin,
                'duree_heures' => $dureeHeures,
                'description' => $timeEntry->description . ' (copie)',
                'element_type' => $timeEntry->element_type,
                'element_id' => $timeEntry->element_id,
                'is_recurring' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Activité dupliquée avec succès !',
                'time_entry' => [
                    'id' => $newEntry->id,
                    'date' => $newEntry->date->format('Y-m-d'),
                    'heure_debut' => $newEntry->heure_debut_formatted,
                    'heure_fin' => $newEntry->heure_fin_formatted,
                    'description' => $newEntry->description,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur duplication time entry', [
                'time_entry_id' => $timeEntry->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la duplication.',
            ], 500);
        }
    }
}
