<?php


namespace App\Repository;


interface FeeRepositoryInterface
{
    public function index();

    public function create();

    public function edit($id);

    public function store($request);

    public function update($request);

    public function destroy($request);

    public function destroyall($request);

    public function Get_FeeAmount($id);

    
}
