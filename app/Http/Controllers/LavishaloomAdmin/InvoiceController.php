<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\InvoiceSequence;

class InvoiceController extends Controller
{
    /* ================= LIST ================= */

    public function index()
    {
        $manual = Invoice::select(
                'id',
                'invoice_number',
                'customer_name',
                'total_amount',
                'created_at',
                DB::raw("'manual' as source")
            );

        $online = Order::select(
                'orders.id',
                'orders.invoice_number',
                'customers.name as customer_name',
                'orders.total_amount',
                'orders.created_at',
                DB::raw("'online' as source")
            )
            ->join('customers', 'customers.id', '=', 'orders.customer_id')
            ->whereNotNull('orders.invoice_number');

        // 🔥 FIX: UNION ko subquery me wrap kiya (pagination safe)
        $invoices = DB::query()
            ->fromSub($manual->unionAll($online), 'all_invoices')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('lavishaloom_admin.invoice_generator.index', compact('invoices'));
    }

    /*
    |------------------------------------------------------------------
    | PDF DOWNLOAD (FINAL FIX 🔥)
    |------------------------------------------------------------------
    */

    public function downloadPdf(Request $request, $id, $type = null)
    {
        // source detection stable
        $source = $type ?? $request->get('source');

        if ($source === 'online') {

            $invoice = Order::with(['items.product','customer'])->findOrFail($id);

            $data = [
                'invoice' => $invoice,
                'items'   => $invoice->items,
                'type'    => 'online'
            ];

        } elseif ($source === 'manual') {

            $invoice = Invoice::with('items')->findOrFail($id);

            $data = [
                'invoice' => $invoice,
                'items'   => $invoice->items,
                'type'    => 'manual'
            ];

        } else {

            $invoice = Invoice::with('items')->find($id);

            if ($invoice) {
                $data = [
                    'invoice' => $invoice,
                    'items'   => $invoice->items,
                    'type'    => 'manual'
                ];
            } else {
                $order = Order::with(['items.product','customer'])->findOrFail($id);

                $data = [
                    'invoice' => $order,
                    'items'   => $order->items,
                    'type'    => 'online'
                ];
            }
        }

        $pdf = Pdf::loadView(
            'lavishaloom_admin.invoice_generator.invoice_pdf',
            $data
        )->setPaper('a4', 'portrait');

        $originalInvoiceNumber = $data['invoice']->invoice_number ?? 'invoice';
        $safeFilename = str_replace(['/', '\\'], '-', $originalInvoiceNumber);

        return $pdf->download($safeFilename . '.pdf');
    }

    /*
    |------------------------------------------------------------------
    | INVOICE NUMBER GENERATOR
    |------------------------------------------------------------------
    */

    public function generateInvoiceNumber()
    {
        return DB::transaction(function () {

            $now = now();
            $year = $now->year;
            $month = $now->month;

            if ($month >= 4) {
                $fyStart = $year;
                $fyEnd = $year + 1;
            } else {
                $fyStart = $year - 1;
                $fyEnd = $year;
            }

            $financialYear = substr($fyStart, 2) . '-' . substr($fyEnd, 2);
            $prefix = "LavishaLoom/$financialYear/";

            $last = InvoiceSequence::where('invoice_number', 'like', $prefix . '%')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $lastSerial = 0;

            if ($last && $last->invoice_number) {
                $lastSerial = intval(substr($last->invoice_number, -3));
            }

            $nextNumber = $lastSerial + 1;

            $invoiceNumber = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            InvoiceSequence::create([
                'invoice_number' => $invoiceNumber
            ]);

            return $invoiceNumber;
        });
    }

    /*
    |------------------------------------------------------------------
    | CREATE PAGE
    |------------------------------------------------------------------
    */

    public function create()
    {
        $categories = Category::active()->get();
        return view('lavishaloom_admin.invoice_generator.create', compact('categories'));
    }

    /*
    |------------------------------------------------------------------
    | STORE
    |------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string',
            'customer_address' => 'required|string',
            'items'            => 'required|array'
        ]);

        DB::beginTransaction();

        try {

            $invoiceNumber = $this->generateInvoiceNumber();

            $taxableTotal = 0;
            $gstTotal = 0;
            $grandTotal = 0;

            $invoice = Invoice::create([
                'invoice_number'   => $invoiceNumber,
                'customer_name'    => $request->customer_name,
                'customer_address' => $request->customer_address,
                'customer_phone'   => $request->customer_phone,
                'subtotal'         => 0,
                'gst_amount'       => 0,
                'total_amount'     => 0,
            ]);

            foreach ($request->items as $item) {

                $category = Category::where('name', $item['category_name'])->first();

                $price = floatval($item['price']);

                // 🔥 FIX: null safe
                $gstPercent = $category->gst_percentage ?? 0;
                $hsnCode    = $category->hsn_code ?? '6304';

                $gstAmount = $gstPercent > 0
                    ? ($price * $gstPercent) / (100 + $gstPercent)
                    : 0;

                $taxableAmount = $price - $gstAmount;

                $taxableTotal += $taxableAmount;
                $gstTotal += $gstAmount;
                $grandTotal += $price;

                InvoiceItem::create([
                    'invoice_id'     => $invoice->id,
                    'category_name'  => $item['category_name'],
                    'hsn_code'       => $hsnCode,
                    'gst_percentage' => $gstPercent,
                    'price'          => $price,
                    'gst_amount'     => $gstAmount,
                    'total'          => $price,
                ]);
            }

            $invoice->update([
                'subtotal'     => $taxableTotal,
                'gst_amount'   => $gstTotal,
                'total_amount' => $grandTotal,
            ]);

            DB::commit();

            return redirect()->route(
                'lavishaloom_admin.invoice.generator.show',
                $invoice->id
            );

        } catch (\Exception $e) {

            DB::rollBack();

            // 🔥 DEBUG MESSAGE ENABLED
            return back()->with('error', $e->getMessage());
        }
    }

    /*
    |------------------------------------------------------------------
    | SHOW
    |------------------------------------------------------------------
    */

    public function show($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        return view('lavishaloom_admin.invoice_generator.show', compact('invoice'));
    }
}