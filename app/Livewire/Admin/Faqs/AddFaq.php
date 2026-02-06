<?php

namespace App\Livewire\Admin\Faqs;

use Livewire\Component;
use App\Models\Faq;
use Livewire\WithPagination;

class AddFaq extends Component
{
    use WithPagination;

    public $question = '';
    public $answer = '';
    public $is_active = true;
    public $faqId = null;

    protected $rules = [
        'question' => 'required|string|max:255',
        'answer' => 'required|string',
        'is_active' => 'boolean',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $faq = Faq::findOrFail($id);
            $this->faqId = $faq->id;
            $this->question = $faq->question;
            $this->answer = $faq->answer;
            $this->is_active = $faq->is_active;
        }
    }

    public function save()
    {
        $this->validate();

        try {
            if ($this->faqId) {
                $faq = Faq::findOrFail($this->faqId);
                $faq->update([
                    'question' => $this->question,
                    'answer' => $this->answer,
                    'is_active' => $this->is_active,
                ]);
            } else {
                Faq::create([
                    'question' => $this->question,
                    'answer' => $this->answer,
                    'is_active' => $this->is_active,
                ]);
            }
        } catch (\Exception $e) {
            dd($e);
        }

        $this->resetForm();
        return $this->redirectRoute('faqs', navigate: true);
    }

    public function edit($id)
    {
        $faq = Faq::findOrFail($id);
        $this->faqId = $faq->id;
        $this->question = $faq->question;
        $this->answer = $faq->answer;
        $this->is_active = $faq->is_active;
    }

    public function resetForm()
    {
        $this->faqId = null;
        $this->question = '';
        $this->answer = '';
        $this->is_active = true;
    }

    public function render()
    {
        return view('livewire.admin.faqs.add-faq', [
            'faqs' => Faq::paginate(10)
        ]);
    }
}
