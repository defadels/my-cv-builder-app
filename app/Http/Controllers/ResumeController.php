<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveResumeRequest;
use App\Models\Resume;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ResumeController extends Controller
{
    /**
     * Show the signed-in user's CV editor.
     */
    public function edit(Request $request): Response
    {
        $resume = $request->user()->resume;

        return Inertia::render('Dashboard', [
            'resume' => $resume?->data ?? Resume::emptyData(),
            'photoUrl' => $resume?->photo_path ? route('resume.photo') : null,
        ]);
    }

    /**
     * Save the signed-in user's CV.
     */
    public function update(SaveResumeRequest $request): RedirectResponse
    {
        $user = $request->user();
        $resume = $user->resume()->firstOrNew([], [
            'data' => Resume::emptyData(),
        ]);
        $previousPhotoPath = $resume->photo_path;
        $resume->data = $request->validated('resume');

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store("resumes/{$user->id}", 'local');

            if (! is_string($photoPath)) {
                throw new RuntimeException('The profile photo could not be stored.');
            }

            $resume->photo_path = $photoPath;
        } elseif ($request->boolean('remove_photo')) {
            $resume->photo_path = null;
        }

        $resume->save();

        if ($previousPhotoPath !== null && $previousPhotoPath !== $resume->photo_path) {
            Storage::disk('local')->delete($previousPhotoPath);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'CV berhasil disimpan.',
        ]);

        return to_route('dashboard');
    }

    /**
     * Display the signed-in user's private profile photo.
     */
    public function photo(Request $request): BinaryFileResponse
    {
        $photoPath = $request->user()->resume?->photo_path;
        $disk = Storage::disk('local');

        abort_unless(is_string($photoPath) && $disk->exists($photoPath), 404);

        return response()->file($disk->path($photoPath), [
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
