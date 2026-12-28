<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramSaveRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = StudyProgram::query()
            ->orderBy('name')
            ->paginate(10);

        return view('admin.study-programs.index', [
            'studyPrograms' => $studyPrograms,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(StudyProgramSaveRequest $request): RedirectResponse
    {
        StudyProgram::query()->create($request->validated());

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', [
            'studyProgram' => $studyProgram,
        ]);
    }

    public function update(StudyProgramSaveRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($request->validated());

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
