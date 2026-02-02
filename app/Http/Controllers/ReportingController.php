<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reporting;
use App\Models\ReportingAttachment;
use App\Services\ReportingService;
use App\Services\ExportService;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportingController extends Controller
{
    protected $reportingService;
    protected $exportService;

    public function __construct(ReportingService $reportingService, ExportService $exportService)
    {
        $this->middleware('auth');
        $this->reportingService = $reportingService;
        $this->exportService = $exportService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Reporting::with(['user', 'attachments', 'element']);
        
        // Si admin général, voit tout. Sinon, seulement ses propres reportings
        if (!$user->isAdminGeneral()) {
            $query->where('user_id', $user->id);
        } else {
            // Filtres pour admin
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
        }
        
        // Filtres par date : priorité à la plage de dates, sinon par semaine
        if ($request->filled('date_start') && $request->filled('date_end')) {
            // Filtrer par plage de dates sur soumis_at ou created_at
            $query->where(function($q) use ($request) {
                $q->whereBetween('soumis_at', [$request->date_start, $request->date_end])
                  ->orWhereBetween('created_at', [$request->date_start, $request->date_end]);
            });
        } elseif ($request->filled('semaine_start')) {
            // Filtrer par semaine
            $query->where('semaine_start', $request->semaine_start);
        }
        
        // Filtres communs
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        $reportings = $query->orderBy('semaine_start', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        $currentSemaine = $this->reportingService->getCurrentSemaine();
        $users = $user->isAdminGeneral() ? \App\Models\User::all() : collect([$user]);
        
        return view('reportings.index', compact('reportings', 'currentSemaine', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $currentSemaine = $this->reportingService->getCurrentSemaine();
        $assignments = $this->reportingService->getUserAssignments($user);
        
        // Déterminer quels types d'éléments sont disponibles
        $hasPiliers = collect($assignments)->where('type', 'pilier')->count() > 0;
        $hasObjectifsStrategiques = collect($assignments)->where('type', 'objectif_strategique')->count() > 0;
        $hasObjectifsSpecifiques = collect($assignments)->where('type', 'objectif_specifique')->count() > 0;
        
        // Récupérer les logs d'activité de la semaine
        $semaineStart = Carbon::parse($currentSemaine['semaine_start']);
        $semaineEnd = Carbon::parse($currentSemaine['semaine_end']);
        $weeklyLogs = $this->reportingService->getWeeklyActivityLogs($user, $semaineStart, $semaineEnd);
        
        return view('reportings.create', compact('currentSemaine', 'assignments', 'weeklyLogs', 'hasPiliers', 'hasObjectifsStrategiques', 'hasObjectifsSpecifiques'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Log pour diagnostic
        Log::info('Tentative de création de reporting', [
            'user_id' => $user->id,
            'request_data' => $request->except(['_token', 'attachments']),
        ]);
        
        // Parser selected_log_ids si c'est une chaîne JSON
        $selectedLogIds = $request->selected_log_ids;
        if (is_string($selectedLogIds) && !empty($selectedLogIds)) {
            $decoded = json_decode($selectedLogIds, true);
            $selectedLogIds = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($selectedLogIds)) {
            $selectedLogIds = [];
        }
        
        // Préparer les données pour la validation
        $validationData = $request->all();
        $validationData['selected_log_ids'] = $selectedLogIds;
        
        try {
            $validated = validator($validationData, [
                'type' => 'required|in:global,element',
                'element_type' => 'nullable|required_if:type,element|in:pilier,objectif_strategique,objectif_specifique',
                'element_id' => 'nullable|required_if:type,element|integer',
                'activites_realisees' => 'nullable|string',
                'difficultes' => 'nullable|string',
                'commentaires' => 'nullable|string',
                'selected_log_ids' => 'nullable|array',
                'selected_log_ids.*' => 'integer',
                'statut' => 'required|in:brouillon,soumis',
                'attachments.*' => 'file|max:51200', // 50 MB en KB
            ])->validate();
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Erreur de validation lors de la création de reporting', [
                'user_id' => $user->id,
                'errors' => $e->errors(),
                'request_data' => $request->except(['_token', 'attachments']),
            ]);
            return back()->withErrors($e->errors())->withInput();
        }
        
        $currentSemaine = $this->reportingService->getCurrentSemaine();
        
        // Vérifier si reporting existe déjà
        $exists = $this->reportingService->hasReportingForSemaine(
            $user, 
            $currentSemaine['semaine_start'],
            $request->type,
            $request->element_type,
            $request->element_id
        );
        
        if ($exists) {
            Log::warning('Tentative de création d\'un reporting existant', [
                'user_id' => $user->id,
                'semaine_start' => $currentSemaine['semaine_start'],
                'type' => $request->type,
                'element_type' => $request->element_type,
                'element_id' => $request->element_id,
            ]);
            return back()->withErrors(['semaine' => 'Un reporting existe déjà pour cette semaine.'])->withInput();
        }
        
        $reporting = Reporting::create([
            'user_id' => $user->id,
            'type' => $request->type,
            'element_type' => $request->type === 'element' ? $request->element_type : null,
            'element_id' => $request->type === 'element' ? $request->element_id : null,
            'semaine_start' => $currentSemaine['semaine_start'],
            'semaine_end' => $currentSemaine['semaine_end'],
            'annee' => $currentSemaine['annee'],
            'numero_semaine' => $currentSemaine['numero_semaine'],
            'activites_realisees' => $request->activites_realisees,
            'difficultes' => $request->difficultes,
            'commentaires' => $request->commentaires,
            'selected_log_ids' => $selectedLogIds,
            'statut' => $request->statut,
            'soumis_at' => $request->statut === 'soumis' ? now() : null,
        ]);
        
        // Gérer les pièces jointes
        if ($request->hasFile('attachments')) {
            $this->storeAttachments($reporting, $request->file('attachments'));
        }
        
        Log::info('Reporting créé avec succès', [
            'reporting_id' => $reporting->id,
            'user_id' => $user->id,
            'type' => $reporting->type,
            'statut' => $reporting->statut,
        ]);
        
        $message = $request->statut === 'soumis' 
            ? 'Reporting soumis avec succès !' 
            : 'Reporting enregistré en brouillon !';
        
        return redirect()->route('reportings.index')->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(Reporting $reporting)
    {
        $user = Auth::user();
        
        // Vérifier permissions
        if (!$user->isAdminGeneral() && $reporting->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }
        
        $reporting->load(['user', 'attachments', 'element']);
        
        // Récupérer les logs d'activité de la semaine du reporting
        $semaineStart = Carbon::parse($reporting->semaine_start);
        $semaineEnd = Carbon::parse($reporting->semaine_end);
        $weeklyLogs = $this->reportingService->getWeeklyActivityLogs($reporting->user, $semaineStart, $semaineEnd);
        
        return view('reportings.show', compact('reporting', 'weeklyLogs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reporting $reporting)
    {
        $user = Auth::user();
        
        // Vérifier les permissions
        if (!$user->isAdminGeneral() && $reporting->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }
        
        // Empêcher la modification des reportings soumis
        if ($reporting->statut === 'soumis') {
            return redirect()->route('reportings.show', $reporting)
                ->with('error', 'Ce rapport est soumis et ne peut plus être modifié.');
        }
        
        $currentSemaine = $this->reportingService->getCurrentSemaine();
        $assignments = $this->reportingService->getUserAssignments($user);
        
        // Récupérer les logs d'activité de la semaine DU REPORTING (pas la semaine actuelle)
        $semaineStart = Carbon::parse($reporting->semaine_start);
        $semaineEnd = Carbon::parse($reporting->semaine_end);
        $weeklyLogs = $this->reportingService->getWeeklyActivityLogs($user, $semaineStart, $semaineEnd);
        
        return view('reportings.edit', compact('reporting', 'currentSemaine', 'assignments', 'weeklyLogs'));
    }

    public function editOld(Reporting $reporting)
    {
        $user = Auth::user();
        
        // Vérifier permissions
        if (!$user->isAdminGeneral() && $reporting->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }
        
        $currentSemaine = $this->reportingService->getCurrentSemaine();
        $assignments = $this->reportingService->getUserAssignments($user);
        
        // Déterminer quels types d'éléments sont disponibles
        $hasPiliers = collect($assignments)->where('type', 'pilier')->count() > 0;
        $hasObjectifsStrategiques = collect($assignments)->where('type', 'objectif_strategique')->count() > 0;
        $hasObjectifsSpecifiques = collect($assignments)->where('type', 'objectif_specifique')->count() > 0;
        
        $reporting->load('attachments');
        
        return view('reportings.edit', compact('reporting', 'currentSemaine', 'assignments', 'hasPiliers', 'hasObjectifsStrategiques', 'hasObjectifsSpecifiques'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reporting $reporting)
    {
        $user = Auth::user();
        
        // Vérifier permissions
        if (!$user->isAdminGeneral() && $reporting->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }
        
        // Empêcher la modification des reportings soumis
        if ($reporting->statut === 'soumis') {
            return redirect()->route('reportings.show', $reporting)
                ->with('error', 'Ce rapport est soumis et ne peut plus être modifié.');
        }
        
        // Parser selected_log_ids si c'est une chaîne JSON
        $selectedLogIds = $request->selected_log_ids;
        if (is_string($selectedLogIds) && !empty($selectedLogIds)) {
            $decoded = json_decode($selectedLogIds, true);
            $selectedLogIds = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($selectedLogIds)) {
            $selectedLogIds = $reporting->selected_log_ids ?? [];
        }
        
        // Préparer les données pour la validation
        $validationData = $request->all();
        $validationData['selected_log_ids'] = $selectedLogIds;
        
        $validated = validator($validationData, [
            'type' => 'required|in:global,element',
            'element_type' => 'nullable|required_if:type,element|in:pilier,objectif_strategique,objectif_specifique',
            'element_id' => 'nullable|required_if:type,element|integer',
            'activites_realisees' => 'nullable|string',
            'difficultes' => 'nullable|string',
            'commentaires' => 'nullable|string',
            'selected_log_ids' => 'nullable|array',
            'selected_log_ids.*' => 'integer',
            'statut' => 'required|in:brouillon,soumis',
            'attachments.*' => 'file|max:51200',
        ])->validate();
        
        $oldValues = $reporting->getAttributes();
        
        $reporting->update([
            'type' => $request->type,
            'element_type' => $request->type === 'element' ? $request->element_type : null,
            'element_id' => $request->type === 'element' ? $request->element_id : null,
            'activites_realisees' => $request->activites_realisees,
            'difficultes' => $request->difficultes,
            'commentaires' => $request->commentaires,
            'selected_log_ids' => $selectedLogIds,
            'statut' => $request->statut,
            'soumis_at' => $request->statut === 'soumis' && !$reporting->soumis_at ? now() : $reporting->soumis_at,
        ]);

        // Logger l'action dans l'audit trail
        app(AuditLogService::class)->logUpdate(
            $reporting,
            $oldValues,
            $reporting->getAttributes(),
            "Modification d'un reporting hebdomadaire"
        );
        
        // Gérer les nouvelles pièces jointes
        if ($request->hasFile('attachments')) {
            $this->storeAttachments($reporting, $request->file('attachments'));
        }
        
        $message = $request->statut === 'soumis' 
            ? 'Reporting mis à jour et soumis !' 
            : 'Reporting mis à jour !';
        
        return redirect()->route('reportings.index')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reporting $reporting)
    {
        $user = Auth::user();
        
        // Vérifier permissions
        if (!$user->isAdminGeneral() && $reporting->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }
        
        // Logger l'action avant suppression
        app(AuditLogService::class)->logDelete($reporting, "Suppression d'un reporting hebdomadaire");
        
        // Soft delete (archivage)
        $reporting->delete();
        
        return redirect()->route('reportings.index')->with('success', 'Reporting supprimé avec succès !');
    }

    /**
     * Stocker les pièces jointes
     */
    protected function storeAttachments(Reporting $reporting, array $files)
    {
        $uploadPath = "reportings/{$reporting->user_id}/{$reporting->id}";
        
        // Créer le répertoire s'il n'existe pas
        if (!Storage::disk('public')->exists($uploadPath)) {
            Storage::disk('public')->makeDirectory($uploadPath);
        }
        
        foreach ($files as $file) {
            $originalName = $file->getClientOriginalName();
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs($uploadPath, $filename, 'public');
            
            ReportingAttachment::create([
                'reporting_id' => $reporting->id,
                'filename' => $filename,
                'original_filename' => $originalName,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'file_path' => $path,
            ]);
        }
    }

    /**
     * Supprimer une pièce jointe
     */
    public function destroyAttachment(ReportingAttachment $attachment)
    {
        $user = Auth::user();
        $reporting = $attachment->reporting;
        
        // Vérifier permissions
        if (!$user->isAdminGeneral() && $reporting->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }
        
        $attachment->deleteFile();
        $attachment->delete();
        
        return back()->with('success', 'Pièce jointe supprimée !');
    }

    /**
     * Statistiques des reportings par semaine (admin uniquement)
     */
    public function stats(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isAdminGeneral()) {
            abort(403, 'Accès non autorisé');
        }
        
        $weekOffset = (int) $request->get('week_offset', 0);
        
        // Calculer la semaine cible (Lundi-Dimanche)
        $targetDate = Carbon::now()->addWeeks($weekOffset);
        $semaineStart = $targetDate->copy()->startOfWeek(Carbon::MONDAY);
        $semaineEnd = $semaineStart->copy()->endOfWeek(Carbon::SUNDAY);
        $numeroSemaine = $semaineStart->isoWeek();
        $annee = $semaineStart->year;
        
        // Récupérer tous les utilisateurs
        $users = \App\Models\User::all();
        
        // Récupérer les reportings de la semaine (soumis uniquement)
        $reportings = Reporting::where('semaine_start', $semaineStart->format('Y-m-d'))
            ->where('statut', 'soumis')
            ->with('user')
            ->orderBy('soumis_at', 'asc') // Trier par date de soumission (premier soumis = rang 1)
            ->get()
            ->keyBy('user_id');
        
        // Calculer la date limite (dimanche 23h59)
        $deadline = $semaineEnd->copy()->endOfDay();
        $now = Carbon::now();
        $isWeekPast = $now->isAfter($deadline);
        
        // Préparer les données avec rang
        $usersData = [];
        $submitted = 0;
        $pending = 0;
        $rank = 1; // Rang pour les reportings soumis
        
        // D'abord, traiter les utilisateurs avec reporting soumis (avec rang)
        foreach ($users as $user) {
            $reporting = $reportings->get($user->id);
            $hasReporting = $reporting !== null;
            
            if ($hasReporting) {
                $submitted++;
                $isLate = $isWeekPast && $reporting->soumis_at && $reporting->soumis_at->isAfter($deadline);
                
                $usersData[] = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'has_reporting' => true,
                    'reporting_id' => $reporting->id,
                    'reporting_type' => $reporting->type,
                    'submitted_at' => $reporting->soumis_at ? $reporting->soumis_at->format('d/m/Y à H:i') : null,
                    'submitted_at_date' => $reporting->soumis_at ? $reporting->soumis_at->format('d/m/Y') : null,
                    'submitted_at_time' => $reporting->soumis_at ? $reporting->soumis_at->format('H:i') : null,
                    'submitted_at_datetime' => $reporting->soumis_at ? $reporting->soumis_at->toDateTimeString() : null,
                    'rank' => $rank++,
                    'is_late' => $isLate,
                    'status' => $isLate ? 'late' : 'submitted',
                ];
            }
        }
        
        // Ensuite, traiter les utilisateurs sans reporting (en attente)
        foreach ($users as $user) {
            $reporting = $reportings->get($user->id);
            $hasReporting = $reporting !== null;
            
            if (!$hasReporting) {
                $pending++;
                $isLate = $isWeekPast; // En retard si la semaine est passée
                
                $usersData[] = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'has_reporting' => false,
                    'reporting_id' => null,
                    'reporting_type' => null,
                    'submitted_at' => null,
                    'submitted_at_date' => null,
                    'submitted_at_time' => null,
                    'submitted_at_datetime' => null,
                    'rank' => null,
                    'is_late' => $isLate,
                    'status' => $isLate ? 'late' : 'pending',
                ];
            }
        }
        
        // Trier les données : d'abord les soumis (par rang), puis les en attente
        usort($usersData, function($a, $b) {
            // Si les deux ont un rang, trier par rang
            if ($a['rank'] !== null && $b['rank'] !== null) {
                return $a['rank'] <=> $b['rank'];
            }
            // Si seulement a a un rang, a vient avant
            if ($a['rank'] !== null) {
                return -1;
            }
            // Si seulement b a un rang, b vient avant
            if ($b['rank'] !== null) {
                return 1;
            }
            // Si aucun n'a de rang, trier par nom
            return strcmp($a['name'], $b['name']);
        });
        
        $total = $users->count();
        $completionRate = $total > 0 ? round(($submitted / $total) * 100, 1) : 0;
        
        $weekLabel = "Semaine {$numeroSemaine} ({$semaineStart->format('d/m')} - {$semaineEnd->format('d/m/Y')})";
        
        return response()->json([
            'week_label' => $weekLabel,
            'submitted' => $submitted,
            'pending' => $pending,
            'total' => $total,
            'completion_rate' => $completionRate,
            'users' => $usersData,
        ]);
    }

    /**
     * Page dédiée pour afficher les statistiques des reportings (remplace la modale).
     */
    public function statsPage(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isAdminGeneral()) {
            abort(403, 'Accès non autorisé');
        }
        
        return view('reportings.stats');
    }

    /**
     * Envoyer un rappel de reporting à un utilisateur (admin uniquement)
     */
    public function sendReminder(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isAdminGeneral()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'week_offset' => 'nullable|integer',
        ]);
        
        $targetUser = \App\Models\User::findOrFail($request->user_id);
        
        // Calculer la semaine cible
        $weekOffset = (int) $request->get('week_offset', 0);
        $targetDate = Carbon::now()->addWeeks($weekOffset);
        $semaineStart = $targetDate->copy()->startOfWeek(Carbon::MONDAY);
        $semaineEnd = $semaineStart->copy()->endOfWeek(Carbon::SUNDAY);
        
        // Vérifier quels reportings manquent pour cette semaine
        $assignments = $this->reportingService->getUserAssignments($targetUser);
        $pendingReportings = [];
        
        // Vérifier reporting global
        if (!$this->reportingService->hasReportingForSemaine($targetUser, $semaineStart->format('Y-m-d'), 'global')) {
            $pendingReportings[] = [
                'type' => 'global',
                'element_type' => null,
                'element_id' => null,
                'label' => 'Reporting global',
            ];
        }
        
        // Vérifier reportings par élément
        foreach ($assignments as $assignment) {
            if (!$this->reportingService->hasReportingForSemaine(
                $targetUser, 
                $semaineStart->format('Y-m-d'), 
                'element', 
                $assignment['type'], 
                $assignment['id']
            )) {
                $pendingReportings[] = [
                    'type' => 'element',
                    'element_type' => $assignment['type'],
                    'element_id' => $assignment['id'],
                    'label' => $assignment['code'] . ' - ' . $assignment['libelle'],
                ];
            }
        }
        
        if (empty($pendingReportings)) {
            return response()->json([
                'success' => false,
                'message' => 'Cet utilisateur a déjà soumis tous ses reportings pour cette semaine.'
            ], 400);
        }
        
        // Respecter la préférence de l'utilisateur pour les rappels de reporting
        if (!($targetUser->email_weekly_reporting_reminders ?? true)) {
            return response()->json([
                'success' => false,
                'message' => 'Cet utilisateur a désactivé les rappels de reporting par email. Aucun email ne sera envoyé.'
            ], 400);
        }
        
        try {
            // Envoyer la notification
            $targetUser->notify(new \App\Notifications\ReportingReminder($targetUser, $pendingReportings));
            
            Log::info('Rappel de reporting envoyé manuellement', [
                'admin_id' => $user->id,
                'target_user_id' => $targetUser->id,
                'week_offset' => $weekOffset,
                'pending_reportings_count' => count($pendingReportings),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => "Rappel envoyé avec succès à {$targetUser->name}"
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi du rappel de reporting', [
                'admin_id' => $user->id,
                'target_user_id' => $targetUser->id,
                'error' => $e->getMessage(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du rappel: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Générer et télécharger le PDF du reporting
     */
    public function downloadPDF(Reporting $reporting)
    {
        $user = Auth::user();
        
        // Vérifier permissions
        if (!$user->isAdminGeneral() && $reporting->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }
        
        // Utiliser le service unifié d'export
        return $this->exportService->generateReportingPdf($reporting->id);
    }
}
