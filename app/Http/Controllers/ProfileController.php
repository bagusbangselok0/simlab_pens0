<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SignatureStorageService;
use App\Support\SecurityAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $title = 'Profil Saya';
        $user = User::where('id', Auth::id())->with(['jabatan', 'role', 'prodi'])->firstOrFail();

        return view('pages.profile.index', compact('title', 'user'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini harus diisi',
            'new_password.required' => 'Password baru harus diisi',
            'new_password.min' => 'Password baru minimal 8 karakter',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user = User::where('id', Auth::id())->firstOrFail();

        // Pastikan current password tidak sama dengan new password
        if ($request->current_password === $request->new_password) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password baru tidak boleh sama dengan password saat ini'
                ], 422);
            }
            return back()->withErrors(['new_password' => 'Password baru tidak boleh sama dengan password saat ini']);
        }

        // Cek apakah current password benar
        if (!password_verify($request->current_password, $user->password)) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password saat ini salah'
                ], 422);
            }
            return back()->withErrors(['current_password' => 'Password saat ini salah']);
        }

        // // Cek apakah new password dengan confirm password cocok
        // if ($request->new_password !== $request->new_password_confirmation) {
        //     if ($request->ajax()) {
        //         return response()->json([
        //             'success' => false,
        //             'message' => 'Konfirmasi password tidak cocok'
        //         ], 422);
        //     }
        //     return back()->withErrors(['new_password_confirmation' => 'Konfirmasi password tidak cocok']);
        // }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah'
            ], 200);
        }

        return back()->with('success', 'Password berhasil diubah');
    }

    public function updateNoHp(Request $request)
    {
        $validated = $request->validate([
            'no_hp' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
        ], [
            'no_hp.max' => 'Nomor handphone maksimal 25 karakter.',
            'no_hp.regex' => 'Nomor handphone hanya boleh berisi angka, spasi, atau tanda + / -.',
        ]);

        $user = User::findOrFail(Auth::id());
        $cleanPhone = isset($validated['no_hp']) ? trim((string) $validated['no_hp']) : '';
        $user->no_hp = $cleanPhone !== '' ? $cleanPhone : null;
        $user->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'no_hp' => $user->no_hp,
                'message' => 'No. Handphone / WhatsApp berhasil diperbarui.',
            ]);
        }

        return back()->with('success', 'No. Handphone / WhatsApp berhasil diperbarui.');
    }

    public function uploadFileTtd(Request $request, $id, SignatureStorageService $storage)
    {
        $request->validate([
            'signature_path' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if (Auth::id() != $id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $user = User::findOrFail($id);

        if ($request->hasFile('signature_path')) {
            $oldSignature = $user->signature_path;
            $filename = $storage->storeUserSignature($request->file('signature_path'), $user->id);

            if ($filename === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan berkas tanda tangan ke server. Periksa izin direktori storage/app/private/signatures.',
                ], 500);
            }

            // Simpan nama file ke database & set status pending verifikasi
            $user->signature_path = $filename;
            $user->signature_status = 'pending';
            $user->signature_rejection_note = null;
            $user->signature_verified_at = null;
            $user->signature_verified_by = null;
            $user->save();

            // Hapus file TTD lama bila sudah tidak direferensikan oleh transaksi PDF
            $storage->deleteUserSignatureIfUnused($oldSignature, $user->id);

            SecurityAudit::log('user_signature_uploaded', [
                'target_user_id' => $user->id,
                'filename' => $filename,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tanda tangan berhasil diunggah dan sedang menunggu persetujuan Admin.',
                'signature_url' => $user->signature_url,
                'signature_status' => 'pending',
                'signature_status_label' => 'Menunggu Persetujuan Admin'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Gagal mengunggah tanda tangan'], 400);
    }

    public function updatePhoto(Request $request, $id)
    {
        if ((int) Auth::id() !== (int) $id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:1024', // max 1MB
        ], [
            'photo.required' => 'Pilih berkas foto profil terlebih dahulu.',
            'photo.image' => 'Berkas harus berupa gambar (PNG/JPG/JPEG).',
            'photo.mimes' => 'Format foto harus PNG, JPG, atau JPEG.',
            'photo.max' => 'Ukuran foto profil maksimal 1MB.',
        ]);

        $user = User::findOrFail($id);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $extension = strtolower($file->getClientOriginalExtension());
            $safeExt = in_array($extension, ['png', 'jpg', 'jpeg'], true) ? $extension : 'jpg';
            $filename = 'photo_' . $user->id . '_' . time() . '.' . $safeExt;

            // Kompresi gambar menggunakan GD
            $rawBytes = @file_get_contents($file->getRealPath());
            $image = $rawBytes !== false ? @imagecreatefromstring($rawBytes) : false;
            if ($image === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membaca berkas gambar. Pastikan file foto tidak rusak.',
                ], 422);
            }

            $width = imagesx($image);
            $height = imagesy($image);

            // Resize jika lebih besar dari 800x800 untuk menghemat ukuran
            $maxSize = 800;
            if ($width > $maxSize || $height > $maxSize) {
                $ratio = min($maxSize / $width, $maxSize / $height);
                $newWidth = max(1, (int) round($width * $ratio));
                $newHeight = max(1, (int) round($height * $ratio));

                $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

                // Pertahankan transparansi untuk PNG
                if ($safeExt === 'png') {
                    imagealphablending($resizedImage, false);
                    imagesavealpha($resizedImage, true);
                    $transparent = imagecolorallocatealpha($resizedImage, 255, 255, 255, 127);
                    imagefilledrectangle($resizedImage, 0, 0, $newWidth, $newHeight, $transparent);
                }

                imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($image);
                $image = $resizedImage;
            }

            // Simpan ke public/storage/photo_profile/ dengan kompresi
            $storagePath = public_path('storage/photo_profile');
            if (!file_exists($storagePath)) {
                mkdir($storagePath, 0755, true);
            }

            $path = $storagePath . '/' . $filename;
            if ($safeExt === 'png') {
                imagealphablending($image, false);
                imagesavealpha($image, true);
                imagepng($image, $path, 7);
            } else {
                imagejpeg($image, $path, 75);
            }

            imagedestroy($image);

            // Hapus foto lama jika ada
            if ($user->photo && file_exists(public_path('storage/photo_profile/' . $user->photo))) {
                @unlink(public_path('storage/photo_profile/' . $user->photo));
            }

            $user->photo = $filename;
            $user->save();

            SecurityAudit::log('user_photo_updated', [
                'target_user_id' => $user->id,
                'filename' => $filename,
            ]);

            return response()->json([
                'success' => true,
                'photo_url' => $user->photo_url,
                'message' => 'Foto profil berhasil diperbarui.',
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Gagal mengunggah foto profil.'], 400);
    }
}
