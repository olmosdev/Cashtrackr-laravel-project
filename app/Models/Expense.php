<?php

namespace App\Models;

use App\ExpenseCategory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(["name", "amount", "category", "budget_id"])]
class Expense extends Model
{
    use SoftDeletes, HasFactory;

    protected $casts = [
        "category" => ExpenseCategory::class,
    ];

    // To add extra attributes to the model's array and JSON representations, you can use the $appends property
    protected $appends = ["category_label", "category_color"];

    // From "category_label" to "getCategoryLabelAttribute" is the naming convention for accessors in Laravel. The accessor method name is derived from the attribute name by converting it to camel case and prefixing it with "get" and suffixing it with "Attribute". This allows you to define custom logic for retrieving the value of the attribute when it is accessed.
    public function getCategoryLabelAttribute()
    {
        return $this->category->label();
    }

    public function getCategoryColorAttribute()
    {
        return $this->category->color();
    }

    // Establishing an inverse relationship of Expenses N:1 Budget
    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }
}
