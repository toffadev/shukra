<?php

namespace App\Livewire\Admin\Promotions;

use App\Models\PromotionalCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Livewire\Component;
use Livewire\WithPagination;

class PromotionCodes extends Component
{
    use WithPagination;
    use HasFactory;
    public $promotionalCodeId;
    public $code;
    public $discount_amount;
    public $discount_percentage;
    public $expires_at;
    public $conditions;
    public $search = '';
    public $perPage = 10;
    protected $listeners = ['delete'];

    public function delete($id)
    {
        try {
            PromotionalCode::where('id', $id)->delete();
            session()->flash('message', 'Code promotionnel supprimé avec succès.');
        } catch (\Exception $e) {
            dd($e);
        }
    }

    public function render()
    {
        $codes = PromotionalCode::where('code', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);
        return view('livewire.admin.promotions.promotion-codes', [
            'codes' => $codes,
        ]);
    }
}
