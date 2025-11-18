<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobVacancy;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\JobsImport;

class JobController extends Controller
{
    /**
     * Tampilkan semua lowongan.
     */
    public function index()
    {
        $jobs = JobVacancy::latest()->get();
        return view('jobs.index', compact('jobs'));
    }

    /**
     * Tampilkan form tambah lowongan.
     */
    public function create()
    {
        return view('jobs.create');
    }

    /**
     * Simpan data lowongan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'salary' => 'nullable|numeric',
            'job_type' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        JobVacancy::create($validated);

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit.
     */
    public function edit($id)
    {
        $job = JobVacancy::findOrFail($id);
        return view('jobs.create', compact('job'));
    }

    /**
     * Update data lowongan.
     */
    public function update(Request $request, $id)
    {
        $job = JobVacancy::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'salary' => 'nullable|numeric',
            'job_type' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($job->logo && Storage::disk('public')->exists($job->logo)) {
                Storage::disk('public')->delete($job->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $job->update($validated);

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil diperbarui!');
    }

    /**
     * Hapus data lowongan.
     */
    public function destroy($id)
    {
        $job = JobVacancy::findOrFail($id);

        if ($job->logo && Storage::disk('public')->exists($job->logo)) {
            Storage::disk('public')->delete($job->logo);
        }

        $job->delete();

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv|max:2048',]);
        Excel::import(new JobsImport, $request->file('file'));
        return back()->with('success', 'Data lowongan berhasil diimpor!');
    }
}
