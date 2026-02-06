<?php

namespace App\Livewire\Admin\Promotions;

use App\Models\PromotionalCode;
use Livewire\Component;
use Livewire\WithPagination;

class AddPromotionCode extends Component
{
    use WithPagination;

    public $code = '';
    public $discount_amount;
    public $discount_percentage;
    public $expires_at;
    public $conditions = '';
    public $promotionalCodeId = null;


    protected $rules = [
        'code' => 'required|string|unique:promotional_codes,code',
        'discount_amount' => 'nullable|numeric|min:0|exclude_unless:discount_percentage,null', // Exclure si discount_percentage n'est pas null
        'discount_percentage' => 'nullable|numeric|min:0|max:100|exclude_unless:discount_amount,null', // Exclure si discount_amount n'est pas null
        'expires_at' => 'nullable|date',
        'conditions' => 'nullable|string',
    ];


    public function mount($id = null)
    {
        if ($id) {
            $code = PromotionalCode::findOrFail($id);
            $this->promotionalCodeId = $code->id;
            $this->code = $code->code;
            $this->discount_amount = $code->discount_amount;
            $this->discount_percentage = $code->discount_percentage;
            $this->expires_at = $code->expires_at;
            $this->conditions = $code->conditions;
        }
    }

    public function save()
    {
        $this->validate();

        try {
            if ($this->promotionalCodeId) {
                $code = PromotionalCode::findOrFail($this->promotionalCodeId);
                $code->update([
                    'code' => $this->code,
                    'discount_amount' => $this->discount_amount ?? null,
                    'discount_percentage' => $this->discount_percentage ?? null,
                    'expires_at' => $this->expires_at,
                    'conditions' => $this->conditions,
                ]);
            } else {
                PromotionalCode::create([
                    'code' => $this->code,
                    'discount_amount' => $this->discount_amount ?? null,
                    'discount_percentage' => $this->discount_percentage ?? null,
                    'expires_at' => $this->expires_at,
                    'conditions' => $this->conditions,
                ]);
            }
        } catch (\Exception $e) {
            dd($e);
        }

        $this->resetForm();
        //session()->flash('message', 'Code promotionnel enregistré avec succès.');
        return $this->redirectRoute('promotions', navigate: true);
    }

    public function edit($id)
    {
        $code = PromotionalCode::findOrFail($id);
        $this->promotionalCodeId = $code->id;
        $this->code = $code->code;
        $this->discount_amount = $code->discount_amount;
        $this->discount_percentage = $code->discount_percentage;
        $this->expires_at = $code->expires_at;
        $this->conditions = $code->conditions;
    }

    public function resetForm()
    {
        $this->promotionalCodeId = null;
        $this->code = '';
        $this->discount_amount = null;
        $this->discount_percentage = null;
        $this->expires_at = null;
        $this->conditions = '';
    }

    public function render()
    {
        return view('livewire.admin.promotions.add-promotion-code');
    }
}
