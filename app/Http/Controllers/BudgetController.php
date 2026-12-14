<?php

namespace App\Http\Controllers;

use App\Http\Requests\BudgetRequest;
use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\ExpenseCategory;

#[Middleware("auth")]
#[Middleware("verified")]
class BudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $budgets = Auth::user()->budgets()->get();
        return view("dashboard", ["budgets" => $budgets]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("budgets.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BudgetRequest $request)
    {
        // $data = $request->validated();
        // dd(auth()->user()->id); This is a helper

        // $user_id = Auth::id(); // This a other way to retrieve the user id
        
        // $budget = Budget::create([
        //     'name' => $data["name"],
        //     'amount' => $data["amount"],
        //     'type' => $data["type"],
        //     'user_id' => $user_id,
        // ]);

        // Using Eloquent Relationships to create a budget for the authenticated user
        // $budget = Auth::user()->budgets()->create($data);
        $budget = Auth::user()->budgets()->create($request->validated());


        return redirect()->route("budgets.show", $budget)->with("success", "Presupuesto creado exitosamente");
    }

    /**
     * Display the specified resource.
     */
    #[Authorize("view", "budget")]
    public function show(Budget $budget)
    {
        // dd("from show");
        // $categories = collect(ExpenseCategory::cases());
        // dd($categories);

        // $expenses = Expense::where("budget_id", $budget->id)->latest()->get();
        // dd($expenses);

        // $expenses = $budget->expenses()->latest()->get();
        // $total = $expenses->sum("amount");
        // dd($total);

        // Better way
        $budget->load([
            "expenses" => fn ($query) => $query->latest()
        ]);
        // $total = $budget->expenses->sum("amount");
        // dd($total);

        $spent = $budget->expenses->sum("amount");

        return Inertia::render("Budgets/Show", [
            "budget" => $budget,
            "spent" => $spent,
            "categories" => collect(ExpenseCategory::cases())->map(fn ($category) => [
                "value" => $category->value,
                "label" => $category->label(),
            ]),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    #[Authorize("update", "budget")]
    public function edit(Budget $budget)
    {
        return view("budgets.edit", ["budget" => $budget]);
    }

    /**
     * Update the specified resource in storage.
     */
    #[Authorize("update", "budget")]
    public function update(BudgetRequest $request, Budget $budget)
    {
        // dd($budget);
        $budget->update($request->validated());
        return redirect()->route("budgets.show", $budget)->with("success", "Presupuesto actualizado exitosamente");
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Authorize("delete", "budget")]
    public function destroy(Budget $budget)
    {
        $budget->delete();
        return redirect()->route("dashboard")->with("success", "Presupuesto eliminado exitosamente");
    }
}
