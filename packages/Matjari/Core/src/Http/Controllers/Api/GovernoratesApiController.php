<?php
namespace Matjari\Core\Http\Controllers\Api;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\Governorate;

class GovernoratesApiController extends Controller
{
    public function index()
    {
        return response()->json(Governorate::active()->orderBy('sort_order')->get());
    }
}
