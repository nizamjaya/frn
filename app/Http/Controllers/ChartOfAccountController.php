<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ChartOfAccountController extends Controller
{
    protected array $types = ['asset', 'liability', 'equity', 'revenue', 'expense'];

    public function index(Request $request)
    {
        $type = $request->get('type');
        $q = $request->get('q');
        $query = ChartOfAccount::orderBy('code');
        if ($type) {
            $query->where('type', $type);
        }
        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('code', 'like', "%$q%")->orWhere('name', 'like', "%$q%");
            });
        }
        $accounts = $query->paginate(15)->appends($request->query());
        $types = $this->types;

        return view('accounts.index', compact('accounts', 'types', 'type', 'q'));
    }

    public function create()
    {
        $types = $this->types;
        $parents = ChartOfAccount::orderBy('code')->get();
        $suggestedCode = $this->makeCodeForAccount($types[0] ?? 'asset');

        return view('accounts.create', compact('types', 'parents', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:50', 'unique:chart_of_accounts,code'],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in($this->types)],
            'parent_id' => ['nullable', 'integer', 'exists:chart_of_accounts,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['code'] = $data['code'] ?: $this->makeCodeForAccount($data['type']);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);
        ChartOfAccount::create($data);

        return redirect()->route('accounts.index');
    }

    public function edit(ChartOfAccount $account)
    {
        $types = $this->types;
        $parents = ChartOfAccount::where('id', '!=', $account->id)->orderBy('code')->get();

        return view('accounts.edit', compact('account', 'types', 'parents'));
    }

    public function update(Request $request, ChartOfAccount $account)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('chart_of_accounts', 'code')->ignore($account->id)],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in($this->types)],
            'parent_id' => ['nullable', 'integer', 'exists:chart_of_accounts,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);
        $account->update($data);

        return redirect()->route('accounts.index');
    }

    public function destroy(ChartOfAccount $account)
    {
        $account->delete();

        return redirect()->route('accounts.index');
    }

    private function makeCodeForAccount(string $type): string
    {
        $prefix = 'COA-'.Str::upper(Str::substr($type, 0, 3));
        do {
            $code = $prefix.'-'.date('ymd').'-'.Str::upper(Str::random(5));
        } while (ChartOfAccount::where('code', $code)->exists());

        return $code;
    }
}
