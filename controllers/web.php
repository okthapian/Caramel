<?php

class WebController
{
    public function index()
    {
        return View::render('index');
    }

    public function about()
    {
        return View::render('about');
    }

    public function services()
    {
        return View::render('services');
    }
}