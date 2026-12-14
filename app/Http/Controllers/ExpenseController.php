<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;

#[Middleware("auth")]
#[Middleware("verified")]
class ExpenseController extends Controller
{

    public function store(ExpenseRequest $request, Budget $budget)
    {
        /* 
        What is this, and how will it apply to the ExpensePolicy?
        A "Gate" will always look for a "Policy" and, within it, a specified method. We are going to verify whether this user can create an expense within the budget being passed in.
        */
        Gate::authorize("create", [Expense::class, $budget]);

        // $data = $request->validated();

        // Expense::create([
        //     "name" => $data["name"],
        //     "amount" => $data["amount"],
        //     "category" => $data["category"],
        //     "budget_id" => $budget->id
        // ]);

        $budget->expenses()->create($request->validated());

        return redirect()
                ->route("budgets.show", $budget)
                ->with("success", "Gasto Registrado Correctamente"); // Server session message
    }

    #[Authorize("update", "expense")]
    public function update(ExpenseRequest $request, Budget $budget, Expense $expense)
    {
        $expense->update($request->validated());

        return redirect()
            ->route('budgets.show', $budget)
            ->with('success', 'Gasto Actualizado Correctamente'); // Server session message
    }

    #[Authorize("delete", "expense")]
    public function destroy(Budget $budget, Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('budgets.show', $budget)
            ->with('success', 'Gasto Eliminado Correctamente'); // Server session message
    }
}
