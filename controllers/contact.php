<?php

class ContactController
{
    public function index()
    {
        return View::render('contact');
    }

    public function store()
    {
        // Handle contact form submission
        // Example: validate input, save to database, send email

        return View::render('contact');
    }
}