@extends('dashboard')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-8 offset-2 card p-4 shadow-sm rounded border-0">

                <form action="{{ route('payments.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <input type="hidden" name="amount" value="{{ $amount }}">

                    <div class="card-body">
                        <h3 class="mb-4 text-success fw-bold text-center">💳 Payment Information</h3>
                        <hr class="mb-4">

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="alert alert-info d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">Total Amount to Pay:</span>
                                    <h4 class="mb-0 fw-bold text-primary">$ {{ number_format($amount, 2) }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Payment Method</label>
                                    <select name="payment_method" class="form-control" required>
                                        <option value="">Select Method...</option>
                                        <option value="kbzpay">KBZPay</option>
                                        <option value="cbpay">CB Pay</option>
                                        <option value="wavepay">WavePay</option>
                                        <option value="cash">Cash at Counter</option>
                                        <option value="card">Credit / Debit Card</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Transaction ID (Optional)</label>
                                    <input type="text" name="transaction_id" class="form-control"
                                        placeholder="e.g. 123456789">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Upload Payment Slip (Proof)</label>
                            <input type="file" name="payment_slip" class="form-control">
                            <small class="text-muted">Please upload a screenshot of your payment receipt.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Payment Status</label>
                            <select name="status" class="form-control">
                                <option value="pending">Pending</option>
                                <option value="completed">Completed / Paid</option>
                            </select>
                        </div>

                        <div class="row mt-4">
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-secondary w-100 rounded"
                                    onclick="window.history.back()">Back</button>
                            </div>
                            <div class="col-6">
                                <button type="submit" class="btn btn-success w-100 rounded shadow-sm">
                                    <i class="fas fa-money-check-alt me-1"></i> Submit Payment
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
