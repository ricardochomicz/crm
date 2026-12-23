<?php

namespace App\Http\Controllers\Tenant\Platform;

use App\Actions\Tenant\ExtendTenantTrialAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\ExtendTenantTrialRequest;
use App\Models\Tenant;
use Illuminate\Http\Response;

class ExtendTenantTrialController extends Controller
{
    public function __invoke(ExtendTenantTrialRequest $request, Tenant $tenant, ExtendTenantTrialAction $action): Response
    {
        $action->handle($request->user(), $tenant, (int) $request->validated('days'), $request->validated('reason'));

        return response()->noContent();
    }
}
