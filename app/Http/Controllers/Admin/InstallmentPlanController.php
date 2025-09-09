<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstallmentPlan;
use Illuminate\Http\Request;
use App\Http\Requests\InstallmentPlanRequest;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class InstallmentPlanController extends Controller
{
    public function index()
    {
        // abort_if(Gate::denies('installment_plan_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $plans = InstallmentPlan::all();
        return view('admin.installment_plans.index', compact('plans'));
    }


    public function create()
    {
        // abort_if(Gate::denies('installment_plan_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.installment_plans.create');
    }

    public function store(InstallmentPlanRequest $request)
    {
        // abort_if(Gate::denies('installment_plan_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = $request->validated();

        InstallmentPlan::create($data);

        return redirect()->route('admin.installment-plans.index')->with('success', 'Installment plan created successfully.');
    }

    public function edit(InstallmentPlan $installmentPlan)
    {
        // abort_if(Gate::denies('installment_plan_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.installment_plans.edit', compact('installmentPlan'));
    }

    public function update(Request $request, InstallmentPlan $installmentPlan)
    {
        // abort_if(Gate::denies('installment_plan_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            'plan_name' => 'required|string|max:100',
            'number_of_installments' => 'required|integer|min:1',
        ]);

        $installmentPlan->update($request->all());

        return redirect()->route('admin.installment-plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy(InstallmentPlan $installmentPlan)
    {
        // abort_if(Gate::denies('installment_plan_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $installmentPlan->delete();
        return redirect()->route('admin.installment-plans.index')->with('success', 'Plan deleted successfully.');
    }
}
