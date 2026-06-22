<?php


namespace App\Http\Controllers;
use Auth;
use db;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SitePage;


class AnatomyController extends Controller
{
    public function getAnatomy()     
    {
    return view('custom.Anatomy');     
    }
}
