<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestStatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    /**
     * Menampilkan daftar permintaan servis dengan fitur pencarian dan filter status.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));
        $deviceType = trim((string) $request->query('device_type', ''));

        // Menggunakan JOIN antara service_requests, services, dan service_categories
        $requestsQuery = ServiceRequest::query()
            ->select([
                'service_requests.*',
                'services.name as service_name',
                'service_categories.name as category_name',
            ])
            ->join('services', 'service_requests.service_id', '=', 'services.id')
            ->join('service_categories', 'services.service_category_id', '=', 'service_categories.id');

        if ($search !== '') {
            $requestsQuery->where(function ($q) use ($search) {
                $q->where('service_requests.booking_code', 'like', "%{$search}%")
                    ->orWhere('service_requests.customer_name', 'like', "%{$search}%")
                    ->orWhere('service_requests.customer_whatsapp', 'like', "%{$search}%")
                    ->orWhere('service_requests.device_brand', 'like', "%{$search}%")
                    ->orWhere('service_requests.device_model', 'like', "%{$search}%")
                    ->orWhere('services.name', 'like', "%{$search}%");
            });
        }

        if ($statusFilter !== '' && in_array($statusFilter, ServiceRequest::STATUSES, true)) {
            $requestsQuery->where('service_requests.status', $statusFilter);
        }

        if ($deviceType !== '' && in_array($deviceType, ['Laptop', 'Komputer'], true)) {
            $requestsQuery->where('service_requests.device_type', $deviceType);
        }

        $serviceRequests = $requestsQuery
            ->orderByDesc('service_requests.created_at')
            ->orderByDesc('service_requests.id')
            ->get();

        $statusCounts = [
            'all' => ServiceRequest::count(),
            'Pending' => ServiceRequest::where('status', ServiceRequest::STATUS_PENDING)->count(),
            'Confirmed' => ServiceRequest::where('status', ServiceRequest::STATUS_CONFIRMED)->count(),
            'In Progress' => ServiceRequest::where('status', ServiceRequest::STATUS_IN_PROGRESS)->count(),
            'Completed' => ServiceRequest::where('status', ServiceRequest::STATUS_COMPLETED)->count(),
            'Cancelled' => ServiceRequest::where('status', ServiceRequest::STATUS_CANCELLED)->count(),
        ];

        return view('admin.service-requests.index', compact(
            'serviceRequests',
            'statusCounts',
            'search',
            'statusFilter',
            'deviceType'
        ));
    }

    /**
     * Menampilkan detail permintaan servis beserta riwayat statusnya.
     */
    public function show(ServiceRequest $serviceRequest): View
    {
        $serviceRequest->load([
            'service.category',
            'statusHistories.changedBy',
        ]);

        $statuses = ServiceRequest::STATUSES;

        return view('admin.service-requests.show', compact('serviceRequest', 'statuses'));
    }

    /**
     * Memperbarui status permintaan servis, catatan admin, dan mencatat riwayat perubahan status.
     */
    public function updateStatus(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(ServiceRequest::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'history_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status permintaan servis wajib dipilih.',
            'status.in' => 'Status permintaan servis tidak valid.',
            'estimated_cost.numeric' => 'Estimasi biaya harus berupa angka.',
        ]);

        $previousStatus = $serviceRequest->status;
        $newStatus = $validated['status'];

        DB::transaction(function () use ($serviceRequest, $validated, $previousStatus, $newStatus) {
            $serviceRequest->update([
                'status' => $newStatus,
                'admin_notes' => $validated['admin_notes'] ?? $serviceRequest->admin_notes,
                'estimated_cost' => $validated['estimated_cost'] ?? $serviceRequest->estimated_cost,
            ]);

            $note = trim((string) ($validated['history_note'] ?? ''));
            if ($note === '') {
                $note = ! empty($validated['admin_notes'])
                    ? $validated['admin_notes']
                    : "Status diperbarui dari {$previousStatus} menjadi {$newStatus} oleh admin.";
            }

            ServiceRequestStatusHistory::create([
                'service_request_id' => $serviceRequest->id,
                'changed_by_user_id' => Auth::id(),
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'note' => $note,
            ]);
        });

        return redirect()
            ->route('admin.service-requests.show', $serviceRequest)
            ->with('success', "Status permintaan servis #{$serviceRequest->booking_code} berhasil diperbarui menjadi {$newStatus}.");
    }

    /**
     * Menghapus data permintaan servis.
     */
    public function destroy(ServiceRequest $serviceRequest): RedirectResponse
    {
        $code = $serviceRequest->booking_code;
        $serviceRequest->delete();

        return redirect()
            ->route('admin.service-requests.index')
            ->with('success', "Data permintaan servis #{$code} berhasil dihapus.");
    }
}
