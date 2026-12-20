<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{


protected $redirectTo = '/home'; // الوجهة الافتراضية بعد تسجيل الدخول

public function __construct()
{
$this->middleware('guest')->except('logout');
}
}
