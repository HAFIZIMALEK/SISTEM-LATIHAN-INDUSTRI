<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Support\Sort;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Syarikat: semua pengguna boleh lihat & cadang syarikat baharu,
 * hanya koordinator boleh kemaskini / padam.
 */
class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Company::class);

        $companies = Company::query()
            ->withCount('placements')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->q;
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('industry', 'like', "%{$q}%")
                        ->orWhere('city', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('state'), fn ($query) => $query->where('state', $request->state))
            ->tap(function ($query) use ($request) {
                $columns = ['nama' => 'name', 'industri' => 'industry', 'lokasi' => 'city', 'pelajar' => 'placements_count'];
                if (! Sort::apply($query, $request, $columns)) {
                    $query->orderBy('name');
                }
            })
            ->paginate(10)
            ->withQueryString();

        $states = Company::query()->distinct()->orderBy('state')->pluck('state');

        return view('companies.index', compact('companies', 'states'));
    }

    public function create()
    {
        $this->authorize('create', Company::class);

        return view('companies.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Company::class);

        Company::create($this->validated($request));

        return redirect()->route('companies.index')->with('success', 'Syarikat berjaya ditambah.');
    }

    public function show(Company $company)
    {
        $this->authorize('view', $company);
        $company->loadCount('placements');

        $messages = auth()->user()->isStaff() ? $company->messages()->with('sender')->latest()->limit(10)->get() : collect();

        $supervisors = $supervisorCandidates = collect();
        if (auth()->user()->isStaff()) {
            $supervisors = $company->supervisors()->orderBy('name')->get()->each->setRelation('company', $company);
            $known = $supervisors->map(fn ($s) => mb_strtolower($s->email));

            // SV yang dinamakan dalam permohonan diluluskan tetapi belum diberi akses
            $supervisorCandidates = $company->placements()
                ->visibleTo(auth()->user())
                ->where('status', 'approved')
                ->whereDate('end_date', '>=', today())
                ->whereNotNull('supervisor_email')
                ->with('student.user')->get()
                ->unique(fn ($p) => mb_strtolower($p->supervisor_email))
                ->reject(fn ($p) => $known->contains(mb_strtolower($p->supervisor_email)));
        }

        return view('companies.show', compact('company', 'messages', 'supervisors', 'supervisorCandidates'));
    }

    public function edit(Company $company)
    {
        $this->authorize('update', $company);

        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $this->authorize('update', $company);
        $company->update($this->validated($request));

        return redirect()->route('companies.show', $company)->with('success', 'Maklumat syarikat dikemaskini.');
    }

    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);

        if ($company->placements()->exists()) {
            return back()->with('error', 'Syarikat tidak boleh dipadam kerana ada permohonan penempatan.');
        }

        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Syarikat dipadam.');
    }

    private function validated(Request $request): array
    {
        $states = array_keys(config('malaysia.states'));

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'postcode' => ['required', 'digits:5'],
            'city' => ['required', 'string', 'max:80'],
            'state' => ['required', Rule::in($states)],
            'district' => ['required', 'string', 'max:80', Rule::in(config("malaysia.states.{$request->input('state')}", []))],
            'contact_person' => ['required', 'string', 'max:120'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:20'],
        ], [
            'postcode.digits' => 'Poskod mestilah 5 digit.',
            'state.in' => 'Sila pilih negeri daripada senarai.',
            'district.in' => 'Sila pilih daerah yang betul untuk negeri ini.',
        ], [
            'address' => 'alamat 1', 'address_line2' => 'alamat 2', 'postcode' => 'poskod',
            'city' => 'bandar', 'district' => 'daerah', 'state' => 'negeri',
        ]);
    }
}
