<?php

namespace App\Http\Controllers\Filament;

use App\Http\Controllers\Controller;
use App\Models\IHMember;

class VerifyMemberController extends Controller
{
    public function verify(string $uuid) {
       
    $member = IHMember::where('uuid', $uuid)->first();

    return view('ih-member.verify', compact('member'));

    } // class

} // class
