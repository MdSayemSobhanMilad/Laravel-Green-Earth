<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function landingPageAction(){
        return view("welcome");
    }

    public function aboutPageAction(){
        return view("about");
    }

    public function contactPageAction(){
        return view("contact");
    }

    public function servicePageAction(){
        return view("service");
    }

    public function projectPageAction(){
        return view("project");
    }

    public function resourcesPageAction(){
        return view("resources");
    }

    public function blogPageAction(){
        return view("blog");
    }

    
}
