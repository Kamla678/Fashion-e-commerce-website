<?php
namespace App\Http\Controllers\Admin;

use App\Models\Coupon;

class CouponController extends SimpleCrudController
{
    protected string $model = Coupon::class;
    protected string $route = 'admin.coupons';
    protected string $title = 'Coupons';
    protected array $fields = [
        ['code', 'Code', 'text'], ['type', 'Type', 'select', ['percent', 'fixed']], ['value', 'Value', 'number'],
        ['min_total', 'Min total', 'number'], ['expires_at', 'Expires', 'date'], ['usage_limit', 'Limit', 'number'],
    ];

    protected function rules(): array
    {
        return ['code' => 'required|string|max:30', 'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0|max:100000', 'min_total' => 'nullable|numeric|min:0',
            'expires_at' => 'nullable|date', 'usage_limit' => 'nullable|integer|min:1'];
    }

    protected function prepare(array $d): array
    {
        $d['code'] = strtoupper($d['code']);
        $d['min_total'] = $d['min_total'] ?? 0;
        if ($d['type'] === 'percent') abort_if($d['value'] > 100, 422, 'Percent cannot exceed 100.');
        return $d;
    }
}
