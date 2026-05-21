<?php

namespace App\Http\Controllers;

use App\Models\UatChecklist;
use Illuminate\View\View;

class UatChecklistController extends Controller
{
    public function index(): View
    {
        return view('uat.index', [
            'checklists' => UatChecklist::orderBy('module')->orderBy('id')->get(),
        ]);
    }
}
