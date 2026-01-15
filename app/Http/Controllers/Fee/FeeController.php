<?php

namespace App\Http\Controllers\Fee;

use App\Models\Fee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repository\FeeRepositoryInterface;

class FeeController extends Controller
{
    protected $Fees;

    public function __construct(FeeRepositoryInterface $Fees)
    {
        $this->Fees = $Fees;
    }

    public function index()
    {
        return $this->Fees->index();
    }

    public function create()
    {
        return $this->Fees->create();
    }


    public function store(Request $request)
    {
        return $this->Fees->store($request);
    }

    public function edit($id)
    {
        return $this->Fees->edit($id);
    }


    public function update(Request $request)  //StoreFeesRequest
    {
        return $this->Fees->update($request);
    }


    public function destroy(Request $request)
    {
        return $this->Fees->destroy($request);
    }


    public function destroyall(Request $request)
    {
        return $this->Fees->destroyall($request);
    }


    public function Get_FeeAmount($id) 
    {
        return $this->Fees->Get_FeeAmount($id);
    }
}
