<?php 

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Auth\Access\Authorizable;

class User extends Authenticatable implements AuthorizableContract{ 
    
    use Authorizable;
    
}

