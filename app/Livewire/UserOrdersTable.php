<?php

namespace App\Livewire;

use App\Models\Order;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Column;

class UserOrdersTable extends PowerGridComponent
{
    public string $tableName = 'UserOrdersTable';
    public string $primaryKey = 'id'; // Mongo driver exposes _id as id

    // Return a Collection for compatibility with Mongo
    public function datasource()
    {
        $user = auth()->user();
        if (!$user) {
            return collect();
        }

        $authId = $user->getAuthIdentifier();

        // Prefer Mongo _id as string if present
        $oidString = null;
        if (isset($user->_id) && $user->_id) {
            $oidString = (string) $user->_id;
        } elseif (is_string($authId) && preg_match('/^[a-f\d]{24}$/i', $authId)) {
            $oidString = $authId;
        }

        $numericId = is_numeric($authId) ? (int) $authId : null;

        $query = Order::query();

        $query->where(function ($q) use ($oidString, $numericId) {
            $applied = false;

            if ($oidString) {
                $applied = true;

                // Match string-stored ObjectId
                $q->where('user_id', $oidString);

                // Also try a BSON ObjectId match (if supported)
                try {
                    $q->orWhere('user_id', new \MongoDB\BSON\ObjectId($oidString));
                } catch (\Throwable $e) {
                    // ignore if extension/version cannot construct ObjectId
                }
            }

            if ($numericId !== null) {
                if ($applied) {
                    $q->orWhere('user_id', $numericId);
                } else {
                    $q->where('user_id', $numericId);
                }
            }
        });

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function relationSearch(): array
    {
        return [];
    }

    // No addColumns() needed since we expose formatted attributes via accessors

    public function columns(): array
    {
        return [
            Column::make('Order ID', 'order_id')
                ->sortable()
                ->searchable(),

            // Uses the accessor attribute; sort by the real field
            Column::make('Date', 'created_at_formatted', 'created_at')
                ->sortable(),

            Column::make('Total', 'total_price_formatted', 'total_price')
                ->sortable(),

            Column::make('Status', 'status')
                ->sortable()
                ->searchable(),
        ];
    }
}
