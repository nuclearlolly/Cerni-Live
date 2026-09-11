<?php

namespace App\Http\Controllers;

class AnatomyController extends Controller {
    public function getAnatomy() {
        return view('custom.Anatomy');
    }
}
