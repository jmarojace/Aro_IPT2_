<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:daily,weekly,monthly'],
        ]);

        $loans = Loan::query()
            ->with('debtor')
            ->when($validated['type'] ?? null, function ($query, string $type): void {
                $query->where('type', $type);
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'selectedType' => $validated['type'] ?? '',
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor', 'paymentSchedules');

        $payments = Payment::query()
            ->whereHas('paidPaymentSchedules.paymentSchedule', fn ($query) => $query->where('loan_id', $loan->id))
            ->with(['paidPaymentSchedules' => fn ($query) => $query
                ->whereHas('paymentSchedule', fn ($scheduleQuery) => $scheduleQuery->where('loan_id', $loan->id))])
            ->latest('paid_at')
            ->get();

        return view('loans.show', ['loan' => $loan, 'payments' => $payments]);
    }
}
