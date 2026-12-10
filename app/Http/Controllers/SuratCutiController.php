<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SuratCutiController extends Controller
{
    public function getNextKodeSuratMohon()
    {
        
    }

    public function index(Request $request)
    {
        return view('suratCuti');
    }

    public function store(Request $request)
    {
        
    }

    public function show($id)
    {
        
    }

    public function kirim(Request $request, $id)
    {
        
    }

    public function batal($id)
    {
        
    }

    public function destroy(Request $request, $id)
    {
    
    }

}
