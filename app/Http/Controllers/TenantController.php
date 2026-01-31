<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantController extends Controller
{
    public function changeTenant($tenantID) {
        //check tenant ID
        $tenant = auth()->user()->tenants()->findOrFail($tenantID);
        
        //Change the tenant 
        auth()->user()->update(['current_tenant_id' => $tenantID]);

        //redirect
        return redirect(route('dashboard'));
    }
}
