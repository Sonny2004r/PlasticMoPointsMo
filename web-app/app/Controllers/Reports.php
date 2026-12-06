<?php

namespace App\Controllers;

class Reports extends BaseController
{
    /**
     * Reports landing page.
     */
    public function index()
    {
        return view('reports/index');
    }
}