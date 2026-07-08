<?php

namespace App\Actions\Expenses;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Record a business expense for a store.
 *
 * Expenses are recorded straight as `approved` (no approval queue).
 *
 * Hooks:
 *   - action `expense.before_create` → ($data, $storeId)
 *   - action `expense.after_create`  → ($expense)
 *
 * @param array<string, mixed> $data
 */
class CreateExpense
{
    public function __construct(private readonly GenerateExpenseNumber $generateNumber) {}

    public function __invoke(array $data, ?User $user, int $storeId): Expense
    {
        do_action('expense.before_create', $data, $storeId);

        return DB::transaction(function () use ($data, $user, $storeId) {
            $expense = new Expense();
            $expense->fill($data);
            $expense->forceFill([
                'store_id'    => $storeId,
                'number'      => ($this->generateNumber)($storeId),
                'status'      => Expense::STATUS_APPROVED,
                'approved_by' => $user?->id,
                'approved_at' => now(),
                'created_by'  => $user?->id,
            ]);
            $expense->save();

            $fresh = $expense->fresh();
            do_action('expense.after_create', $fresh);

            return $fresh;
        });
    }
}
