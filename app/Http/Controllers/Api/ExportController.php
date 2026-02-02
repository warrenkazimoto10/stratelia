<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ExportController extends Controller
{
    private ExportService $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->middleware('auth');
        $this->exportService = $exportService;
    }

    /**
     * Générer le PDF d'un reporting
     * POST /api/exports/reporting/pdf
     */
    public function generateReportingPdf(Request $request)
    {
        $request->validate([
            'reporting_id' => 'required|integer|exists:reportings,id',
        ]);

        $user = Auth::user();
        $reporting = \App\Models\Reporting::findOrFail($request->reporting_id);

        // Vérifier permissions
        if (!$user->isAdminGeneral() && $reporting->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            return $this->exportService->generateReportingPdf($request->reporting_id);
        } catch (\Exception $e) {
            Log::error('Erreur génération PDF reporting', [
                'reporting_id' => $request->reporting_id,
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération du PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Générer plusieurs PDFs de reportings en batch
     * POST /api/exports/reporting/batch-pdf
     */
    public function generateBatchReportingPdfs(Request $request)
    {
        $user = Auth::user();

        // Seuls les admins peuvent générer des PDFs batch
        if (!$user->isAdminGeneral()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Seuls les administrateurs peuvent générer des PDFs batch.'
            ], 403);
        }

        $request->validate([
            'user_ids' => 'required|array|min:1|max:50',
            'user_ids.*' => 'integer|exists:users,id',
            'semaine_start' => 'required|date',
        ]);

        try {
            return $this->exportService->generateBatchReportingPdfs(
                $request->user_ids,
                $request->semaine_start
            );
        } catch (\Exception $e) {
            Log::error('Erreur génération PDF batch', [
                'user_ids' => $request->user_ids,
                'semaine_start' => $request->semaine_start,
                'admin_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération des PDFs: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Générer le PDF d'une feuille de temps
     * POST /api/exports/time-entry/pdf
     */
    public function generateTimeEntryPdf(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $user = Auth::user();
        $targetUserId = $request->user_id;

        // Vérifier permissions
        if (!$user->isAdminGeneral() && $targetUserId !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            $startDate = $request->start_date ? Carbon::parse($request->start_date) : null;
            $endDate = $request->end_date ? Carbon::parse($request->end_date) : null;

            return $this->exportService->generateTimeEntryPdf($targetUserId, $startDate, $endDate);
        } catch (\Exception $e) {
            Log::error('Erreur génération PDF feuille de temps', [
                'user_id' => $targetUserId,
                'request_user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération du PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Générer l'Excel d'une feuille de temps
     * POST /api/exports/time-entry/excel
     */
    public function generateTimeEntryExcel(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $user = Auth::user();
        $targetUserId = $request->user_id;

        // Vérifier permissions
        if (!$user->isAdminGeneral() && $targetUserId !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            $startDate = $request->start_date ? Carbon::parse($request->start_date) : null;
            $endDate = $request->end_date ? Carbon::parse($request->end_date) : null;

            return $this->exportService->generateTimeEntryExcel($targetUserId, $startDate, $endDate);
        } catch (\Exception $e) {
            Log::error('Erreur génération Excel feuille de temps', [
                'user_id' => $targetUserId,
                'request_user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération de l\'Excel: ' . $e->getMessage()
            ], 500);
        }
    }
}
