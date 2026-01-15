<?php

namespace App\Repository;

interface QuestionRepositoryInterface
{
    
    public function index($id);

    public function create($id);

    public function store($request);

    public function edit($id);

    public function update($request);

    public function destroy($request);
}
