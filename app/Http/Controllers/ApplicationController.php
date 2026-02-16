<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('product_type')) {
            $query->where('product_type', $request->product_type);
        }
        if ($request->filled('inn')) {
            $query->where('inn', 'LIKE', '%' . $request->inn . '%');
        }

        $applications = $query->latest()->paginate(10);
        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        return view('applications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_full_name' => 'nullable|string|max:255',
            'inn' => 'required|string',
            'product_type' => 'required|in:card,deposit,credit',
            'amount' => 'nullable|numeric',
            'employee_comment' => 'nullable|string',
        ]);

        if (in_array($request->product_type, ['deposit', 'credit']) && $request->amount <= 0) {
            return back()->withErrors(['amount' => 'Сумма должна быть больше 0'])->withInput();
        }
        if ($request->product_type === 'card' && !empty($request->amount)) {
            return back()->withErrors(['amount' => 'Для карты сумма должна быть пустой'])->withInput();
        }

        Application::create($validated + ['status' => 'draft']);

        return redirect()->route('applications.index')->with('success', 'Черновик сохранен');
    }

    public function edit($id)
    {
        $application = Application::findOrFail($id);

        if ($application->status !== 'draft') {
            return redirect()->route('applications.index')->withErrors('Редактировать можно только черновик');
        }

        return view('applications.edit', compact('application'));
    }

    public function update(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        
        if ($application->status !== 'draft') {
            abort(403, 'Можно изменять только черновики');
        }

        $validated = $request->validate([
            'customer_full_name' => 'nullable|string|max:255',
            'inn' => 'required|string',
            'product_type' => 'required|in:card,deposit,credit',
            'amount' => 'nullable|numeric',
            'employee_comment' => 'nullable|string',
        ]);

        $application->update($validated);

        return redirect()->route('applications.index')->with('success', 'Данные обновлены');
    }

    public function submit($id)
    {
        $application = Application::findOrFail($id);

        if ($application->status !== 'draft') {
            return back()->withErrors('Заявка уже подана');
        }

        if (empty($application->inn)) {
            return back()->withErrors('ИНН обязателен');
        }

        $application->update(['status' => 'submitted']);

        return redirect()->route('applications.index')->with('success', 'Заявка успешно подана');
    }
}