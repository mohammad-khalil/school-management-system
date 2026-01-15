<?php


namespace App\Repository;


interface FeeInvoicesRepositoryInterface
{
   public function index($request);

   public function students_fees($request);

   public function create();

   public function show($id);

   public function store($request);

   public function edit($id);

   public function update($request);

   public function destroy($request);

}
