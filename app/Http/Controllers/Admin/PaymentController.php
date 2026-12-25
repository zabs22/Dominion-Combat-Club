<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;

/** Records what a client has paid at the academy. A mistake is removed and entered again. */
class PaymentController extends Controller
{
    public function store(Request $request, Student $student)
    {
        $payment = $student->payments()->create($request->validateWithBag('payment', [
            'description' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'between:1,9999999'],
            'paid_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'ends_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:paid_on'],
        ], [], ['paid_on' => 'date paid', 'ends_on' => 'paid until']));

        return $this->back($student, "The payment of {$payment->price()} is saved.");
    }

    public function destroy(Student $student, Payment $payment)
    {
        $payment->delete();

        return $this->back($student, "The payment of {$payment->price()} is removed.");
    }

    private function back(Student $student, string $message)
    {
        return redirect()->route('admin.students.edit', $student)->with('success', $message);
    }
}
