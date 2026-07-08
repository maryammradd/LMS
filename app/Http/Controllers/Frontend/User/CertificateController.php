<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
   

    /**
     * Show list of certificates for the logged-in user
     */
    public function index()
    {
        $certificates = Auth::user()->certificates()->with('course')->get();

        return view('frontend.user.certificates.index', compact('certificates'));
    }

    /**
     * Download a certificate PDF
     */
    public function download(Certificate $certificate)
    {
        // Ensure the certificate belongs to the logged-in user
        if ($certificate->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        return Storage::disk('public')->download($certificate->certificate_path);
    }
}
