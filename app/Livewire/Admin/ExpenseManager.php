<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Expense;

class ExpenseManager extends Component
{
    public $title, $amount, $date, $description, $selectedExpenseId;
    public $isEdit = false;

    protected $rules = [
        'title' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
        'date' => 'required|date',
        'description' => 'nullable|string',
    ];

    public function mount()
    {
        $this->date = now()->format('Y-m-d'); // Set default tanggal hari ini
    }

    public function resetFields()
    {
        $this->reset(['title', 'amount', 'description', 'selectedExpenseId', 'isEdit']);
        $this->date = now()->format('Y-m-d');
    }

    public function openCreateModal()
    {
        $this->resetFields();
        $this->js("\$flux.modal('expense-modal').show()");
    }

    public function store()
    {
        $this->validate();

        Expense::create([
            'title' => $this->title,
            'amount' => $this->amount,
            'date' => $this->date,
            'description' => $this->description,
        ]);

        $this->js("\$flux.modal('expense-modal').close()");
        session()->flash('success', 'Catatan pengeluaran berhasil ditambahkan.');
        $this->resetFields();
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $this->selectedExpenseId = $id;
        $expense = Expense::findOrFail($id);

        $this->title = $expense->title;
        $this->amount = $expense->amount;
        $this->date = $expense->date;
        $this->description = $expense->description;

        $this->js("\$flux.modal('expense-modal').show()");
    }

    public function update()
    {
        $this->validate();

        $expense = Expense::findOrFail($this->selectedExpenseId);
        $expense->update([
            'title' => $this->title,
            'amount' => $this->amount,
            'date' => $this->date,
            'description' => $this->description,
        ]);

        $this->js("\$flux.modal('expense-modal').close()");
        session()->flash('success', 'Catatan pengeluaran berhasil diperbarui.');
        $this->resetFields();
    }

    public function delete($id)
    {
        Expense::destroy($id);
        session()->flash('success', 'Catatan pengeluaran berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.expense-manager', [
            'expenses' => Expense::orderBy('date', 'desc')->get()
        ]);
    }
}