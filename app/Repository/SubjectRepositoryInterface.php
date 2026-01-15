<?php


namespace App\Repository;


interface SubjectRepositoryInterface
{
    public function index();

    public function create();

    public function store($request);

    public function edit($id);

    public function update($request);

    public function destroy($request);

    public function Get_subjects_by_classroom($id);

    public function Get_teachers_by_subject($id);
}
