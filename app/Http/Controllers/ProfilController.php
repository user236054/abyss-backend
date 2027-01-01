<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfilRequest;
use App\Http\Requests\UpdateProfilRequest;
use App\Models\Profil;
use App\Http\Resources\ProfilResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class ProfilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $data = Profil::where('user_id', request()->user()->id)->get();
         
        return response()->json([
        'message' => 'Donnée retourné avec succès',
        'data' => ProfilResource::collection($data),
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProfilRequest $request)
    {
        $validated = $request->validated();
        $profile = Profil::where('user_id', $request->user()->id)->first();
        $oldAvatar = $profile?->avatar;
        $data = [
            'user_id' => $request->user()->id,
            'bio' => $validated['bio'] ?? null,
        ];

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->sanitizeAndStoreAvatar($request->file('avatar'));
        } elseif (($validated['remove_avatar'] ?? false)) {
            $data['avatar'] = null;
        } else {
            $data['avatar'] = $profile?->avatar;
        }

        $profile = Profil::updateOrCreate(
            ['user_id' => $request->user()->id],
            $data,
        );

        if ($oldAvatar && $oldAvatar !== $profile->avatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return response()->json([
        'message' => 'Profil personnalisé avec succès',
        'data' => new ProfilResource($profile),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Profil $profil)
    {
        return response()->json([
        'message' => 'Donnée retourné avec succès',
        'data' => new ProfilResource($profil),
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfilRequest $request, Profil $profil)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profil $profil)
    {
        //J'ai pas besoin d'un méthode delete pour le profil car grace à ma contrainte de clé étrangère, un utilisateur supprimé esuprrime automatiquement son profil
    }

    private function sanitizeAndStoreAvatar($file): string
    {
        $mime = $file->getMimeType();
        $image = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($file->getRealPath()),
            'image/png' => imagecreatefrompng($file->getRealPath()),
            'image/webp' => imagecreatefromwebp($file->getRealPath()),
            default => false,
        };

        if (! $image) {
            throw ValidationException::withMessages([
                'avatar' => ['La photo ne peut pas être traitée.'],
            ]);
        }

        $extension = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };
        $path = 'avatars/'.Str::uuid().'.'.$extension;
        $temporaryPath = tempnam(sys_get_temp_dir(), 'abyss-avatar-');

        try {
            $written = match ($mime) {
                'image/jpeg' => imagejpeg($image, $temporaryPath, 90),
                'image/png' => imagepng($image, $temporaryPath, 6),
                'image/webp' => imagewebp($image, $temporaryPath, 90),
            };

            if (! $written) {
                throw ValidationException::withMessages([
                    'avatar' => ['La photo ne peut pas être enregistrée.'],
                ]);
            }

            Storage::disk('public')->put($path, file_get_contents($temporaryPath));
        } finally {
            imagedestroy($image);
            if (is_string($temporaryPath) && file_exists($temporaryPath)) {
                unlink($temporaryPath);
            }
        }

        return $path;
    }
}
