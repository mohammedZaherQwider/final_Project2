<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class minController extends Controller
{
   function index() {
    return view('backend.admin.inbox');
   }
}
