<?php

namespace App\Http\Controllers\Fee;

use App\Models\FeeInvoice;
use App\Repository\FeeInvoicesRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FeeInvoiceController extends Controller
{
    protected $Fees_Invoices;
    public function __construct(FeeInvoicesRepositoryInterface $Fees_Invoices)
    {
        $this->Fees_Invoices = $Fees_Invoices;
    }

    public function index(Request $request)
    {
        return $this->Fees_Invoices->index($request);
    }

    public function students_fees(Request $request)
    {
        return $this->Fees_Invoices->students_fees($request);
    }


    public function create()
    {
        return $this->Fees_Invoices->create();
    }

    public function store(Request $request)
    {
        return $this->Fees_Invoices->store($request);
    }


    public function show($id)
    {
        return $this->Fees_Invoices->show($id);
    }


    public function edit($id)
    {
        return $this->Fees_Invoices->edit($id);
    }


    public function update(Request $request)
    {
        return $this->Fees_Invoices->update($request);
    }


    public function destroy(Request $request)
    {
        return $this->Fees_Invoices->destroy($request);
    }
}
