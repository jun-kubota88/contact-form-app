<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Http\Requests\StoreContactRequest;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

public function confirm(StoreContactRequest $request)
{
    $validated = $request->validated();

    return view('contact.confirm', compact('validated'));
}
}