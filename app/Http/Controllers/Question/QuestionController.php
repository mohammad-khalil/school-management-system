<?php

namespace App\Http\Controllers\Question;

use App\Models\Question;
use App\Repository\QuestionRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class QuestionController extends Controller
{

    protected $Question;

    public function __construct(QuestionRepositoryInterface $Question)
    {
        $this->Question = $Question;
    }

    public function index($id)
    {
        return $this->Question->index($id);
    }

    public function create($id)
    {
        return $this->Question->create($id);
    }


    public function store(Request $request)
    {
        return $this->Question->store($request);
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        return $this->Question->edit($id);
    }

    public function update(Request $request)
    {
        return $this->Question->update($request);
    }

    public function destroy(Request $request)
    {
        return $this->Question->destroy($request);
    }
}
