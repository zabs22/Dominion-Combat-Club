@extends('layouts.admin')

@section('page-title', $student->exists ? $student->user->name : 'Add client')

@section('page')
    <x-admin.form :action="$student->exists ? route('admin.students.update', $student) : route('admin.students.store')" :update="$student->exists" :back="route('admin.students.index')">
        <x-admin.field name="name" label="Full name" :value="$student->user?->name" required wide />
        <x-admin.field name="phone" label="Phone number" type="tel" :value="$student->user?->phone" required hint="They log in with this number." />
        <x-admin.field name="password" :label="$student->exists ? 'New password' : 'Password'" type="password" autocomplete="new-password" :required="! $student->exists"
                       :hint="$student->exists ? 'Leave empty to keep the current one. A new one logs them out everywhere.' : 'At least 8 characters.'" />
        @if ($student->exists)
            <x-admin.field name="is_active" label="Can log in" type="checkbox" :value="$student->user->is_active" wide />
            <fieldset class="sm:col-span-2" aria-describedby="classes-hint">
                <legend class="field-label">Registered classes</legend>
                <input type="hidden" name="classes[]" value="">
                <div class="mt-2 flex flex-wrap gap-3">
                    @forelse ($classes as $id => $title)
                        <label class="pick">
                            <input type="checkbox" name="classes[]" value="{{ $id }}" @checked(in_array($id, old('classes', $registered)))>
                            <span class="font-semibold">{{ $title }}</span>
                        </label>
                    @empty
                        <p>No classes yet. <a class="link" href="{{ route('admin.classes.create') }}">Add a class</a></p>
                    @endforelse
                </div>
                <p id="classes-hint" class="mt-2 text-[0.9375rem] text-soft">They get a place every time these classes are on the schedule. Choose a class again to take them off it and free their coming places.</p>
                @error('classes')<p class="field-error">{{ $message }}</p>@enderror
            </fieldset>
        @endif
    </x-admin.form>

    @if ($student->exists)
        <section class="mt-20 max-w-3xl" aria-labelledby="payments-heading">
            <h2 id="payments-heading" class="t-section">Payments</h2>
            <p class="mt-4 mb-8 text-soft">Write down what they paid at the academy. They see this list on their page.</p>
            @if ($payments->isNotEmpty())
                <ul class="mb-12 border-b-2 border-line">
                    @foreach ($payments as $payment)
                        <x-public.payment-row :payment="$payment">
                            <form method="POST" action="{{ route('admin.students.payments.destroy', [$student, $payment]) }}" onsubmit="return confirm('Remove this payment? The client will no longer see it.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link cursor-pointer text-soft">Remove<span class="sr-only"> {{ $payment->description }}, {{ $payment->price() }}</span></button>
                            </form>
                        </x-public.payment-row>
                    @endforeach
                </ul>
            @endif
            <h3 class="t-card mb-6">Add a payment</h3>
            <x-admin.form :action="route('admin.students.payments.store', $student)" submit="Add payment">
                <x-admin.field bag="payment" name="description" label="Paid for" required placeholder="Monthly membership" maxlength="120" />
                <x-admin.field bag="payment" name="amount" label="Amount in birr" type="number" min="1" step="0.01" required />
                <x-admin.field bag="payment" name="paid_on" label="Date paid" type="date" :value="now()->format('Y-m-d')" :max="now()->format('Y-m-d')" required />
                <x-admin.field bag="payment" name="ends_on" label="Paid until (optional)" type="date" />
            </x-admin.form>
        </section>
    @endif
@endsection
