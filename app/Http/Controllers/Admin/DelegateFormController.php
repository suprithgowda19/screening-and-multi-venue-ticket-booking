<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DelegateForm;
use Illuminate\Http\Request;

class DelegateFormController extends Controller
{

    /**
     * List delegates (read-only)
     */
    public function index(Request $request)
    {
        $delegates = DelegateForm::
        latest()
            ->paginate(25);

        return view('admin.delegates.index', compact('delegates'));
    }

    /**
     * View single delegate
     */
    public function show(DelegateForm $delegate)
    {
        return view('admin.delegates.show', compact('delegate'));
    }
}
