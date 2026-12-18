<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePartnerInquiryRequest;
use App\Support\UlamContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function create(Request $request): View
    {
        $allowedTypes = ['overseas-importer', 'private-label', 'distributor', 'horeca'];
        $queryType = (string) $request->query('type', 'overseas-importer');
        $selectedType = in_array($queryType, $allowedTypes, true) ? $queryType : 'overseas-importer';

        $selectedProduct = (string) $request->query('product', 'All Ulam Products');

        return view('pages.partner', [
            'products' => UlamContent::products(),
            'selectedType' => old('partner_type', $selectedType),
            'selectedProduct' => old('product', $selectedProduct),
            'receipt' => session('inquiry_receipt'),
        ]);
    }

    public function store(StorePartnerInquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $referenceId = 'UL-'.random_int(100000, 999999);

        $receipt = [
            'ref_id' => $referenceId,
            'partner_type' => $validated['partner_type'],
            'name' => $validated['name'],
            'company' => $validated['company'],
            'email' => $validated['email'],
            'country' => $validated['country'],
            'product' => $validated['product'],
            'volume' => $validated['volume'],
            'notes' => $validated['notes'] ?? '-',
        ];

        return redirect()
            ->route('partner')
            ->with('inquiry_receipt', $receipt)
            ->with('toast', __('site.partner.toast', ['ref' => $referenceId]));
    }
}
