<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ApplicationsExport;

class ApplicationController extends Controller
{
    // USER MELAMAR PEKERJAAN
    public function store(Request $request, $jobId)
    {
        // Debug dulu
        // dd('MASUK CONTROL', $request->all(), auth()->user()->role);

        $request->validate([
            'cv' => 'required|file|mimes:pdf,doc,docx|max:4096', // tambah support Word juga
        ]);

        // Simpan File
        $path = $request->file('cv')->storeAs(
            'cvs/' . auth()->id(),
            time() . '_' . $request->file('cv')->getClientOriginalName(),
            'public'
        );

        // Simpan ke DB
        Application::create([
            'user_id' => auth()->id(),
            'job_id'  => $jobId,
            'cv'      => $path,
            'status'  => 'Pending',
        ]);

        return back()->with('success', 'Lamaran berhasil dikirim!');
    }


    // ADMIN MELIHAT PELAMAR PEKERJAAN
    public function index($jobId = null)
    {
        $applications = Application::with('user', 'job')
            ->when($jobId, fn($q) => $q->where('job_id', $jobId))
            ->latest()
            ->get();

        $jobs = JobVacancy::all();

        return view('applications.index', compact('applications', 'jobs', 'jobId'));
    }

    // ADMIN MELIHAT PELAMAR PEKERJAAN (DENGAN FILTER)
    public function adminIndex(Request $request)
    {
        $jobId = $request->query('job');

        $jobs = JobVacancy::orderBy('title')->get();

        $applications = Application::with('user', 'job')
            ->when($jobId, fn($q) => $q->where('job_id', $jobId))
            ->latest()
            ->get();

        return view('applications.index-admin', [
            'applications' => $applications,
            'jobs' => $jobs,
            'selectedJob' => $jobId,
        ]);
    }


    // ADMIN MENGUBAH STATUS
    public function update(Request $request, Application $application)
    {
        $application->update(['status' => $request->status]);

        return back()->with('success', 'Status pelamar diperbarui.');
    }

    // EXPORT KE EXCEL
    public function export(Request $request)
    {
        $jobId = $request->query('job');

        return Excel::download(new ApplicationsExport($jobId), 'applications.xlsx');
    }

    // ADMIN: UPDATE STATUS VIA NAMED ROUTE admin.applications.updateStatus
    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $status = trim($request->input('status'));
        $allowed = ['Pending', 'Accepted', 'Rejected'];
        if (!in_array($status, $allowed, true)) {
            return back()->withErrors(['status' => 'Status tidak valid.'])->withInput();
        }

        $application->update(['status' => $status]);

        return back()->with('success', 'Status pelamar diperbarui.');
    }
}