<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubscriberRequest;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(SubscriberRequest $request)
    {
$data=$request->validated();
Subscriber::create($data);
return back()->with("subscriber","success subscriber");
    }
    
}
