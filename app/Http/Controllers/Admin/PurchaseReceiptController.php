<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PurchaseReceiptController extends Controller
{
    public function show(Purchase $purchase): StreamedResponse
    {
        Gate::authorize('access-admin');

        abort_if($purchase->payment_receipt_path === null, 404);
        abort_unless(Storage::disk('local')->exists($purchase->payment_receipt_path), 404);

        return Storage::disk('local')->response($purchase->payment_receipt_path);
    }
}
